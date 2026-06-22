@extends('layouts.crud')

@section('title', 'Editar produto')
@section('content')

<form class="w-full max-w-md bg-white dark:bg-gray-800 p-6 rounded-lg shadow mx-auto" action="{{ url('products/update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $product->id }}">

    <h1 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Editar Produto</h1>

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
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" required name="name" type="text" value="{{ $product->name }}" />
    
    <label class="block mb-1 text-gray-700 dark:text-gray-300">Descrição:</label>
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" name="description" type="text" value="{{ $product->description }}" />
    
    <label class="block mb-1 text-gray-700 dark:text-gray-300">Quantidade:</label>
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" name="quantity" type="number" value="{{ $product->quantity }}" />
    
    <label class="block mb-1 text-gray-700 dark:text-gray-300">Preço:</label>
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" name="price" type="number" step="0.01" value="{{ $product->price }}" />

    <label class="block mb-1 text-gray-700 dark:text-gray-300">Tipo do produto:</label>
    <select class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" name="type_id">
        <option value="">Selecione</option>
        @foreach($types as $type)
        <option value="{{ $type->id }}" @selected($product->type_id == $type->id)>
            {{ $type->name }}
        </option>
        @endforeach
    </select>

    <label class="block mb-1 text-gray-700 dark:text-gray-300">Imagem:</label>
    @if($product->image)
        <div class="mb-2">
            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="h-20 w-20 object-cover rounded">
        </div>
    @endif
    <input class="w-full p-2 mb-4 rounded border dark:bg-gray-700 dark:text-white" name="image" type="file" />

    <div class="flex space-x-2">
        <input class="w-full p-2 rounded bg-blue-600 text-white cursor-pointer hover:bg-blue-700" type="submit" value="Salvar" />
        <a href="{{ url('/products') }}" class="w-full p-2 rounded bg-gray-600 text-white text-center hover:bg-gray-700">Voltar</a>
    </div>
</form>

@endsection
