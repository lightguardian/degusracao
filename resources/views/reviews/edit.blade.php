@extends('layouts.app')

@section('title', 'Editar avaliação')

@section('content')
    <h1 class="text-3xl font-extrabold">Editar avaliação</h1>

    <form action="{{ route('reviews.update', $review) }}" method="POST" class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm" novalidate>
        @csrf
        @method('PUT')
        <p><span class="font-bold">comida:</span> {{ $review->food->name }}</p>
        <p><span class="font-bold">Pet:</span> {{ $review->pet->name }}</p>

        <div class="flex flex-col gap-1">
            <label for="stars" class="font-bold">Estrelas</label>
            <select id="stars" name="stars" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">
                <option value="">Escolha a nota</option>
                @for ($stars = 1; $stars <= 5; $stars++)
                    <option value="{{ $stars }}" @selected(old('stars', $review->stars) == $stars)>{{ $stars }}</option>
                @endfor
            </select>
            @error('stars')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <x-field name="price" label="Quanto você pagou na sua região? (R$)" :value="is_null($review->price) ? null : number_format($review->price / 100, 2, ',', '')" />

        <div class="flex flex-col gap-1">
            <label for="note" class="font-bold">Observação</label>
            <textarea id="note" name="note" rows="3" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-2 focus:border-orange-500 focus:outline-none">{{ old('note', $review->note) }}</textarea>
            @error('note')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-2 flex items-center gap-4">
            <button type="submit" class="cursor-pointer rounded-full bg-orange-500 px-6 py-3 font-bold text-white hover:bg-orange-600">Salvar alterações</button>
            <a href="{{ route('reviews.index') }}" class="font-bold text-stone-600 hover:underline">Cancelar</a>
        </div>
    </form>
@endsection
