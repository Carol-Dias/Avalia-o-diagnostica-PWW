@extends('layouts.app')

@section('title', 'Formulário de Contato - Meu Site Laravel')

@section('content')
<section class="container section">
    <h2 class="section-title">Entre em Contato</h2>
    <p class="section-description">Preencha o formulário abaixo e nossa equipe entrará em contato com você o mais breve possível.</p>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="form-container">
        <form action="{{ route('processar.formulario') }}" method="POST" class="contact-form">
            @csrf
            
            <div class="form-group">
                <label for="nome">Nome Completo *</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Digite seu nome completo" required>
                @error('nome')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="seu@email.com" required>
                @error('email')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}" placeholder="(00) 00000-0000">
            </div>

            <div class="form-group">
                <label for="assunto">Assunto</label>
                <select id="assunto" name="assunto">
                    <option value="">Selecione um assunto</option>
                    <option value="informacoes" {{ old('assunto') == 'informacoes' ? 'selected' : '' }}>Informações</option>
                    <option value="orcamento" {{ old('assunto') == 'orcamento' ? 'selected' : '' }}>Orçamento</option>
                    <option value="suporte" {{ old('assunto') == 'suporte' ? 'selected' : '' }}>Suporte</option>
                    <option value="outros" {{ old('assunto') == 'outros' ? 'selected' : '' }}>Outros</option>
                </select>
            </div>

            <div class="form-group">
                <label for="mensagem">Mensagem *</label>
                <textarea id="mensagem" name="mensagem" rows="5" placeholder="Digite sua mensagem aqui..." required>{{ old('mensagem') }}</textarea>
                @error('mensagem')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">Enviar Mensagem</button>
            </div>
        </form>

        <div class="contact-info">
            <h3>Outras Formas de Contato</h3>
            <div class="contact-item">
                <strong>E-mail:</strong> contato@meusite.com.br
            </div>
            <div class="contact-item">
                <strong>Telefone:</strong> (11) 1234-5678
            </div>
            <div class="contact-item">
                <strong>Endereço:</strong> Rua Exemplo, 123 - São Paulo, SP
            </div>
            <div class="contact-item">
                <strong>Horário:</strong> Segunda a Sexta, 9h às 18h
            </div>
        </div>
    </div>
</section>
@endsection