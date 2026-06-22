@props([
    'title',
    'value',
    'description',
    'color' => 'blue', // blue, emerald, violet, amber
])

@php
    // Map both component colors and Filament standard colors to the new solid vibrant palette
    $bgStyles = [
        'blue'    => 'bg-[#505DFF] shadow-[0_10px_20px_-10px_rgba(80,93,255,0.6)]',
        'emerald' => 'bg-[#0AB780] shadow-[0_10px_20px_-10px_rgba(10,183,128,0.6)]',
        'violet'  => 'bg-[#A33AFF] shadow-[0_10px_20px_-10px_rgba(163,58,255,0.6)]',
        'amber'   => 'bg-[#FF7A00] shadow-[0_10px_20px_-10px_rgba(255,122,0,0.6)]',
        'rose'    => 'bg-[#FF3366] shadow-[0_10px_20px_-10px_rgba(255,51,102,0.6)]',
        'cyan'    => 'bg-cyan-500 shadow-[0_10px_20px_-10px_rgba(6,182,212,0.6)]',
        
        // Filament native colors mapping
        'primary' => 'bg-[#505DFF] shadow-[0_10px_20px_-10px_rgba(80,93,255,0.6)]',
        'success' => 'bg-[#0AB780] shadow-[0_10px_20px_-10px_rgba(10,183,128,0.6)]',
        'warning' => 'bg-[#FF7A00] shadow-[0_10px_20px_-10px_rgba(255,122,0,0.6)]',
        'danger'  => 'bg-[#FF3366] shadow-[0_10px_20px_-10px_rgba(255,51,102,0.6)]',
        'info'    => 'bg-[#A33AFF] shadow-[0_10px_20px_-10px_rgba(163,58,255,0.6)]',
        'gray'    => 'bg-[#475569] shadow-[0_10px_20px_-10px_rgba(71,85,105,0.6)]',
    ];

    $textColors100 = [
        'blue' => 'text-white/80', 'emerald' => 'text-white/80', 'violet' => 'text-white/80', 'amber' => 'text-white/80',
        'rose' => 'text-white/80', 'cyan' => 'text-white/80', 'primary' => 'text-white/80', 'success' => 'text-white/80',
        'warning' => 'text-white/80', 'danger' => 'text-white/80', 'info' => 'text-white/80', 'gray' => 'text-white/80',
    ];

    $textColors200 = [
        'blue' => 'text-white/90', 'emerald' => 'text-white/90', 'violet' => 'text-white/90', 'amber' => 'text-white/90',
        'rose' => 'text-white/90', 'cyan' => 'text-white/90', 'primary' => 'text-white/90', 'success' => 'text-white/90',
        'warning' => 'text-white/90', 'danger' => 'text-white/90', 'info' => 'text-white/90', 'gray' => 'text-white/90',
    ];

    $bgClass = $bgStyles[$color] ?? $bgStyles['blue'];
    $text100 = $textColors100[$color] ?? $textColors100['blue'];
    $text200 = $textColors200[$color] ?? $textColors200['blue'];
@endphp

<div class="relative overflow-hidden rounded-[20px] p-6 {{ $bgClass }} text-white flex items-center justify-between transition-transform hover:-translate-y-1 duration-300">
    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white/5 blur-2xl"></div>
    <div class="relative z-10">
        <p class="text-sm font-medium {{ $text100 }}">{{ $title }}</p>
        <p class="text-4xl font-extrabold mt-1">{{ $value }}</p>
        <p class="text-xs {{ $text200 }} mt-2 font-medium">{{ $description }}</p>
    </div>
    <div class="relative z-10 p-4 bg-white/20 rounded-2xl backdrop-blur-sm border border-white/10">
        {{ $icon ?? $slot }}
    </div>
</div>
