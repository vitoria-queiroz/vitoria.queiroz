<div class="container-fluid text-dark">
    <section id="projetos" class="py-5 mt-5">
        <div class="container text-center">
            <h2>Projetos</h2>
            <p>Conheça alguns dos projetos que desenvolvi recentemente.</p>
            
            <div class="row projects-grid py-4 py-md-5 mt-3 mt-md-5 g-4 justify-content-center">
                
                <?php
                if($lista_projetos && $lista_projetos->num_rows > 0) {
                    
                    while($projeto = $lista_projetos->fetch_assoc()) {
                                                
                        $url_projeto = !empty($projeto['link_projeto']) ? trim($projeto['link_projeto']) : '#';
                        ?>
                        
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 position-relative overflow-hidden">
                                
                                <?php if (!empty($projeto['imagem_projeto'])): ?>
                                    <img src="<?php echo $projeto['imagem_projeto']; ?>" 
                                         class="position-absolute top-0 start-0 w-100 h-100" 
                                         style="object-fit: cover; z-index: 0; filter: brightness(0.35);" 
                                         alt="Imagem representando o projeto">
                                <?php endif; ?>

                                <div class="position-relative d-flex flex-column h-100 p-3" style="z-index: 1;">
                                    <h6 class="fs-5 text-white mt-2"><?php echo htmlspecialchars($projeto['titulo_projeto']); ?></h6>
                                    
                                    <p class="text-white-50 small"><?php echo htmlspecialchars($projeto['subtitulo']); ?></p>
                                    
                                    <?php if($url_projeto !== '#'): ?>
                                        <a href="<?php echo $url_projeto; ?>" target="_blank" class="btn btn-light btn-sm mt-auto fw-bold text-decoration-none">Veja +</a>
                                    <?php else: ?>
                                        <button class="btn btn-light btn-sm mt-auto" disabled>Veja +</button>
                                    <?php endif; ?>
                                </div>
                                
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    echo "<p class='text-center text-muted'>Nenhum projeto cadastrado no momento.</p>";
                }
                ?>

            </div>
        </div>
    </section>
</div>