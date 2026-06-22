@extends('layouts.crud')

@section('title', 'Editar Fornecedor')
@section('content')

<form class="w-full max-w-md bg-white dark:bg-gray-800 p-6 rounded-lg shadow mx-auto" action="{{ url('suppliers/update') }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $supplier->id }}" />

    <h1 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Editar Fornecedor</h1>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <label class="block mb-1 text-gray-700 dark:text-gray-300">Nome:</label>
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" required name="name" type="text" value="{{ $supplier->name }}" />
    
    <label class="block mb-1 text-gray-700 dark:text-gray-300">Email:</label>
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" required name="email" type="email" value="{{ $supplier->email }}" />
    
    <label class="block mb-1 text-gray-700 dark:text-gray-300">Telefone:</label>
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" name="phone" type="text" value="{{ $supplier->phone }}" />
    
    <label class="block mb-1 text-gray-700 dark:text-gray-300">Endereço:</label>
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" name="address" type="text" value="{{ $supplier->address }}" />

    <div class="flex space-x-2">
        <input class="w-full p-2 rounded bg-blue-600 text-white cursor-pointer hover:bg-blue-700" type="submit" value="Salvar" />
        <a href="{{ url('/suppliers') }}" class="w-full p-2 rounded bg-gray-600 text-white text-center hover:bg-gray-700">Voltar</a>
    </div>
</form>

@endsection
