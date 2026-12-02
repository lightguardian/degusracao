@extends('layouts.app')

@section('title', 'Editar comida')

@section('content')
    <h1 class="text-3xl font-extrabold">Editar comida</h1>

    <form action="{{ route('foods.update', $food) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm" novalidate>
        @csrf
        @method('PUT')
        <x-field name="name" label="Nome" :value="$food->name" />

        <x-field name="brand" label="Marca" :value="$food->brand" />
        <div class="flex flex-col gap-1">
            <label for="type" class="font-bold">Tipo</label>
            <select id="type" name="type" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">
                <option value="">Escolha o tipo</option>
                @foreach ($foodTypes as $type)
                    <option value="{{ $type->value }}" @selected(old('type', $food->type->value) == $type->value)>
                        {{ $translatedFood[$type->value] }}
                    </option>
                @endforeach
            </select>
            @error('type')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <x-field name="photo" label="Foto (jpg, png ou webp)" type="file" />

        <div class="mt-2 flex items-center gap-4">
            <button type="submit" class="cursor-pointer rounded-full bg-orange-500 px-6 py-3 font-bold text-white hover:bg-orange-600">Salvar alterações</button>
            <a href="{{ route('foods.index') }}" class="font-bold text-stone-600 hover:underline">Cancelar</a>
        </div>
    </form>
@endsection
