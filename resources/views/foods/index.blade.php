@extends('layouts.app')

@section('title', 'Comidas')

@section('content')
    <x-index-page title="Comidas">
        <x-slot:buttons>
            <x-icon-button name="Adicionar" :href="route('foods.create')">
                <x-heroicon-o-plus class="size-5" />
            </x-icon-button>
        </x-slot:buttons>

        <x-slot:filter>
            <x-filters :route="route('foods.index')">
                <x-field name="name" label="Nome" />
                <div class="flex flex-col gap-1">
                    <label for="type" class="font-bold">Tipo</label>
                    <select id="type" name="type"
                        class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">
                        <option value="">Escolha o tipo</option>
                        @foreach (\App\Enums\FoodType::cases() as $type)
                            <option value="{{ $type->value }}" @selected(old('type') == $type->value)>
                                {{ __('food_type.' . $type->value) }}</option>
                        @endforeach
                    </select>
                </div>
                </x-filter>
        </x-slot:filter>

        <x-slot:datatable>
            <x-datatable :columns="['Foto', 'Nome', 'Marca', 'Tipo', 'Média', 'Ações']" empty="Nenhuma comida cadastrada ainda.">
                @foreach ($foods as $food)
                    <tr>
                        <td>
                            @if ($food->photo_path)
                                <img src="{{ asset('storage/foods/' . $food->photo_path) }}" alt="{{ $food->name }}"
                                    class="size-12 rounded-full object-cover">
                            @else
                                <div
                                    class="flex size-12 items-center justify-center rounded-full bg-amber-100 text-orange-400">
                                    <x-heroicon-o-photo class="size-6" />
                                </div>
                            @endif
                        </td>
                        <td class="font-bold">{{ $food->name }}</td>
                        <td>{{ $food->brand }}</td>
                        <td>{{ __('food_type.' . $food->type->value) }}</td>
                        <td>
                            @if ($food->reviews_avg_stars)
                                {{ number_format($food->reviews_avg_stars, 1, ',', '.') }}
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <x-icon-button name="Avaliar" :href="route('reviews.create', ['food' => $food->id])">
                                    <x-heroicon-o-star class="size-5"/>
                                </x-icon-button>
                                @can('update', $food)
                                    <x-icon-button name="Editar" :href="route('foods.edit', $food)">
                                        <x-heroicon-o-pencil class="size-5" />
                                    </x-icon-button>
                                    <form action="{{ route('foods.destroy', $food) }}" method="POST"
                                        onsubmit="return confirm('Excluir {{ $food->name }}?')">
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
