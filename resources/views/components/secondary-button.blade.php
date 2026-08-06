<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-3 bg-white border border-ink/15 rounded-lg font-medium text-base text-ink hover:bg-ink/5 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition']) }}>
    {{ $slot }}
</button>