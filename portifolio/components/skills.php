<div class="container b text-color">
    <?php
    if (isset($lista_skills) && $lista_skills) {
        $total_skills = $lista_skills->num_rows;

        if ($total_skills > 0) {
            $cols_md = min($total_skills, 6);
            ?>
            <div class="row skill-bar py-4 row-cols-1 row-cols-sm-2 row-cols-lg-<?php echo $cols_md; ?> g-4 text-center">
                <?php
                $contador = 0;
                while($skill = $lista_skills->fetch_assoc()) {
                    $contador++;
                    $classe_borda = ($contador === $total_skills) ? '' : 'skill-border';
                    ?>
                    <div class="col">
                        <div class="p-2 h-100 skill-item <?php echo $classe_borda; ?>">
                            <h6 class="fs-4 pb-2">
                                <?php echo htmlspecialchars($skill['nome_skill']); ?>
                            </h6>
                            <small class="text-black mt-4">
                                <?php echo htmlspecialchars($skill['descricao']); ?>
                            </small>
                        </div> 
                    </div>
                    <?php
                }
                ?>
            </div>
            <?php
        } else {
            echo "<div class='row py-4'><p class='text-center w-100'>Nenhuma habilidade cadastrada.</p></div>";
        }
    } else {
        echo "<div class='row py-4'><p class='text-center w-100'>Erro ao carregar habilidades.</p></div>";
    }
    ?>
</div>
