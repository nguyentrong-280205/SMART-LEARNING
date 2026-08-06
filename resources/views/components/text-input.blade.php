@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-ink/20 bg-white px-4 py-2.5 text-base text-ink placeholder:text-ink/30 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30 focus:outline-none transition']) }}>