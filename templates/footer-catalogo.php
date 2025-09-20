<?php
$instagram_url = get_option('catalogo_instagram_url', '#');
$whatsapp_url = catalogo_obter_link_whatsapp_geral(); // Usando a nova função
?>

<footer class="catalogo-footer mt-5 py-4 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>🧁 Catálogo de Bolos NSG</h5>
                <p>Delícias artesanais feitas com ingredientes selecionados e muito carinho.</p>
            </div>
            <div class="col-md-4 text-center">
                <h5>Links Úteis</h5>
                <div class="d-flex justify-content-center gap-3 mt-3">
                    <a href="https://nicsweetgourmet.com.br" target="_blank" class="btn btn-outline-dark btn-sm">
                        <i class="fas fa-globe"></i> Site
                    </a>
                    <a href="https://nicsweetgourmet.com.br/blog" target="_blank" class="btn btn-outline-dark btn-sm">
                        <i class="fas fa-blog"></i> Blog
                    </a>
                </div>
            </div>
            <div class="col-md-4 text-md-right">
                <h5>Entre em Contato</h5>
                <div class="d-flex justify-content-md-end gap-3 mt-3">
                    <a href="<?php echo esc_url($instagram_url); ?>" target="_blank" class="text-dark social-footer-link" title="Instagram">
                        <i class="fab fa-instagram fa-2x"></i>
                    </a>
                    <a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" class="text-dark social-footer-link" title="WhatsApp">
                        <i class="fab fa-whatsapp fa-2x"></i>
                    </a>
                </div>
            </div>
        </div>
        <hr class="my-3">
        <div class="text-center">
            <small>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Todos os direitos reservados.</small>
        </div>
    </div>
</footer>

<!-- Botão Voltar ao Topo -->
<button id="backToTop" class="btn-back-to-top" title="Voltar ao Topo">
    <i class="fas fa-chevron-up"></i>
</button>