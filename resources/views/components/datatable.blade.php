@props([
    'columns' => [],
    'pagination' => null,
    'empty' => 'Nenhum registro encontrado.',
])

<div class="flex flex-col gap-4">
    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left">
            <thead class="border-b border-stone-200 text-sm text-stone-500">
                <tr>
                    @foreach ($columns as $column)
                        <th class="px-4 py-3">{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="[&_td]:px-4 [&_td]:py-3 [&_tr]:border-b [&_tr]:border-stone-100 [&_tr:last-child]:border-0">
                @if ($slot->hasActualContent())
                    {{ $slot }}
                @else
                    <tr>
                        <td colspan="{{ count($columns) }}" class="py-8 text-center text-stone-500">{{ $empty }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    @if ($pagination)
        {{ $pagination->links() }}
    @endif
</div>
