<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Subject;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Support\Facades\Auth;

class StudentLearningController extends Controller
{
    /**
     * Danh sách môn học đang học của Student.
     */
    public function myCourses()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Lấy danh sách các môn học đã được approved
        $subjects = $user->enrolledSubjects()
            ->withCount(['lessons as total_lessons'])
            ->withCount(['lessons as completed_lessons' => function ($query) use ($user) {
                $query->whereHas('progresses', function ($q) use ($user) {
                    $q->where('user_id', $user->id)->where('is_completed', true);
                });
            }])
            ->get();

        return view('learning.my-courses', compact('subjects'));
    }

    /**
     * Xem chi tiết môn học (danh sách bài học).
     */
    public function showSubject(Subject $subject)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Kiểm tra xem user có được duyệt vào môn này chưa
        if (!$user->enrolledSubjects()->where('subject_id', $subject->id)->exists()) {
            abort(403, 'Bạn chưa được duyệt để học môn này.');
        }

        $subject->load(['lessons' => function ($q) use ($user) {
            $q->where('status', 'published')
              ->orderBy('order')
              ->with(['progresses' => function ($q) use ($user) {
                  $q->where('user_id', $user->id);
              }]);
        }]);

        // Tính toán tiến độ tổng thể
        $totalLessons = $subject->lessons->count();
        $completedLessons = $subject->lessons->filter(function ($lesson) {
            return $lesson->progresses->first()?->is_completed ?? false;
        })->count();

        $progressPercent = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        return view('learning.subject', compact('subject', 'progressPercent', 'completedLessons', 'totalLessons'));
    }

    /**
     * Giao diện học một bài học cụ thể.
     */
    public function showLesson(Lesson $lesson)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $subject = $lesson->subject;

        if (!$user->enrolledSubjects()->where('subject_id', $subject->id)->exists()) {
            abort(403, 'Bạn chưa được duyệt để học môn này.');
        }

        if ($lesson->status !== 'published') {
            abort(404, 'Bài học này chưa được xuất bản.');
        }

        // Cập nhật last_viewed_at
        $progress = LessonProgress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id]
        );
        
        if ($progress->wasRecentlyCreated) {
            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'type' => 'lesson_started',
                'subject_id' => $subject->id,
                'lesson_id' => $lesson->id,
            ]);
        }

        $progress->last_viewed_at = now();
        $progress->save();

        $lesson->load(['contents', 'progresses' => function($q) use ($user) {
            $q->where('user_id', $user->id);
        }]);

        $isCompleted = $lesson->progresses->first()?->is_completed ?? false;

        return view('learning.lesson', compact('lesson', 'isCompleted'));
    }

    /**
     * Nhận request định kỳ để cộng thời gian học.
     */
    public function ping(Request $request, Lesson $lesson)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $subject = $lesson->subject;
        if (!$user->enrolledSubjects()->where('subject_id', $subject->id)->exists()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $duration = $request->input('duration', 60); // mặc định 60 giây

        // Cập nhật bảng progress
        $progress = LessonProgress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id]
        );
        $progress->increment('study_time_seconds', $duration);
        $progress->last_viewed_at = now();
        $progress->save();

        // Cập nhật tổng thời gian của user
        $user->increment('total_study_time', $duration);
        $user->last_activity_at = now();
        $user->save();
        
        // Cập nhật streak (Gamification)
        $user->updateStreak();

        return response()->json(['status' => 'ok']);
    }

    /**
     * Đánh dấu hoàn thành bài học.
     */
    public function completeLesson(Lesson $lesson)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $subject = $lesson->subject;

        if (!$user->enrolledSubjects()->where('subject_id', $subject->id)->exists()) {
            abort(403, 'Bạn chưa được duyệt để học môn này.');
        }

        $progress = LessonProgress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id]
        );

        if (!$progress->is_completed) {
            $progress->is_completed = true;
            $progress->completed_at = now();
            $progress->save();

            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'type' => 'lesson_completed',
                'subject_id' => $subject->id,
                'lesson_id' => $lesson->id,
            ]);
            
            // Cập nhật streak khi hoàn thành bài học
            $user->updateStreak();
        }

        return redirect()->back()->with('success', 'Bạn đã hoàn thành bài học này!');
    }

    /**
     * Hiển thị giao diện làm bài kiểm tra cho sinh viên.
     */
    public function showQuiz(\App\Models\Quiz $quiz)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $subject = $quiz->lesson->subject;

        if (!$user->enrolledSubjects()->where('subject_id', $subject->id)->exists()) {
            abort(403, 'Bạn chưa được duyệt để học môn này.');
        }

        if ($quiz->status !== 'published') {
            abort(404, 'Bài kiểm tra này chưa được xuất bản.');
        }

        $quiz->load(['questions.options']);
        
        // Cập nhật streak khi mở quiz
        $user->updateStreak();

        return view('learning.quiz', compact('quiz'));
    }

    /**
     * Chấm điểm và nộp bài kiểm tra.
     */
    public function submitQuiz(Request $request, \App\Models\Quiz $quiz)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $subject = $quiz->lesson->subject;

        if (!$user->enrolledSubjects()->where('subject_id', $subject->id)->exists()) {
            abort(403, 'Bạn chưa được duyệt để học môn này.');
        }

        $quiz->load(['questions.options']);
        $submittedAnswers = $request->input('answers', []);
        
        $totalQuestions = $quiz->questions->count();
        $totalCorrect = 0;

        foreach ($quiz->questions as $question) {
            $correctOptionIds = $question->options->where('is_correct', true)->pluck('id')->toArray();
            
            if (!isset($submittedAnswers[$question->id])) {
                continue;
            }

            $userAnswer = $submittedAnswers[$question->id];
            
            if ($question->type === 'single_choice') {
                if (in_array((int)$userAnswer, $correctOptionIds)) {
                    $totalCorrect++;
                }
            } elseif ($question->type === 'multiple_choice') {
                // Ensure both arrays have the same exact values
                if (is_array($userAnswer)) {
                    $userAnswerInts = array_map('intval', $userAnswer);
                    sort($userAnswerInts);
                    sort($correctOptionIds);
                    if ($userAnswerInts === $correctOptionIds) {
                        $totalCorrect++;
                    }
                }
            }
        }

        $score = $totalQuestions > 0 ? round(($totalCorrect / $totalQuestions) * 100) : 0;

        // Lưu kết quả (QuizAttempt)
        $attempt = \App\Models\QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'score' => $score,
            'total_correct' => $totalCorrect,
            'total_questions' => $totalQuestions,
            'completed_at' => now(),
        ]);

        // Cập nhật Gamification (Points)
        // Rule: Only add points for correct questions on this attempt (10 pts per correct)
        // Alternatively, only add points if they beat their high score.
        // For simplicity, we just add points based on correct answers * 10 
        // to encourage completion. Wait, the prompt says "chỉ cộng điểm thưởng cho lần làm có điểm số cao nhất để tránh lạm dụng"
        
        $previousBest = \App\Models\QuizAttempt::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->where('id', '!=', $attempt->id)
            ->max('total_correct') ?? 0;

        if ($totalCorrect > $previousBest) {
            $pointsToAdd = ($totalCorrect - $previousBest) * 10;
            if ($pointsToAdd > 0) {
                $user->addPoints($pointsToAdd);
                session()->flash('points_earned', $pointsToAdd);
            }
        }
        
        $user->updateStreak();
        $user->last_activity_at = now();
        $user->save();

        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'type' => 'quiz_completed',
            'subject_id' => $subject->id,
            'lesson_id' => $quiz->lesson_id,
        ]);

        return redirect()->route('learning.quizzes.show', $quiz)->with([
            'success' => 'Đã nộp bài kiểm tra thành công!',
            'attempt' => $attempt
        ]);
    }

    public function showDeck(\App\Models\Deck $deck)
    {
        $userId = auth()->id();

        // Verify enrollment
        $isEnrolled = \App\Models\Enrollment::where('user_id', $userId)
            ->where('subject_id', $deck->lesson->subject_id)
            ->where('status', 'approved')
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'Bạn chưa được duyệt vào môn học này.');
        }

        // Gamification: Update streak when accessing flashcards
        if (method_exists(auth()->user(), 'updateStreak')) {
            auth()->user()->updateStreak();
        }

        // Lấy tất cả flashcard, join với review của user hiện tại
        $flashcards = $deck->flashcards()
            ->leftJoin('flashcard_reviews', function($join) use ($userId) {
                $join->on('flashcards.id', '=', 'flashcard_reviews.flashcard_id')
                     ->where('flashcard_reviews.user_id', '=', $userId);
            })
            ->select('flashcards.*', 'flashcard_reviews.next_review_at', 'flashcard_reviews.status as review_status')
            ->orderByRaw('CASE WHEN flashcard_reviews.next_review_at IS NULL THEN 0 WHEN flashcard_reviews.next_review_at <= GETDATE() THEN 1 ELSE 2 END ASC')
            ->orderBy('flashcard_reviews.next_review_at', 'ASC')
            ->get();

        return view('learning.deck', compact('deck', 'flashcards'));
    }

    public function reviewFlashcard(\Illuminate\Http\Request $request, \App\Models\Flashcard $flashcard)
    {
        $request->validate([
            'result' => 'required|in:remember,forget'
        ]);

        $userId = auth()->id();
        $review = \App\Models\FlashcardReview::firstOrNew([
            'user_id' => $userId,
            'flashcard_id' => $flashcard->id
        ]);

        $result = $request->result;

        if (!$review->exists) {
            $review->ease_factor = 2.5;
            $review->interval = 0;
            $review->status = 'learning';
        }

        if ($result === 'remember') {
            if ($review->interval == 0) {
                $review->interval = 1;
            } else {
                $review->interval = round($review->interval * $review->ease_factor, 1);
            }
            // Tăng ease_factor
            $review->ease_factor = min(3.0, $review->ease_factor + 0.1);
            $review->status = $review->interval > 21 ? 'mastered' : 'reviewing';
        } else {
            // Quên
            $review->interval = 1;
            $review->ease_factor = max(1.3, $review->ease_factor - 0.2);
            $review->status = 'learning';
        }

        // Add interval days
        $review->next_review_at = now()->addDays((int)ceil($review->interval));
        $review->save();

        return response()->json([
            'success' => true,
            'review' => $review
        ]);
    }
}
