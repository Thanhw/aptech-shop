@props([
    'user' => null,
    'size' => 'md',
    'class' => '',
])

@php
    $sizeMap = [
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-12 h-12 text-lg',
        'xl' => 'w-20 h-20 text-3xl',
    ];
    $sizeClass = $sizeMap[$size] ?? $sizeMap['md'];
@endphp

@if($user)
    <span class="{{ $sizeClass }} rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0 overflow-hidden {{ $class }}">
        @if($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}"
                 alt="{{ $user->username }}"
                 class="w-full h-full object-cover">
        @else
            {{ mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1)) }}
        @endif
    </span>
@endif