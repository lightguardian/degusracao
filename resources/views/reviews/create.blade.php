@extends('layouts.app')

@section('title', 'Avaliar comida')

@section('content')
    <h1 class="text-3xl font-extrabold">Avaliar comida</h1>

    <form id="food-form" action="{{ route('reviews.create') }}" method="GET" class="hidden"></form>

    <form action="{{ route('reviews.store') }}" method="POST" class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm" novalidate>
        @csrf
        <input type="hidden" name="food_id" value="{{ $selectedFood ?: '' }}">

        <div class="flex flex-col gap-1">
            <label for="food" class="font-bold">Comida</label>
            <select id="food" name="food" form="food-form" onchange="this.form.submit()" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">
                <option value="">Escolha a comida</option>
                @foreach ($foods as $food)
                    <option value="{{ $food->id }}" @selected($selectedFood === $food->id)>{{ $food->name }}</option>
                @endforeach
            </select>
            @error('food_id')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="stars" class="font-bold">Estrelas</label>
            <select id="stars" name="stars" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">
                <option value="">Escolha a nota</option>
                @for ($stars = 1; $stars <= 5; $stars++)
                    <option value="{{ $stars }}" @selected(old('stars') == $stars)>{{ $stars }}</option>
                @endfor
            </select>
            @error('stars')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <x-field name="price" label="Quanto você pagou na sua região? (R$)" />

        <div class="flex flex-col gap-1">
            <label for="note" class="font-bold">Observação</label>
            <textarea id="note" name="note" rows="3" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">{{ old('note') }}</textarea>
            @error('note')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <span class="font-bold">Pets que comeram</span>
            <div class="flex flex-col">
                @foreach ($pets as $pet)
                    <div class="flex items-left justify-left gap-2 pt-5">
                        <span
                            class="text-center align-middle h-15 w-15 rounded-full text-orange-500 flex items-center justify-center font-extrabold text-md">
                            <input class="my-2 size-5" type="checkbox" name="pet_ids[]" value="{{ $pet->id }}" @checked(in_array($pet->id, old('pet_ids', [])))>
                        </span>
                        @if ($pet->photo_path)
                            <img class="w-15 h-15 object-cover rounded"
                                src="{{ asset('storage/pets/' . $pet->photo_path) }}" alt="{{ $pet->name }}">
                        @else
                            <span
                                class="flex w-15 h-15 bg-stone-200 rounded items-center justify-center text-center font-extrabold text-stone-500"
                            >Sem
                                foto
                            </span>
                        @endif
                       
                            <span class="font-extrabold text-lg flex flex-col justify-center items-center text-center align-middle"> {{ $pet->name }} </span>
                        
                    </div>                        
                @endforeach
                @if ($pets->isEmpty())
                    <p class="text-stone-500">Nenhum pet disponível. Todos os seus pets já avaliaram esta comida.</p>
                @endif
                @error('pet_ids')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>


        <div class="mt-2 flex items-center gap-4">
            <button type="submit" class="cursor-pointer rounded-full bg-orange-500 px-6 py-3 font-bold text-white hover:bg-orange-600">Avaliar</button>
            <a href="{{ route('foods.index') }}" class="font-bold text-stone-600 hover:underline">Cancelar</a>
        </div>
    </form>
@endsection
