<?php 
    include 'conexao.php';

    $query_geral = $mysqli->query("SELECT * FROM config_geral WHERE id= 1");
    $dados_geral = $query_geral->fetch_assoc();

    $query_sobre = $mysqli->query("SELECT * FROM sobre WHERE id=1");
    $dados_sobre = $query_sobre->fetch_assoc();

    $lista_skills   = $mysqli->query("SELECT * FROM skills ORDER BY id ASC");
    $lista_projetos = $mysqli->query("SELECT * FROM projeto ORDER BY id ASC");
    $lista_contatos = $mysqli->query("SELECT * FROM contatos ORDER BY id ASC");
    
    include 'components/header.php'; 
    include 'components/skills.php';
    include 'components/sobre.php';
    include 'components/projetos.php';
    include 'components/contatos.php';
    include 'components/footer.php';
?>


