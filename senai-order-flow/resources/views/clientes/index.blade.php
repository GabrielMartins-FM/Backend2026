@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card">
    <h2 style="color: #38bdf8; margin: 0 0 15px 0;">
        {{ $titulo }}
    </h2>

    <p style="color: #94a3b8;">
        Clientes industriais e seus respectivos perfis financeiros.
    </p>

    <table>
        <thead>
            <tr>
                <th>Razão Social</th>
                <th>CNPJ</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Limite de Crédito (1:1)</th>
                <th>Status Financeiro</th>
                <th>Pedidos Realizados</th>
            </tr>
        </thead>

        <tbody>
            @forelse($clientes as $cliente)
                <tr>
                    <td>
                        <strong>{{ $cliente->razao_social }}</strong>
                    </td>

                    <td>{{ $cliente->cnpj }}</td>

                    <td>{{ $cliente->email }}</td>

                    <td>{{ $cliente->telefone }}</td>

                    <td style="color: #38bdf8; font-weight: bold;">
                        R$
                        {{ number_format((float)($cliente->perfilFinanceiro->limite_credito ?? 0), 2, ',', '.') }}
                    </td>

                    <td>
                        <x-badge-status
                            :status="$cliente->perfilFinanceiro->status_credito ?? 'NORMAL'"
                        />
                    </td>

                    <td>
                        {{ $cliente->pedidos_count }} pedidos
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8;">
                        Nenhum cliente cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection