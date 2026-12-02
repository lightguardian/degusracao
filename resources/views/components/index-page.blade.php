@props([
    'title',
    'buttons' => null,
    'filter' => null,
    'datatable' => null,
])
<div class="flex flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-extrabold">{{ $title }}</h1>

        @if ($buttons)
            <div class="flex gap-2">{{ $buttons }}</div>
        @endif
    </div>
    @if ($filter)
        <div class="rounded-2xl bg-white p-4">
            {{ $filter }}
        </div>
    @endif
    
    {{ $datatable }}




</div>