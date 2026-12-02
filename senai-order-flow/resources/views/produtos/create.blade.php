
@extends('layouts.app')

@section('conteudo')

<div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">

    <h1 class="text-2xl font-bold mb-4">
        Cadastrar Novo Produto Industrial
    </h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <strong>Corrija os erros abaixo antes de continuar:</strong>

            <ul class="list-disc ml-5 mt-1">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="categoria_id">Categoria</label>

            <select name="categoria_id" id="categoria_id">
                <option value="">Selecione...</option>

                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>

            @error('categoria_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="sku">Código SKU (ex.: PRD-1042)</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku') }}">

            @error('sku')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="nome">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}">

            @error('nome')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="preco">Preço Unitário (R$)</label>
            <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}">

            @error('preco')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="estoque">Estoque Inicial</label>
            <input type="number" name="estoque" id="estoque" value="{{ old('estoque', 0) }}">

            @error('estoque')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="imagem">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
            <input type="file" name="imagem" id="imagem" accept=".jpg,.jpeg,.png,.webp">

            @error('imagem')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">
            Salvar Produto
        </button>

    </form>

</div>

@endsection
