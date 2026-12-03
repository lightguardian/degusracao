@extends('layouts.app')

@section('title', 'Avaliações da comunidade')

@section('content')
    <x-index-page title="Avaliações da comunidades">
        <x-slot:buttons>
            <x-icon-button name="Adicionar" href="{{ route('reviews.create') }}">
                <x-heroicon-o-plus class="size-5" />
            </x-icon-button>
        </x-slot:buttons>
        <x-slot:datatable>
            <x-filters :route="route('reviews.food-reviews')">
                <x-field label="Comida" name="filter_food"></x-field>
                <x-field label="Espécie" name="filter_species"></x-field>
            </x-filters>
           

            <x-datatable :columns="['Pet', 'Comida', 'Tutor', 'Estrelas', 'Preço', 'Observação', 'Ações']" empty="Nenhuma avaliação cadastrada ainda.">
                @foreach ($reviews as $review)
                    <tr>
                        <td class="flex flex-col justify-center items-center text-center">
                            @if ($review->pet_photo)
                                <img class="w-15 h-15 object-cover rounded"
                                    src="{{ asset('storage/pets/' . $review->pet_photo) }}" alt="{{ $review->pet_name }}">
                            @else
                                <span
                                    class="flex w-15 h-15 bg-stone-200 rounded items-center justify-center text-center font-extrabold text-stone-500">Sem
                                    foto
                                </span>
                            @endif

                            <span
                                class="font-bold text-md text-stone-400">
                                <x-cut-text :text="$review->pet_name" max="25" />
                            </span>



                        </td>
                        <td class="items-left">
                            <div class="flex flex-col justify-left items-left">
                            @if ($review->food_photo)
                                <img class="w-15 h-15 object-cover rounded"
                                    src="{{ asset('storage/foods/' . $review->food_photo) }}"
                                    alt="{{ $review->food_name }}">
                            @else
                                <span
                                    class="flex w-15 h-15 bg-stone-200 rounded items-center justify-center text-center font-extrabold text-stone-500">Sem
                                    foto
                                </span>
                            @endif

                            <span
                                class="font-bold text-md text-stone-400">
                                <x-cut-text :text="$review->food_name" max="10" />
                            </span>

                            </div>
                            

                        </td>
                        <td><x-cut-text :text="$review->tutor_name" max="25" /></td>
                        <td>
                            <div class="flex gap-1 text-orange-400">
                                <x-heroicon-o-star class="size-5"></x-heroicon-o-star>{{ $review->stars }}/5
                            </div>
                        </td>
                        <td>
                            @if (!is_null($review->price))
                                R$ {{ number_format($review->price / 100, 2, ',', '.') }}
                            @endif
                        </td>
                        <td>{{ $review->note }}</td>
                        <td>
                            <div class="flex items-center gap-2">

                                @can('update', $review)
                                    <x-icon-button name="Editar" :href="route('reviews.edit', $review)">
                                        <x-heroicon-o-pencil class="size-5" />
                                    </x-icon-button>
                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST"
                                        onsubmit="return confirm('Excluir esta avaliação?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Excluir"
                                            class="cursor-pointer rounded-full bg-red-500 px-4 py-2 text-white hover:bg-red-600">
                                            <x-heroicon-o-trash class="size-5" />
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-datatable>
        </x-slot:datatable>
    </x-index-page>
@endsection
