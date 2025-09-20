<?php
/**
 * Template Name: Single Bolo
 * Template Post Type: bolo
 */

get_header();

// Obter informações do bolo
$preco = get_post_meta(get_the_ID(), '_catalogo_preco', true);
$thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
$whatsapp_link = catalogo_gerar_link_whatsapp(get_the_ID());

// URLs para redes sociais
$instagram_url = get_option('catalogo_instagram_url', '#');
$whatsapp_url = get_option('catalogo_whatsapp_url', '#');
?>

<div class="container single-bolo-container mt-5">
    <div class="row">
        <div class="col-md-6">
            <?php if ($thumbnail_url) : ?>
                <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title(); ?>" class="img-fluid rounded single-bolo-image">
            <?php endif; ?>
        </div>
        
        <div class="col-md-6">
            <h1 class="single-bolo-title"><?php the_title(); ?></h1>
            
            <?php if ($preco) : ?>
                <p class="single-bolo-price">R$ <?php echo esc_html($preco); ?></p>
            <?php endif; ?>
            
            <div class="single-bolo-content">
                <?php the_content(); ?>
            </div>
            
            <div class="single-bolo-actions mt-4">
                <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank" class="btn btn-success btn-lg btn-block">
                    <i class="fab fa-whatsapp"></i> Fazer pedido via WhatsApp
                </a>
                
                <a href="<?php echo get_post_type_archive_link('bolo'); ?>" class="btn btn-outline-secondary btn-block mt-2">
                    <i class="fas fa-arrow-left"></i> Voltar para o catálogo
                </a>
            </div>
            
            <div class="social-share mt-4">
                <p>Compartilhe este bolo:</p>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="fab fa-facebook"></i> Facebook
                </a>
                <a href="https://api.whatsapp.com/send?text=<?php echo rawurlencode('Confira este bolo: ' . get_the_title() . ' - ' . get_permalink()); ?>" target="_blank" class="btn btn-outline-success btn-sm">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
                <a href="https://www.instagram.com/" target="_blank" class="btn btn-outline-danger btn-sm">
                    <i class="fab fa-instagram"></i> Instagram
                </a>
            </div>
        </div>
    </div>
    
    <?php
    // Mostrar bolos relacionados (da mesma categoria)
    $terms = wp_get_post_terms(get_the_ID(), 'categoria_bolo');
    if (!empty($terms)) {
        $term_ids = wp_list_pluck($terms, 'term_id');
        
        $related_args = array(
            'post_type' => 'bolo',
            'posts_per_page' => 3,
            'post__not_in' => array(get_the_ID()),
            'tax_query' => array(
                array(
                    'taxonomy' => 'categoria_bolo',
                    'field' => 'term_id',
                    'terms' => $term_ids,
                )
            )
        );
        
        $related_bolos = new WP_Query($related_args);
        
        if ($related_bolos->have_posts()) :
            echo '<div class="related-bolos mt-5">';
            echo '<h3>Você também pode gostar</h3>';
            echo '<div class="row">';
            
            while ($related_bolos->have_posts()) : $related_bolos->the_post();
                $related_preco = get_post_meta(get_the_ID(), '_catalogo_preco', true);
                $related_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                $related_whatsapp_link = catalogo_gerar_link_whatsapp(get_the_ID());
                ?>
                
                <div class="col-md-4 mb-4">
                    <div class="card related-bolo-card">
                        <?php if ($related_thumbnail_url) : ?>
                            <img src="<?php echo esc_url($related_thumbnail_url); ?>" class="card-img-top" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php the_title(); ?></h5>
                            
                            <?php if ($related_preco) : ?>
                                <p class="preco">R$ <?php echo esc_html($related_preco); ?></p>
                            <?php endif; ?>
                            
                            <div class="btn-group" role="group">
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary">
                                    Detalhes
                                </a>
                                <a href="<?php echo esc_url($related_whatsapp_link); ?>" target="_blank" class="btn btn-success">
                                    Peça Agora
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
            <?php endwhile;
            
            echo '</div>';
            echo '</div>';
            
            wp_reset_postdata();
        endif;
    }
    ?>
</div>

<?php
// Incluir footer
include CATALOGO_PLUGIN_PATH . 'templates/footer-catalogo.php';

get_footer();