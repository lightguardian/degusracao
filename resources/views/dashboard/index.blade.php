@extends('layouts.app')

@section('title', 'Olá, ' . auth()->user()->name)

@section('content')
    <section>
        <div class="flex justify-between items-center w-full">
            <div class="flex flex-col gap-1">
                <h1 class="text-3xl font-extrabold">Olá, {{ auth()->user()->name }}</h1>
                <p class="text-stone-600">Veja o que os pets da comunidade andam comendo.</p>
            </div>

            <x-icon-button name="Cadastrar comida" :href="route('foods.create')" />
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <h2 class="text-xl font-bold">Pets da comunidade</h2>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($data['pets'] as $pet)
                <div class="flex flex-col">
                    <img src="{{ asset('storage/pets/' . $pet->photo_path) }}" alt="{{ $pet->name }}"
                        class="aspect-square w-full rounded-t-lg object-cover">
                    <div class="flex flex-col bg-white p-4 rounded-b-lg ">
                        <span class="font-extrabold text-lg capitalize">
                            <x-cut-text :text="$pet->name" :max="15" />
                        </span>
                        <span class="text-stone-500  capitalize">{{ $pet->species?->name ?? $pet->custom_species }}</span>
                    </div>

                </div>
            @endforeach
        </div>

        @if ($data['pets']->isEmpty())
            <p class="text-stone-500">Nenhum pet com foto ainda.</p>
        @endif
    </section>

    <div class="grid gap-6 md:grid-cols-2 sm:grid-cols-1">

        {{-- Melhores --}}
        <section class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">Melhores</h2>
            @foreach ($data['bestFoods'] as $food)
                @if ($loop->iteration > 1)
                    <div class="w-full bg-stone-100 h-1 rounded"></div>
                @endif
                <div class="flex justify-between items-center">

                    <div class="flex items-left justify-left gap-2 pt-5">
                        <span
                            class="text-center align-middle h-15 w-15 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center font-extrabold text-lg">{{ $loop->iteration }}</span>
                        @if ($food->photo_path)
                            <img class="w-15 h-15 object-cover rounded"
                                src="{{ asset('storage/foods/' . $food->photo_path) }}" alt="{{ $food->name }}">
                        @else
                            <span
                                class="flex w-15 h-15 bg-stone-200 rounded items-center justify-center text-center font-extrabold text-stone-500">Sem
                                foto</span>
                        @endif
                        <div class="flex flex-col justify-between">
                            <span class="font-bold text-lg">
                                <x-cut-text :text="$food->name" :max="20" />
                            </span>
                            <span class="text-stone-500"> {{ $translatedFood[$food->type->value] }} </span>
                        </div>
                    </div>

                    <div class="flex justify items-right gap-1">
                        <x-heroicon-o-star class="size-5 text-orange-500" />
                        <span class="font-extrabold text-stone-600">{{ number_format($food->average, 1, ',', '.') }}
                        </span>
                    </div>
                </div>
            @endforeach

            @if ($data['bestFoods']->isEmpty())
                <p class="text-stone-500">Nenhuma comida avaliada ainda.</p>
            @endif
        </section>

        {{-- Mais avaliadas --}}
        <section class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">Mais Avaliadas</h2>
            @foreach ($data['mostReviewedFoods'] as $food)
                @if ($loop->iteration > 1)
                    <div class="w-full bg-stone-100 h-1 rounded"></div>
                @endif
                <div class="flex justify-between items-center">

                    <div class="flex items-left justify-left gap-2 pt-5">
                        <span
                            class="text-center align-middle h-15 w-15 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center font-extrabold text-lg">{{ $loop->iteration }}</span>
                        @if ($food->photo_path)
                            <img class="w-15 h-15 object-cover rounded"
                                src="{{ asset('storage/foods/' . $food->photo_path) }}" alt="{{ $food->name }}">
                        @else
                            <span
                                class="flex w-15 h-15 bg-stone-200 rounded items-center justify-center text-center font-extrabold text-stone-500">Sem
                                foto</span>
                        @endif
                        <div class="flex flex-col justify-between">
                            <span class="font-bold text-lg"> 
                                <x-cut-text :text="$food->name" :max="15" />
                            </span>
                            <span class="text-stone-500"> {{ $translatedFood[$food->type->value] }} </span>
                        </div>
                    </div>

                    <div class="flex justify items-right gap-1">
                        <span class="font-extrabold text-stone-600">

                            {{ $food->total }} {{ $food->total == 1 ? 'avaliação' : 'avaliações' }}
                        </span>
                    </div>
                </div>
            @endforeach

            @if ($data['bestFoods']->isEmpty())
                <p class="text-stone-500">Nenhuma comida avaliada ainda.</p>
            @endif
        </section>
    </div>
@endsection
