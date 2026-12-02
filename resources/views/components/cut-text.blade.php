@props([
    'text',
    'max'
])
<span title="{{ $text }}" {{ $attributes }}>{{ mb_substr($text, 0, $max) }}
    @if (strlen($text) > $max)
        ...
    @endif
</span>
