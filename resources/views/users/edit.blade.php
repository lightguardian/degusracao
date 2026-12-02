@extends('layouts.app')

@section('title', 'Conta')

@section('content')
    <h1 class="text-3xl font-extrabold">Conta</h1>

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
