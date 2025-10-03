@extends('layouts.app')

@section('title', 'Início - Meu Site Laravel')

@section('content')
<section class="banner">
    <div class="banner-content">
        <h1>Bem-vindo ao Nosso Site</h1>
        <p>Soluções tecnológicas inovadoras para o seu negócio</p>
        <a href="{{ route('formulario') }}" class="btn-primary">Entre em Contato</a>
    </div>
</section>

<section class="container section">
    <h2 class="section-title">Sobre Nós</h2>
    <div class="about-content">
        <div class="about-text">
            <p>Somos uma empresa dedicada a fornecer soluções tecnológicas de ponta para empresas de todos os tamanhos. Nossa missão é transformar ideias em realidade através da inovação e excelência técnica.</p>
            <p>Com uma equipe altamente qualificada e anos de experiência no mercado, oferecemos serviços personalizados que atendem às necessidades específicas de cada cliente. Acreditamos que a tecnologia deve ser acessível, eficiente e capaz de impulsionar o crescimento dos negócios.</p>
            <p>Nossos valores fundamentais incluem integridade, inovação, colaboração e compromisso com a excelência. Trabalhamos em parceria com nossos clientes para entender seus desafios e desenvolver soluções que realmente fazem a diferença.</p>
        </div>
    </div>
</section>

<section class="container section">
    <h2 class="section-title">Nossos Serviços</h2>
    <div class="services-grid">
        <div class="service-card">
            <img src="{{ asset('images/tecnologia.jpg') }}" alt="Tecnologia Digital">
            <h3>Desenvolvimento Web</h3>
            <p>Criamos sites e aplicações web modernas, responsivas e otimizadas para oferecer a melhor experiência aos usuários.</p>
        </div>
        <div class="service-card">
            <img src="{{ asset('images/business.jpg') }}" alt="Soluções Empresariais">
            <h3>Consultoria Empresarial</h3>
            <p>Oferecemos consultoria especializada para ajudar sua empresa a implementar as melhores práticas tecnológicas.</p>
        </div>
        <div class="service-card">
            <img src="{{ asset('images/banner.jpg') }}" alt="Transformação Digital">
            <h3>Transformação Digital</h3>
            <p>Auxiliamos empresas na jornada de transformação digital, modernizando processos e sistemas legados.</p>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Pronto para Transformar seu Negócio?</h2>
        <p>Entre em contato conosco e descubra como podemos ajudar sua empresa a alcançar novos patamares.</p>
        <a href="{{ route('formulario') }}" class="btn-secondary">Fale Conosco</a>
    </div>
</section>
@endsection