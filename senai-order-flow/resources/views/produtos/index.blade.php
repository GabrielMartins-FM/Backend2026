
@extends('layouts.app')

@section('conteudo')

<div>
    <h1>Produtos Industriais</h1>

    @if (session('sucesso'))
        <p>{{ session('sucesso') }}</p>
    @endif

    <a href="{{ route('produtos.create') }}">
        Cadastrar Novo Produto
    </a>

    @forelse ($produtos as $produto)
        <div>
            <h3>{{ $produto->nome }}</h3>

            <p>SKU: {{ $produto->sku }}</p>
            <p>Preço: R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</p>
            <p>Estoque: {{ $produto->estoque }}</p>
            <p>Categoria: {{ $produto->categoria->nome }}</p>

            @if ($produto->imagem)
                <img
                    src="{{ asset('storage/' . $produto->imagem) }}"
                    alt="{{ $produto->nome }}"
                    width="120"
                >
            @endif

            <a href="{{ route('produtos.edit', $produto) }}">
                Editar Produto
            </a>
        </div>
    @empty
        <p>Nenhum produto cadastrado.</p>
    @endforelse

    {{ $produtos->links() }}
</div>

@endsection
