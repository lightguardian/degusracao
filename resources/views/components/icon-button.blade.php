@props(['name', 'href'])

<a title="{{ $name }}" href="{{ $href }}" class="rounded-full bg-orange-500 px-4 py-2 font-bold text-white hover:bg-orange-600">
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        {{ $name }}
    @endif
</a>
