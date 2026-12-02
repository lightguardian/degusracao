@extends('layouts.app')

@section('title', 'Editar pet')

@section('content')
    <h1 class="text-3xl font-extrabold">Editar pet</h1>

    <form id="species-form" action="{{ route('pets.edit', $pet) }}" method="GET" class="hidden"></form>

    <form action="{{ route('pets.update', $pet) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm" novalidate>
        @csrf
        @method('PUT')
        <input type="hidden" name="species_id" value="{{ $selectedSpecies ?: '' }}">
        <x-field name="name" label="Nome" :value="$pet->name" />

        <div class="flex flex-col gap-1">
            <label for="species" class="font-bold">Espécie</label>
            <select id="species" name="species" form="species-form" onchange="this.form.submit()" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2">
                <option value="">Espécie customizada (preencher abaixo)</option>
                @foreach ($species as $option)
                    <option value="{{ $option->id }}" @selected($selectedSpecies === $option->id)>{{ $option->name }}</option>
                @endforeach
            </select>
            @error('species_id')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- <div class="flex flex-col gap-1">
            <label for="species_id" class="font-bold">Espécie</label>
            <select id="species_id" name="species_id" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">
                <option value="">Escolha a espécie</option>
                @foreach ($species as $option)
                    <option value="{{ $option->id }}" @selected(old('species_id') == $option->id)>{{ $option->name }}</option>
                @endforeach
            </select>
            @error('species_id')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div> --}}

        <x-field name="custom_species" label="Espécie customizada" :value="$pet->custom_species" />

        <div class="flex flex-col gap-1">
            <label for="breed_id" class="font-bold">Raça</label>
            <select id="breed_id" name="breed_id" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">
                <option value="">Raça customizada (preencher abaixo)</option>
                @foreach ($breeds as $breed)
                    <option value="{{ $breed->id }}" @selected(old('breed_id', $pet->breed_id) == $breed->id)>{{ $breed->name }}</option>
                @endforeach
            </select>
            @error('breed_id')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <x-field name="custom_breed" label="Raça customizada" :value="$pet->custom_breed" />

        <x-field name="weight_g" label="Peso (gramas)" type="number" :value="$pet->weight_g" />

        <x-field name="height_cm" label="Altura (cm)" type="number" :value="$pet->height_cm" />

        <label class="flex items-center gap-2 font-bold">
            <input type="hidden" name="neutered" value="0">
            <input type="checkbox" name="neutered" value="1" @checked(old('neutered', $pet->neutered))>
            Castrado
        </label>

        <x-field name="photo" label="Foto (jpg, png ou webp)" type="file" />

        <div class="mt-2 flex items-center gap-4">
            <button type="submit" class="cursor-pointer rounded-full bg-orange-500 px-6 py-3 font-bold text-white hover:bg-orange-600">Salvar alterações</button>
            <a href="{{ route('pets.index') }}" class="font-bold text-stone-600 hover:underline">Cancelar</a>
        </div>
    </form>
@endsection
