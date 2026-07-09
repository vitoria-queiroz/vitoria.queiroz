<section id="sobre" class="py-5 mt-5">
    <div class="container text-center text-dark">
        <div class="row justify-content-center mb-4">
            <div class="col-12 col-lg-8">
                <h2>
                    <?php echo $dados_sobre['titulo'] ?? 'Sobre mim' ?>
                </h2>
                <p class="fs-4">
                    <?php echo $dados_sobre['descricao'] ?? 'Biografia não cadastrada'; ?>
                </p>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-12 col-md-4 text-center py-4">
                <img class="img-fluid mb-3" src="images/web.png" alt="Desenvolvimento Web Responsivo" style="max-height: 80px; object-fit: contain;">
                <h5 class="fw-bold text-dark">Desenvolvimento Web</h5>
                <p class="px-3 text-muted small">Construção de interfaces modernas utilizando HTML, CSS, JavaScript e frameworks como Bootstrap, garantindo que o visual seja fluido, limpo e adaptável.</p>
            </div>
            
            <div class="col-12 col-md-4 text-center py-4">
                <img class="img-fluid mb-3" src="images/evolution.png" alt="Evolução e Engenharia" style="max-height: 80px; object-fit: contain;">
                <h5 class="fw-bold text-dark">Evolução Contínua</h5>
                <p class="px-3 text-muted small">Dedicação em dominar novas tecnologias, arquiteturas limpas e estruturas de dados, aplicando sempre as melhores práticas.</p>
            </div>
            
            <div class="col-12 col-md-4 text-center py-4">
                <img class="img-fluid mb-3" src="images/puzzle.png" alt="Mentalidade Ágil" style="max-height: 80px; object-fit: contain;">
                <h5 class="fw-bold text-dark">Metodologia Ágil</h5>
                <p class="px-3 text-muted small">Prática na divisão de tarefas complexas em etapas menores e incrementais, garantindo flexibilidade, adaptabilidade e entregas constantes.</p>
            </div>
        </div>
        </div> 
    </div>
</section>