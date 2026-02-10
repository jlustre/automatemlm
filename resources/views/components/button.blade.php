@props([
'variant' => 'primary', // primary, secondary, danger, success
'size' => 'md', // sm, md, lg
'href' => null,
'type' => 'button'
])

@php
$baseClasses = 'inline-flex items-center justify-center font-medium rounded-md transition-colors focus:outline-none
focus:ring-2 focus:ring-offset-2';

$variants = [
'primary' => 'bg-[#F53003] dark:bg-[#F61500] text-white hover:bg-[#d42a02] dark:hover:bg-[#e01400]
focus:ring-[#F53003]',
'secondary' => 'bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] hover:bg-black dark:hover:bg-white
focus:ring-[#1b1b18]',
'danger' => 'bg-[#dc2626] dark:bg-[#ef4444] text-white hover:bg-[#b91c1c] dark:hover:bg-[#dc2626] focus:ring-[#dc2626]',
'success' => 'bg-[#16a34a] dark:bg-[#22c55e] text-white hover:bg-[#15803d] dark:hover:bg-[#16a34a]
focus:ring-[#16a34a]',
'outline' => 'border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] hover:bg-[#f5f5f4]
dark:hover:bg-[#2a2a28] focus:ring-[#F53003]'
];

$sizes = [
'sm' => 'px-3 py-1.5 text-sm',
'md' => 'px-4 py-2 text-sm',
'lg' => 'px-6 py-3 text-base'
];

$classes = $baseClasses . ' ' . $variants[$variant] . ' ' . $sizes[$size];
@endphp

@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
@endif