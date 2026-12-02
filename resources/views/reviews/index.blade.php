@extends('layouts.app')

@section('title', 'Minhas avaliações')

@section('content')
    <x-index-page title="Minhas avaliações">
        <x-slot:buttons>
            <x-icon-button name="Adicionar" href="{{ route('reviews.create') }}">
                <x-heroicon-o-plus class="size-5" />
            </x-icon-button>
        </x-slot:buttons>

        <x-slot:datatable>
            <x-datatable :columns="['Pet', 'Comida', 'Estrelas', 'Preço', 'Observação', 'Ações']" empty="Nenhuma avaliação cadastrada ainda.">
                @foreach ($reviews as $review)
                    <tr>
                        <td class="font-bold">{{ $review->pet->name }}</td>
                        <td>{{ $review->food->name }}</td>
                        <td>{{ $review->stars }}/5</td>
                        <td>
                            @if (! is_null($review->price))
                                R$ {{ number_format($review->price / 100, 2, ',', '.') }}
                            @endif
                        </td>
                        <td>{{ $review->note }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <x-icon-button name="Editar" :href="route('reviews.edit', $review)">
                                    <x-heroicon-o-pencil class="size-5" />
                                </x-icon-button>
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Excluir esta avaliação?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Excluir" class="cursor-pointer rounded-full bg-red-500 px-4 py-2 text-white hover:bg-red-600">
                                        <x-heroicon-o-trash class="size-5" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-datatable>
        </x-slot:datatable>
    </x-index-page>
@endsection
