<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitória Queiroz | Desenvolvedora Web</title>
    <meta name="description" content="Portfólio de Vitória Queiroz, desenvolvedora web.">
    
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://fatecss.com.br/VITORIA/">
    <meta property="og:title" content="Vitória Queiroz | <?php echo htmlspecialchars($dados_geral['titulo']); ?>">
    <meta property="og:description" content="Portfólio de desenvolvimento de software. Estudante de Análise e Desenvolvimento de Sistemas com foco em tecnologias como React, Next.js, e Java.">
    <meta property="og:image" content="http://fatecss.com.br/VITORIA/images/foto-perfil.jpeg">
    <meta property="og:locale" content="pt_BR">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="http://fatecss.com.br/VITORIA/">
    <meta name="twitter:title" content="Vitória Queiroz | <?php echo htmlspecialchars($dados_geral['titulo']); ?>">
    <meta name="twitter:description" content="Portfólio de desenvolvimento de software. Estudante de Análise e Desenvolvimento de Sistemas com foco em tecnologias como React, Next.js, e Java.">
    <meta name="twitter:image" content="http://fatecss.com.br/VITORIA/images/foto-perfil.jpeg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
</head>
<body class="meu-grid">
    <nav class="navbar custom-border">
        <div class="container justify-content-center justify-content-md-end">
            <div class="nav-menu d-flex gap-3 py-2 fs-6">
                <a href="#home" class="nav-link">Home</a>
                <a href="#sobre" class="nav-link border-start border-dark ps-3">Sobre</a>
                <a href="#projetos" class="nav-link border-start border-dark ps-3">Projetos</a>
                <a href="#contato" class="nav-link border-start border-dark ps-3">Contato</a>
            </div>
        </div>
    </nav>
    <section class="hero-section position-relative overflow-hidden">
        <div class="floating-images" aria-hidden="true">
            <img src="images/imagem1.png" class="img-flutuante pos-1" alt="Elemento decorativo 1">
            <img src="images/imagem2.png" class="img-flutuante pos-2" alt="Elemento decorativo 2">
            <img src="images/imagem3.png" class="img-flutuante pos-3" alt="Elemento decorativo 3">
            <img src="images/imagem4.png" class="img-flutuante pos-4" alt="Elemento decorativo 4">
            <img src="images/imagem5.png" class="img-flutuante pos-5" alt="Elemento decorativo 5">
            <img src="images/imagem6.png" class="img-flutuante pos-6" alt="Elemento decorativo 6">
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="container-fluid text-dark">
                <hr class="my-0">

                <section id="home" class="container">
                    <div class="home-row row align-items-center py-5 my-4 my-md-5 text-dark g-4">
                        <div class="col-12 col-md-6 text-center text-md-start">
                            <h1><?php echo $dados_geral['titulo']; ?></h1>
                            <span class="fs-1 fw-bold"><?php echo $dados_geral['nome']; ?></span>
                            <p class="text-dark"><?php echo $dados_geral['subtitulo']; ?></p>
                        </div>
                        <div class="col-12 col-md-6 text-center py-4">
                            <img src="images/foto-perfil.jpeg" alt="Foto de perfil de Vitoria Queiroz, desenvolvedora web" class="img-fluid rounded-circle foto-perfil">
                        </div>
                    </div>
                </section>
            </div>
        </div>
