@props(['route'])

<form action="{{ $route }}" method="GET" class="rounded-2xl bg-white p-4 rounded-lg shadow-sm flex justify-between items-end" novalidate>
    <div class="grid sm:grid-cols-1 md:grid-cols-4 gap-4">
        {{ $slot }}
    </div>

    <button type="submit" title="Filtrar"
        class="flex justify-center gap-2  text-center items-center rounded-xl text-lg font-extrabold text-stone-700 border border-stone-200 py-2 px-5">
        <x-heroicon-o-funnel class="size-5" />Filtrar
    </button>
</form>
