@props([
    'title',
    'value',
    'description',
    'color' => 'blue', // blue, emerald, violet, amber
])

@php
    $gradients = [
        'blue' => 'from-blue-500 to-indigo-600 shadow-blue-500/20',
        'emerald' => 'from-emerald-500 to-teal-600 shadow-emerald-500/20',
        'violet' => 'from-violet-500 to-purple-600 shadow-purple-500/20',
        'amber' => 'from-amber-500 to-orange-600 shadow-orange-500/20',
        'rose' => 'from-rose-500 to-red-600 shadow-rose-500/20',
        'cyan' => 'from-cyan-500 to-blue-600 shadow-cyan-500/20',
    ];

    $textColors100 = [
        'blue' => 'text-blue-100',
        'emerald' => 'text-emerald-100',
        'violet' => 'text-violet-100',
        'amber' => 'text-amber-100',
        'rose' => 'text-rose-100',
        'cyan' => 'text-cyan-100',
    ];

    $textColors200 = [
        'blue' => 'text-blue-200',
        'emerald' => 'text-emerald-200',
        'violet' => 'text-violet-200',
        'amber' => 'text-amber-200',
        'rose' => 'text-rose-200',
        'cyan' => 'text-cyan-200',
    ];

    $gradientClass = $gradients[$color] ?? $gradients['blue'];
    $text100 = $textColors100[$color] ?? $textColors100['blue'];
    $text200 = $textColors200[$color] ?? $textColors200['blue'];
@endphp

<div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br {{ $gradientClass }} shadow-lg text-white flex items-center justify-between transition-transform hover:scale-[1.02]">
    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
    <div class="relative z-10">
        <p class="text-sm font-medium {{ $text100 }}">{{ $title }}</p>
        <p class="text-4xl font-extrabold mt-1">{{ $value }}</p>
        <p class="text-xs {{ $text200 }} mt-2 font-medium">{{ $description }}</p>
    </div>
    <div class="relative z-10 p-4 bg-white/20 rounded-2xl backdrop-blur-sm border border-white/10">
        {{ $icon ?? $slot }}
    </div>
</div>
