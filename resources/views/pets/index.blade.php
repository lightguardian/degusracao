@extends('layouts.app')

@section('title', 'Meus pets')

@section('content')
    <x-index-page title="Meus pets">
        <x-slot:buttons>
            <x-icon-button name="Adicionar" href="{{ route('pets.create') }}">
                <x-heroicon-o-plus class="size-5" />
            </x-icon-button>
        </x-slot:buttons>

        <x-slot:datatable>
            <x-datatable :columns="['Foto', 'Nome', 'Espécie', 'Raça', 'Peso (kg)', 'Altura (m)', 'Castrado', 'Ações']" empty="Nenhum pet cadastrado ainda.">
                @foreach ($pets as $pet)
                    <tr>
                        <td>
                            @if ($pet->photo_path)
                                <img src="{{ asset('storage/pets/' . $pet->photo_path) }}" alt="{{ $pet->name }}" class="size-12 rounded-full object-cover">
                            @else
                                <div class="flex size-12 items-center justify-center rounded-full bg-amber-100 text-orange-400">
                                    <x-heroicon-o-photo class="size-6" />
                                </div>
                            @endif
                        </td>
                        <td class="font-bold">{{ $pet->name }}</td>
                        <td>{{ $pet->species?->name ?? $pet->custom_species }}</td>
                        <td>{{ $pet->breed?->name ?? $pet->custom_breed }}</td>
                        <td>
                            @if ($pet->weight_g)
                                {{ number_format($pet->weight_g / 1000, 1, ',', '.') }} kg
                            @endif
                        </td>
                        <td>
                            @if ($pet->height_cm)
                                {{ number_format($pet->height_cm / 100, 1, ',', '.') }} m
                            @endif
                        </td>
                        <td>
                            @if (! is_null($pet->neutered))
                                {{ $pet->neutered ? 'Sim' : 'Não' }}
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <x-icon-button name="Editar" :href="route('pets.edit', $pet)">
                                    <x-heroicon-o-pencil class="size-5" />
                                </x-icon-button>
                                <form action="{{ route('pets.destroy', $pet) }}" method="POST" onsubmit="return confirm('Excluir {{ $pet->name }}?')">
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
