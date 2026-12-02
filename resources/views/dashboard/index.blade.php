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
                        class="aspect-square w-full rounded-2xl object-cover">
                    <span class="font-bold">{{ $pet->name }}</span>
                    <span class="text-stone-500">{{ $pet->species?->name ?? $pet->custom_species }}</span>
                </div>
            @endforeach
        </div>

        @if ($data['pets']->isEmpty())
            <p class="text-stone-500">Nenhum pet com foto ainda.</p>
        @endif
    </section>

    <div class="grid gap-6 md:grid-cols-2 sm:grid-cols-1">
        <section class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">Melhores</h2>

            @foreach ($data['bestFoods'] as $food)
                <div class="flex items-left justify-left gap-2 py-5">
                    <div class="">
                        <span class="text-center">{{ $loop->iteration + 1 }}</span>
                    </div>

                    <span> {{ $food->name }}</span>
                </div>

                <div class="flex justify-between">

                    <x-heroicon-o-star class="size-5" /> <span
                        class="font-bold text-orange-600">{{ number_format($food->average, 1, ',', '.') }} estrelas</span>
                </div>
            @endforeach

            < class="flex justify-between gap-2">

                <div class="flex justify-right items-right"></div>
            </>

            <ol class="flex flex-col gap-2">

            </ol>

            @if ($data['bestFoods']->isEmpty())
                <p class="text-stone-500">Nenhuma comida avaliada ainda.</p>
            @endif
        </section>

        <section class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">Mais avaliadas</h2>

            <ol class="flex flex-col gap-2">
                @foreach ($data['mostReviewedFoods'] as $food)
                    <li class="flex justify-between">
                        <span>{{ $loop->iteration }}. {{ $food->name }}</span>
                        <span class="font-bold text-orange-600">{{ $food->total }}
                            {{ $food->total == 1 ? 'avaliação' : 'avaliações' }}</span>
                    </li>
                @endforeach
            </ol>

            @if ($data['mostReviewedFoods']->isEmpty())
                <p class="text-stone-500">Nenhuma comida avaliada ainda.</p>
            @endif
        </section>
    </div>
@endsection
