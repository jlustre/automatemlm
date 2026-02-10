@props([
'title',
'description' => null,
'icon' => null,
'value',
'trend' => null, // 'up', 'down', 'neutral'
'trendValue' => null
])

@php
$trendClasses = [
'up' => 'text-[#16a34a] dark:text-[#22c55e]',
'down' => 'text-[#dc2626] dark:text-[#ef4444]',
'neutral' => 'text-[#706f6c] dark:text-[#A1A09A]'
];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-[#161615] p-6 rounded-lg border border-[#e3e3e0]
    dark:border-[#3E3E3A]']) }}>
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <div class="flex items-center">
                @if($icon)
                <div class="mr-3">
                    {!! $icon !!}
                </div>
                @endif
                <div>
                    <p class="text-sm font-medium text-[#706f6c] dark:text-[#A1A09A]">{{ $title }}</p>
                    @if($description)
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">{{ $description }}</p>
                    @endif
                </div>
            </div>
            <div class="mt-2">
                <div class="flex items-baseline">
                    <p class="text-2xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">{{ $value }}</p>
                    @if($trend && $trendValue)
                    <p
                        class="ml-2 flex items-baseline text-sm font-medium {{ $trendClasses[$trend] ?? $trendClasses['neutral'] }}">
                        @if($trend === 'up')
                        <svg class="shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        @elseif($trend === 'down')
                        <svg class="shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        @endif
                        <span class="sr-only">{{ $trend === 'up' ? 'Increased' : ($trend === 'down' ? 'Decreased' : 'No
                            change') }} by</span>
                        {{ $trendValue }}
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>