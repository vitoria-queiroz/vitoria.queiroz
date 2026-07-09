<section id="contato">
    <div class="container text-center text-dark py-5 mt-4 mt-md-5">
        <h2>Contatos</h2>
        <div class="row py-4 py-md-5 mt-3 mt-md-5 g-4 justify-content-center">
            
            <?php
            if (isset($lista_contatos) && $lista_contatos && $lista_contatos->num_rows > 0) {
                while($contato = $lista_contatos->fetch_assoc()) {
                    $img_link = !empty($contato['imagem_link']) ? $contato['imagem_link'] : 'images/default.png'; 
                    ?>
                    
                    <div class="col-12 col-sm-6 col-md-4">
                        <a href="<?php echo $contato['link'];?>" target="_blank" rel="noopener noreferrer" class="contato-link text-decoration-none text-dark">
                            <img src="<?php echo $img_link; ?>" alt="<?php echo htmlspecialchars($contato['titulo_link']); ?>" class="img-fluid mb-2 contato-img">
                            <h5 class="mt-2"><?php echo htmlspecialchars($contato['titulo_link']); ?></h5>
                        </a>
                    </div>
                    
                    <?php
                }
            } else {
                echo "<p class='text-center text-muted'>Nenhum contato cadastrado no momento.</p>";
            }
            ?>
            
        </div>
    </div>
</section>