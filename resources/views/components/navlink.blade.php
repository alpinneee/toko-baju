@props(['active' => false])

@php
$classes = 'rounded-md px-3 py-1 text-xs font-normal transition-all duration-200';
$classes .= request()->routeIs($active) || request()->is($active) 
    ? ' bg-gray-300 text-slate-900 transform scale-105' 
    : ' text-slate-900 hover:bg-gray-400 hover:text-white hover:scale-105';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}
   aria-current="{{ request()->routeIs($active) || request()->is($active) ? 'page' : 'false' }}">
    {{ $slot }}
</a>
