
@extends('layouts.app')

@section('conteudo')

<div>
    <h1>Editar Produto Industrial</h1>

    @if ($errors->any())
        <div>
            <strong>Corrija os erros abaixo:</strong>

            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="categoria_id">Categoria</label>

            <select name="categoria_id" id="categoria_id">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="sku">Código SKU</label>
            <input type="text" name="sku" id="sku"
                value="{{ old('sku', $produto->sku) }}">
        </div>

        <div>
            <label for="nome">Nome do Produto</label>
            <input type="text" name="nome" id="nome"
                value="{{ old('nome', $produto->nome) }}">
        </div>

        <div>
            <label for="preco">Preço Unitário</label>
            <input type="number" step="0.01" name="preco" id="preco"
                value="{{ old('preco', $produto->preco) }}">
        </div>

        <div>
            <label for="estoque">Estoque</label>
            <input type="number" name="estoque" id="estoque"
                value="{{ old('estoque', $produto->estoque) }}">
        </div>

        <div>
            <label for="imagem">Nova imagem</label>

            @if ($produto->imagem)
                <p>Imagem atual:</p>
                <img src="{{ asset('storage/' . $produto->imagem) }}"
                    alt="{{ $produto->nome }}" width="120">
            @endif

            <input type="file" name="imagem" id="imagem"
                accept=".jpg,.jpeg,.png,.webp">
        </div>

        <button type="submit">Atualizar Produto</button>
    </form>

    <a href="{{ route('produtos.index') }}">Voltar</a>
</div>

@endsection
