@extends('layouts.app')

@section('title', 'Perfil')

@section('content')
    <div class="flex justify-between">
        <h1 class="text-3xl font-extrabold">Perfil</h1>
        <div class="flex justify-around">
            <x-icon-button name="Minhas avaliações" :href="route('reviews.index')"></x-icon-button>
        </div>
    </div>

    <form action="{{ route('users.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm" novalidate>
        @csrf
        @method('PUT')
        <x-field name="name" label="Nome" :value="old('name', $user->name)" />
        <x-field name="password" label="Nova Senha" type="password"/>
        <x-field name="password_confirmation" label="Digite a nova senha novamente" type="password" />


        <div class="mt-2 flex items-center gap-4">
            <button type="submit" class="bg-orange-500 cursor-pointer rounded-full  px-6  py-3 text-white font-bold  hover:bg-orange-600">Salvar alterações</button>
            <a href="{{ route('users.edit') }}" class="font-bold text-stone-600 hover:underline">Cancelar</a>
        </div>
    </form>
@endsection
