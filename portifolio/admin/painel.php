<?php
session_start();
include '../conexao.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    session_destroy();
    header("Location: index.php");
    exit();
}
function buscaUm($mysqli, $sql) {
    $resultado = $mysqli->query($sql);
    return $resultado ? $resultado->fetch_assoc() : [];
}

$dados_geral = buscaUm($mysqli, "SELECT * FROM config_geral WHERE id = 1");
$dados_sobre = buscaUm($mysqli, "SELECT * FROM sobre WHERE id = 1");
$skills      = $mysqli->query("SELECT * FROM skills ORDER BY id ASC");
$projetos    = $mysqli->query("SELECT * FROM projeto ORDER BY id ASC");
$contatos    = $mysqli->query("SELECT * FROM contatos ORDER BY id ASC");

$mensagem = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Portfólio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../style.css?v=<?php echo filemtime('../style.css'); ?>">
</head>
<body>
    <nav class="navbar custom-border bg-white bg-opacity-50">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark text-decoration-none" href="index.php">Portfólio</a>
            <div class="d-flex gap-3 py-2 fs-6 ms-auto text-dark">
                <a href="#home" class="nav-link text-dark">Home</a>
                <a href="#sobre" class="nav-link border-start border-dark ps-3 text-dark">Sobre</a>
                <a href="#skills" class="nav-link border-start border-dark ps-3 text-dark">Skills</a>
                <a href="#projetos" class="nav-link border-start border-dark ps-3 text-dark">Projetos</a>
                <a href="#contatos" class="nav-link border-start border-dark ps-3 text-dark">Contatos</a>
                <a href="sair.php" class="nav-link border-start border-dark ps-3 text-danger fw-bold">Sair</a>
            </div>
        </div>
    </nav>

    <main class="container py-5 admin-page">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
            <div>
                <h1 class="fw-bold">Gerenciar Portfólio</h1>
            </div>
            <a href="index.php" class="btn btn-light border align-self-md-start px-4">Ver site</a>
        </div>

        <?php if ($mensagem == 'ok'): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                ✨ Todas as alterações e remoções foram salvas com sucesso!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="salvar.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="acao" value="salvar_tudo">

            <section id="home" class="admin-section">
                <h2 class="fw-bold mb-4">Seção Home</h2>
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" value="<?php echo htmlspecialchars($dados_geral['titulo'] ?? ''); ?>" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" value="<?php echo htmlspecialchars($dados_geral['nome'] ?? ''); ?>" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Subtítulo</label>
                        <input type="text" name="subtitulo" value="<?php echo htmlspecialchars($dados_geral['subtitulo'] ?? ''); ?>" class="form-control">
                    </div>
                </div>
            </section>

            <section id="sobre" class="admin-section">
                <h2 class="fw-bold mb-4">Seção Sobre Mim</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Título do Sobre</label>
                        <input type="text" name="titulo_sobre" value="<?php echo htmlspecialchars($dados_sobre['titulo'] ?? ''); ?>" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="4"><?php echo htmlspecialchars($dados_sobre['descricao'] ?? ''); ?></textarea>
                    </div>
                </div>
            </section>

            <section id="skills" class="admin-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="fw-bold m-0">Minhas Skills</h2>
                    <button type="button" class="btn btn-sm btn-outline-dark px-3 fw-bold" onclick="addSkillRow()">
                        + Adicionar Skill
                    </button>
                </div>
                
                <div id="container-skills" class="mt-2">
                    <?php while($skill = $skills->fetch_assoc()): ?>
                        <div class="row g-3 align-items-center admin-list-item pb-3 row-item-dinamico">
                            <input type="hidden" name="skill_id[]" value="<?php echo $skill['id']; ?>">
                            <div class="col-12 col-md-3">
                                <input type="text" name="nome_skill[<?php echo $skill['id']; ?>]" value="<?php echo htmlspecialchars($skill['nome_skill']); ?>" class="form-control" placeholder="Skill" required>
                            </div>
                            <div class="col-12 col-md-7">
                                <input type="text" name="descricao_skill[<?php echo $skill['id']; ?>]" value="<?php echo htmlspecialchars($skill['descricao']); ?>" class="form-control" placeholder="Descrição">
                            </div>
                            <div class="col-12 col-md-2 text-end">
                                <button type="button" class="btn btn-outline-danger btn-sm px-3 w-100" onclick="marcarExclusao(this, 'skills_excluir[]', <?php echo $skill['id']; ?>)">Remover</button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <section id="projetos" class="admin-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="fw-bold m-0">Meus Projetos</h2>
                    <button type="button" class="btn btn-sm btn-outline-dark px-3 fw-bold" onclick="addProjetoRow()">
                        + Adicionar Projeto
                    </button>
                </div>

                <div id="container-projetos" class="mt-2">
                    <?php while($proj = $projetos->fetch_assoc()): ?>
                        <div class="row g-3 align-items-center admin-list-item pb-3 row-item-dinamico">
                            <input type="hidden" name="projeto_id[]" value="<?php echo $proj['id']; ?>">
                            
                            <div class="col-12 col-md-2">
                                <input type="text" name="titulo_projeto[<?php echo $proj['id']; ?>]" value="<?php echo htmlspecialchars($proj['titulo_projeto']); ?>" class="form-control" placeholder="Título" required>
                            </div>
                            <div class="col-12 col-md-3">
                                <input type="text" name="subtitulo_projeto[<?php echo $proj['id']; ?>]" value="<?php echo htmlspecialchars($proj['subtitulo']); ?>" class="form-control" placeholder="Subtítulo">
                            </div>
                            <div class="col-12 col-md-3">
                                <input type="url" name="link_projeto[<?php echo $proj['id']; ?>]" value="<?php echo htmlspecialchars($proj['link_projeto'] ?? ''); ?>" class="form-control" placeholder="https://link-do-projeto.com">
                            </div>
                            <div class="col-12 col-md-2">
                                <input type="file" name="imagem_projeto_<?php echo $proj['id']; ?>" class="form-control">
                                <input type="hidden" name="imagem_atual_<?php echo $proj['id']; ?>" value="<?php echo $proj['imagem_projeto']; ?>">
                            </div>
                            <div class="col-12 col-md-2 text-end">
                                <button type="button" class="btn btn-outline-danger btn-sm px-3 w-100" onclick="marcarExclusao(this, 'projetos_excluir[]', <?php echo $proj['id']; ?>)">Remover</button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <section id="contatos" class="admin-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="fw-bold m-0">Meus Contatos</h2>
                    <button type="button" class="btn btn-sm btn-outline-dark px-3 fw-bold" onclick="addContatoRow()">
                        + Adicionar Contato
                    </button>
                </div>

                <div id="container-contatos" class="mt-2">
                    <?php while($cont = $contatos->fetch_assoc()): ?>
                        <div class="row g-3 align-items-center admin-list-item pb-3 row-item-dinamico">
                            <input type="hidden" name="contato_id[]" value="<?php echo $cont['id']; ?>">
                            
                            <div class="col-12 col-md-3">
                                <input type="text" name="titulo_link[<?php echo $cont['id']; ?>]" value="<?php echo htmlspecialchars($cont['titulo_link']); ?>" class="form-control" placeholder="Título" required>
                            </div>
                            <div class="col-12 col-md-4">
                                <input type="url" name="link[<?php echo $cont['id']; ?>]" value="<?php echo htmlspecialchars($cont['link']); ?>" class="form-control" placeholder="https://..." required>
                            </div>
                            <div class="col-12 col-md-3">
                                <input type="file" name="imagem_link_<?php echo $cont['id']; ?>" class="form-control">
                                <input type="hidden" name="imagem_link_atual_<?php echo $cont['id']; ?>" value="<?php echo $cont['imagem_link']; ?>">
                            </div>
                            <div class="col-12 col-md-2 text-end">
                                <button type="button" class="btn btn-outline-danger btn-sm px-3 w-100" onclick="marcarExclusao(this, 'contatos_excluir[]', <?php echo $cont['id']; ?>)">Remover</button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <div id="inputs-exclusao"></div>

            <div class="text-center my-5">
                <button type="submit" class="btn btn-admin btn-lg px-5 shadow fw-bold">Salvar</button>
            </div>
        </form>
    </main>

    <script>
        function marcarExclusao(button, inputName, id) {
            if(confirm("Deseja marcar este item para exclusão? Ele sumirá permanentemente quando você salvar.")) {
                if(id) {
                    const container = document.getElementById('inputs-exclusao');
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = inputName;
                    input.value = id;
                    container.appendChild(input);
                }
                button.closest('.row-item-dinamico').remove();
            }
        }

        function addSkillRow() {
            const container = document.getElementById('container-skills');
            const html = `
                <div class="row g-3 align-items-center admin-list-item pb-3 row-item-dinamico pt-2">
                    <div class="col-12 col-md-3">
                        <input type="text" name="novas_skills_nome[]" class="form-control" placeholder="Nova Skill" required>
                    </div>
                    <div class="col-12 col-md-7">
                        <input type="text" name="novas_skills_desc[]" class="form-control" placeholder="Descrição" >
                    </div>
                    <div class="col-12 col-md-2 text-end">
                        <button type="button" class="btn btn-outline-danger btn-sm px-3 w-100" onclick="this.closest('.row-item-dinamico').remove()">Remover</button>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
        }

        function addProjetoRow() {
            const container = document.getElementById('container-projetos');
            const html = `
                <div class="row g-3 align-items-center admin-list-item pb-3 row-item-dinamico pt-2">
                    <div class="col-12 col-md-2">
                        <input type="text" name="novos_projetos_titulo[]" class="form-control" placeholder="Novo Título" required>
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="text" name="novos_projetos_sub[]" class="form-control" placeholder="Subtítulo">
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="url" name="novos_projetos_link[]" class="form-control" placeholder="https://link-do-projeto.com">
                    </div>
                    <div class="col-12 col-md-2">
                        <input type="file" name="novos_projetos_img[]" class="form-control">
                    </div>
                    <div class="col-12 col-md-2 text-end">
                        <button type="button" class="btn btn-outline-danger btn-sm px-3 w-100" onclick="this.closest('.row-item-dinamico').remove()">Remover</button>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
        }

        function addContatoRow() {
            const container = document.getElementById('container-contatos');
            const randId = Date.now();
            const html = `
                <div class="row g-3 align-items-center admin-list-item pb-3 row-item-dinamico pt-2">
                    <div class="col-12 col-md-3">
                        <input type="text" name="novos_contatos_titulo[]" class="form-control" placeholder="Ex: GitHub" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <input type="url" name="novos_contatos_link[]" class="form-control" placeholder="https://..." required>
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="file" name="novos_contatos_img_${randId}" class="form-control">
                        <input type="hidden" name="novos_contatos_img_index[]" value="${randId}">
                    </div>
                    <div class="col-12 col-md-2 text-end">
                        <button type="button" class="btn btn-outline-danger btn-sm px-3 w-100" onclick="this.closest('.row-item-dinamico').remove()">Remover</button>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
        }
    </script>
</body>
</html>