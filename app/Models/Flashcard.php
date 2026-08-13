<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flashcard extends Model
{
    use HasFactory;

    protected $fillable = [
        'deck_id',
        'front',
        'back',
    ];

    public function deck()
    {
        return $this->belongsTo(Deck::class);
    }

    public function reviews()
    {
        return $this->hasMany(FlashcardReview::class);
    }
}
