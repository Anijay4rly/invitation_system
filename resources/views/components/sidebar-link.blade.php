@php
$active = request()->routeIs($route) ? 'bg-purple-100 text-purple-600 font-semibold' : 'text-gray-700 hover:bg-purple-50';
@endphp

<a href="{{ route($route) }}"
   class="flex items-center space-x-3 p-2 rounded {{ $active }}">
    <i class="fa-solid {{ $icon }}"></i>
    <span>{{ $label }}</span>
</a>
