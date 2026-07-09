<?php
session_start();
include '../conexao.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header("Location: index.php");
    exit();
}

function voltar() {
    header("Location: painel.php?msg=ok");
    exit();
}

function executarQuery($mysqli, $sql, $params = [], $types = "") {
    $stmt = $mysqli->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function salvarImagem($nomeCampo, $imagemAtual = '') {
    if (empty($_FILES[$nomeCampo]['name']) || $_FILES[$nomeCampo]['error'] !== UPLOAD_ERR_OK) {
        return $imagemAtual;
    }
    $pasta = __DIR__ . '/../images/uploads/';
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);

    $extensao = pathinfo($_FILES[$nomeCampo]['name'], PATHINFO_EXTENSION);
    $nomeArquivo = uniqid('img_', true) . '.' . strtolower($extensao);
    
    if (move_uploaded_file($_FILES[$nomeCampo]['tmp_name'], $pasta . $nomeArquivo)) {
        return 'images/uploads/' . $nomeArquivo;
    }
    return $imagemAtual;
}

$acao = $_POST['acao'] ?? '';

if ($acao === 'salvar_tudo') {
    executarQuery($mysqli, "UPDATE config_geral SET titulo = ?, nome = ?, subtitulo = ? WHERE id = 1", 
        [trim($_POST['titulo'] ?? ''), trim($_POST['nome'] ?? ''), trim($_POST['subtitulo'] ?? '')], "sss");

    executarQuery($mysqli, "UPDATE sobre SET titulo = ?, descricao = ? WHERE id = 1", 
        [trim($_POST['titulo_sobre'] ?? ''), trim($_POST['descricao'] ?? '')], "ss");

    if (!empty($_POST['skill_id'])) {
        foreach ($_POST['skill_id'] as $id_skill) {
            $nome_s = trim($_POST['nome_skill'][$id_skill] ?? '');
            $desc_s = trim($_POST['descricao_skill'][$id_skill] ?? '');
            executarQuery($mysqli, "UPDATE skills SET nome_skill = ?, descricao = ? WHERE id = ?", [$nome_s, $desc_s, (int)$id_skill], "ssi");
        }
    }

    if (!empty($_POST['projeto_id'])) {
        foreach ($_POST['projeto_id'] as $id_proj) {
            $tit_p  = trim($_POST['titulo_projeto'][$id_proj] ?? '');
            $sub_p  = trim($_POST['subtitulo_projeto'][$id_proj] ?? '');
            $lnk_p  = trim($_POST['link_projeto'][$id_proj] ?? '');
            $img_at = $_POST['imagem_atual_' . $id_proj] ?? '';
            
            $imagem = salvarImagem('imagem_projeto_' . $id_proj, $img_at);
            executarQuery($mysqli, "UPDATE projeto SET titulo_projeto = ?, subtitulo = ?, link_projeto = ?, imagem_projeto = ? WHERE id = ?", [$tit_p, $sub_p, $lnk_p, $imagem, (int)$id_proj], "ssssi");
        }
    }

    if (!empty($_POST['contato_id'])) {
        foreach ($_POST['contato_id'] as $id_cont) {
            $tit_c  = trim($_POST['titulo_link'][$id_cont] ?? '');
            $lnk_c  = trim($_POST['link'][$id_cont] ?? '');
            $img_at = $_POST['imagem_link_atual_' . $id_cont] ?? '';
            
            $imagem = salvarImagem('imagem_link_' . $id_cont, $img_at);
            executarQuery($mysqli, "UPDATE contatos SET titulo_link = ?, link = ?, imagem_link = ? WHERE id = ?", [$tit_c, $lnk_c, $imagem, (int)$id_cont], "sssi");
        }
    }

    if (!empty($_POST['novas_skills_nome'])) {
        foreach ($_POST['novas_skills_nome'] as $i => $nome) {
            $desc = $_POST['novas_skills_desc'][$i] ?? '';
            executarQuery($mysqli, "INSERT INTO skills (nome_skill, descricao) VALUES (?, ?)", [trim($nome), trim($desc)], "ss");
        }
    }

    if (!empty($_POST['novos_projetos_titulo'])) {
        foreach ($_POST['novos_projetos_titulo'] as $i => $titulo) {
            $sub  = $_POST['novos_projetos_sub'][$i] ?? '';
            $link = $_POST['novos_projetos_link'][$i] ?? '';
            
            $imagem = '';
            if (!empty($_FILES['novos_projetos_img']['name'][$i])) {
                $_FILES['tmp_upload'] = [
                    'name'     => $_FILES['novos_projetos_img']['name'][$i],
                    'type'     => $_FILES['novos_projetos_img']['type'][$i],
                    'tmp_name' => $_FILES['novos_projetos_img']['tmp_name'][$i],
                    'error'    => $_FILES['novos_projetos_img']['error'][$i],
                    'size'     => $_FILES['novos_projetos_img']['size'][$i]
                ];
                $imagem = salvarImagem('tmp_upload', '');
            }

            executarQuery($mysqli, "INSERT INTO projeto (titulo_projeto, subtitulo, link_projeto, imagem_projeto) VALUES (?, ?, ?, ?)", [trim($titulo), trim($sub), trim($link), $imagem], "ssss");
        }
    }

    if (!empty($_POST['novos_contatos_titulo'])) {
        foreach ($_POST['novos_contatos_titulo'] as $i => $titulo) {
            $lnk      = $_POST['novos_contatos_link'][$i] ?? '';
            $randIndex = $_POST['novos_contatos_img_index'][$i] ?? '';
            
            $imagem = salvarImagem('novos_contatos_img_' . $randIndex, '');
            executarQuery($mysqli, "INSERT INTO contatos (titulo_link, link, imagem_link) VALUES (?, ?, ?)", [trim($titulo), trim($lnk), $imagem], "sss");
        }
    }

    if (!empty($_POST['skills_excluir'])) {
        foreach ($_POST['skills_excluir'] as $id) {
            executarQuery($mysqli, "DELETE FROM skills WHERE id = ?", [(int)$id], "i");
        }
    }
    if (!empty($_POST['projetos_excluir'])) {
        foreach ($_POST['projetos_excluir'] as $id) {
            executarQuery($mysqli, "DELETE FROM projeto WHERE id = ?", [(int)$id], "i");
        }
    }
    if (!empty($_POST['contatos_excluir'])) {
        foreach ($_POST['contatos_excluir'] as $id) {
            executarQuery($mysqli, "DELETE FROM contatos WHERE id = ?", [(int)$id], "i");
        }
    }

    voltar();
}

header("Location: painel.php");
exit();