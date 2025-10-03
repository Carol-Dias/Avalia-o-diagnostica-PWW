@extends('layouts.app')

@section('title', 'Tabela de Dados - Meu Site Laravel')

@section('content')
<section class="container section">
    <h2 class="section-title">Tabela de Dados</h2>
    <p class="section-description">Confira abaixo uma tabela com informações de exemplo demonstrando a estrutura de dados do sistema.</p>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Cidade</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dados as $item)
                <tr>
                    <td>{{ $item['Nome'] }}</td>
                    <td>{{ $item['Idade'] }}</td>
                    <td>{{ $item['Cidade'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="info-box">
        <h3>Informações Adicionais</h3>
        <p>Esta tabela demonstra como os dados podem ser organizados e apresentados de forma clara e estruturada. Em um sistema real, esses dados viriam de um banco de dados e poderiam incluir funcionalidades como ordenação, filtragem e paginação.</p>
        <p>O Laravel oferece ferramentas poderosas para trabalhar com dados, incluindo o Eloquent ORM para interação com bancos de dados e o Blade para renderização de templates.</p>
    </div>
</section>
@endsection