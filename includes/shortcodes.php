<?php
// Shortcode para exibir o catálogo completo com todas as seções
function catalogo_completo_shortcode($atts) {
    ob_start();
    
    // Incluir header
    if (file_exists(CATALOGO_PLUGIN_PATH . 'templates/header-catalogo.php')) {
        include CATALOGO_PLUGIN_PATH . 'templates/header-catalogo.php';
    }
    
    echo '<main class="container my-5">';
    
    // Seção de Destaques
    echo catalogo_secao_destaques();
    
    // Seção Todos os Produtos
    echo catalogo_secao_todos();
    
    // Seção Bolos
    echo catalogo_secao_bolos();
    
    // Seção Sobremesas  
    echo catalogo_secao_sobremesas();
    
    // Seção Outros Produtos
    echo catalogo_secao_outros_produtos();
    
    // Seção de Contato
    echo catalogo_secao_contato();
    
    echo '</main>';
    
    // Botão voltar ao topo
    echo '<button id="backToTop" class="btn-back-to-top" title="Voltar ao Topo">';
    echo '<i class="fas fa-chevron-up"></i>';
    echo '</button>';
    
    // Incluir footer
    if (file_exists(CATALOGO_PLUGIN_PATH . 'templates/footer-catalogo.php')) {
        include CATALOGO_PLUGIN_PATH . 'templates/footer-catalogo.php';
    }
    
    return ob_get_clean();
}
add_shortcode('catalogo_completo', 'catalogo_completo_shortcode');

// Função para seção de destaques
function catalogo_secao_destaques() {
    ob_start();
    
    $args = array(
        'post_type' => 'bolo',
        'posts_per_page' => 3,
        'meta_query' => array(
            array(
                'key' => '_catalogo_destaque',
                'value' => 'on',
                'compare' => '='
            )
        ),
        'post_status' => 'publish'
    );
    
    $destaques = new WP_Query($args);
    
    if ($destaques->have_posts()) :
    ?>
    <section id="destaques" class="mb-5">
        <h2 class="text-center mb-4">✨ Nossos Destaques</h2>
        <div class="row">
            <?php while ($destaques->have_posts()) : $destaques->the_post();
                $preco = get_post_meta(get_the_ID(), '_catalogo_preco', true);
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: 'https://via.placeholder.com/300x200/ff69b4/ffffff?text=' . urlencode(get_the_title());
            ?>
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100 destaque" data-post-id="<?php echo get_the_ID(); ?>" data-content="<?php echo esc_attr(get_the_content()); ?>">
                    <img src="<?php echo esc_url($thumbnail_url); ?>" class="card-img-top" alt="<?php the_title_attribute(); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo get_the_excerpt() ?: wp_trim_words(get_the_content(), 15); ?></p>
                        <?php if ($preco) : ?>
                            <p class="preco text-success fw-bold fs-5">R$ <?php echo esc_html($preco); ?></p>
                        <?php endif; ?>
                        <div class="btn-group mt-auto">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?php echo get_the_ID(); ?>">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="#" class="btn btn-success btn-sm" onclick="pedirViaWhatsApp('<?php echo esc_js(get_the_title()); ?>', 'R$ <?php echo esc_js($preco); ?>')">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    endif;
    
    return ob_get_clean();
}

// Função para seção todos os produtos
function catalogo_secao_todos() {
    ob_start();
    
    $args = array(
        'post_type' => 'bolo',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    );
    
    $todos = new WP_Query($args);
    
    if ($todos->have_posts()) :
    ?>
    <section id="todos" class="mb-5">
        <h2 class="text-center mb-4">🎂 Todos os Nossos Produtos</h2>
        <div class="row">
            <?php while ($todos->have_posts()) : $todos->the_post();
                $preco = get_post_meta(get_the_ID(), '_catalogo_preco', true);
                $destaque = get_post_meta(get_the_ID(), '_catalogo_destaque', true);
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: 'https://via.placeholder.com/300x200/ff6b6b/ffffff?text=' . urlencode(get_the_title());
            ?>
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100 <?php echo ($destaque == 'on') ? 'destaque' : ''; ?>" data-post-id="<?php echo get_the_ID(); ?>" data-content="<?php echo esc_attr(get_the_content()); ?>">
                    <img src="<?php echo esc_url($thumbnail_url); ?>" class="card-img-top" alt="<?php the_title_attribute(); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo get_the_excerpt() ?: wp_trim_words(get_the_content(), 15); ?></p>
                        <?php if ($preco) : ?>
                            <p class="preco text-success fw-bold fs-5">R$ <?php echo esc_html($preco); ?></p>
                        <?php endif; ?>
                        <div class="btn-group mt-auto">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTodos<?php echo get_the_ID(); ?>">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="#" class="btn btn-success btn-sm" onclick="pedirViaWhatsApp('<?php echo esc_js(get_the_title()); ?>', 'R$ <?php echo esc_js($preco); ?>')">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    endif;
    
    return ob_get_clean();
}

// Função para seção bolos
function catalogo_secao_bolos() {
    return catalogo_secao_por_categoria('bolos', '🎂 Nossos Bolos');
}

// Função para seção sobremesas
function catalogo_secao_sobremesas() {
    return catalogo_secao_por_categoria('sobremesas', '🍮 Nossas Sobremesas');
}

// Função genérica para seções por categoria
function catalogo_secao_por_categoria($categoria_slug, $titulo) {
    ob_start();
    
    $args = array(
        'post_type' => 'bolo',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'categoria_bolo',
                'field' => 'slug',
                'terms' => $categoria_slug,
            )
        )
    );
    
    $produtos = new WP_Query($args);
    
    if ($produtos->have_posts()) :
    ?>
    <section id="<?php echo esc_attr($categoria_slug); ?>" class="mb-5">
        <h2 class="text-center mb-4"><?php echo esc_html($titulo); ?></h2>
        <div class="row">
            <?php while ($produtos->have_posts()) : $produtos->the_post();
                $preco = get_post_meta(get_the_ID(), '_catalogo_preco', true);
                $destaque = get_post_meta(get_the_ID(), '_catalogo_destaque', true);
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: 'https://via.placeholder.com/300x200/4ecdc4/ffffff?text=' . urlencode(get_the_title());
            ?>
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100 <?php echo ($destaque == 'on') ? 'destaque' : ''; ?>" data-post-id="<?php echo get_the_ID(); ?>" data-content="<?php echo esc_attr(get_the_content()); ?>">
                    <img src="<?php echo esc_url($thumbnail_url); ?>" class="card-img-top" alt="<?php the_title_attribute(); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo get_the_excerpt() ?: wp_trim_words(get_the_content(), 15); ?></p>
                        <?php if ($preco) : ?>
                            <p class="preco text-success fw-bold fs-5">R$ <?php echo esc_html($preco); ?></p>
                        <?php endif; ?>
                        <div class="btn-group mt-auto">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCategoria<?php echo get_the_ID(); ?>">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="#" class="btn btn-success btn-sm" onclick="pedirViaWhatsApp('<?php echo esc_js(get_the_title()); ?>', 'R$ <?php echo esc_js($preco); ?>')">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    endif;
    
    return ob_get_clean();
}

// Função para seção outros produtos
function catalogo_secao_outros_produtos() {
    ob_start();
    ?>
    <section id="outros-produtos" class="mb-5">
        <h2 class="text-center mb-4">🛍️ Outros Produtos</h2>
        <div class="row">
            <!-- Produtos fixos conforme definido no demo -->
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100">
                    <img src="https://via.placeholder.com/300x200/ff8c00/ffffff?text=Torta+Salgada" class="card-img-top" alt="Torta Salgada">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">🥧 Torta Salgada</h5>
                        <p class="card-text flex-grow-1">Torta salgada com recheio de frango, palmito e queijo. Perfeita para eventos e reuniões!</p>
                        <p class="preco text-success fw-bold fs-5">R$ 35,00</p>
                        <div class="btn-group mt-auto">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalOutros1">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="#" class="btn btn-success btn-sm" onclick="pedirViaWhatsApp('Torta Salgada', 'R$ 35,00')">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100">
                    <img src="https://via.placeholder.com/300x200/ff69b4/ffffff?text=Docinhos+Variados" class="card-img-top" alt="Docinhos Variados">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">🍬 Docinhos Variados</h5>
                        <p class="card-text flex-grow-1">Bandeja com brigadeiros, beijinhos, cajuzinhos e outros docinhos gourmet. Mínimo 50 unidades.</p>
                        <p class="preco text-success fw-bold fs-5">R$ 2,50/un</p>
                        <div class="btn-group mt-auto">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalOutros2">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="#" class="btn btn-success btn-sm" onclick="pedirViaWhatsApp('Docinhos Variados', 'R$ 2,50 por unidade')">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100">
                    <img src="https://via.placeholder.com/300x200/8b4513/ffffff?text=Chocolate+no+Palito" class="card-img-top" alt="Chocolate no Palito">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">🍭 Chocolate no Palito</h5>
                        <p class="card-text flex-grow-1">Chocolate belga moldado no palito, formato personalizado. Ideal para lembrancinhas!</p>
                        <p class="preco text-success fw-bold fs-5">R$ 4,00/un</p>
                        <div class="btn-group mt-auto">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalOutros3">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="#" class="btn btn-success btn-sm" onclick="pedirViaWhatsApp('Chocolate no Palito', 'R$ 4,00 por unidade')">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

// Função para seção de contato
function catalogo_secao_contato() {
    ob_start();
    ?>
    <section id="contato" class="mb-5">
        <h2 class="text-center mb-4">📞 Entre em Contato</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h5 class="card-title text-center mb-4">💬 Faça seu pedido personalizado!</h5>
                        <p class="text-center text-muted mb-4">Preencha o formulário abaixo e entraremos em contato via WhatsApp</p>
                        
                        <form id="contatoForm" class="contact-form">
                            <div class="mb-3">
                                <label for="nome" class="form-label">
                                    <i class="fas fa-user text-primary"></i> Nome Completo *
                                </label>
                                <input type="text" class="form-control" id="nome" name="nome" required 
                                       placeholder="Digite seu nome completo">
                                <div class="invalid-feedback">Por favor, informe seu nome.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="telefone" class="form-label">
                                    <i class="fas fa-phone text-success"></i> Telefone/WhatsApp *
                                </label>
                                <input type="tel" class="form-control" id="telefone" name="telefone" required 
                                       placeholder="(XX) XXXXX-XXXX" maxlength="15">
                                <div class="invalid-feedback">Por favor, informe seu telefone.</div>
                                <small class="form-text text-muted">Incluir DDD para melhor atendimento</small>
                            </div>
                            
                            <div class="mb-4">
                                <label for="mensagem" class="form-label">
                                    <i class="fas fa-comment-dots text-info"></i> Mensagem *
                                </label>
                                <textarea class="form-control" id="mensagem" name="mensagem" rows="4" required 
                                          placeholder="Descreva o bolo ou sobremesa que deseja, sabor, tamanho, data da entrega, etc."></textarea>
                                <div class="invalid-feedback">Por favor, descreva o que deseja encomendar.</div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg contact-submit-btn">
                                    <i class="fab fa-whatsapp"></i> Enviar via WhatsApp
                                    <span class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                                </button>
                            </div>
                        </form>
                        
                        <div id="successMessage" class="alert alert-success mt-3 d-none">
                            <i class="fas fa-check-circle"></i> 
                            <strong>Sucesso!</strong> Seus dados foram salvos e você será redirecionado para o WhatsApp.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

// Shortcode para exibir apenas os itens em destaque
function catalogo_destaques_shortcode($atts) {
    ob_start();
    
    // Incluir header
    if (file_exists(CATALOGO_PLUGIN_PATH . 'templates/header-catalogo.php')) {
        include CATALOGO_PLUGIN_PATH . 'templates/header-catalogo.php';
    }
    
    // Query para buscar os bolos em destaque
    $args = array(
        'post_type' => 'bolo',
        'posts_per_page' => -1,
        'order' => 'ASC',
        'orderby' => 'title',
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => '_catalogo_destaque',
                'value' => 'on',
                'compare' => '='
            )
        )
    );
    
    $bolos = new WP_Query($args);
    
    if ($bolos->have_posts()) :
        echo '<div class="container catalogo-container mt-4">';
        echo '<h2 class="text-center mb-4">Nossos Destaques</h2>';
        echo '<div class="row">';
        
        while ($bolos->have_posts()) : $bolos->the_post();
            $preco = get_post_meta(get_the_ID(), '_catalogo_preco', true);
            $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $whatsapp_link = catalogo_gerar_link_whatsapp(get_the_ID());
            ?>
            
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100 destaque">
                    <?php if ($thumbnail_url) : ?>
                        <img src="<?php echo esc_url($thumbnail_url); ?>" class="card-img-top" alt="<?php the_title_attribute(); ?>">
                    <?php else : ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-muted">Sem imagem</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo get_the_excerpt(); ?></p>
                        
                        <?php if ($preco) : ?>
                            <p class="preco text-success font-weight-bold">R$ <?php echo esc_html($preco); ?></p>
                        <?php endif; ?>
                        
                        <div class="btn-group mt-auto" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modalBoloDestaque<?php echo get_the_ID(); ?>">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank" class="btn btn-success btn-sm">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Modal -->
            <div class="modal fade" id="modalBoloDestaque<?php echo get_the_ID(); ?>" tabindex="-1" role="dialog" aria-labelledby="modalBoloDestaqueLabel<?php echo get_the_ID(); ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalBoloDestaqueLabel<?php echo get_the_ID(); ?>"><?php the_title(); ?></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <?php if ($thumbnail_url) : ?>
                                <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>" class="img-fluid rounded mb-3" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                            
                            <div class="bolo-descricao">
                                <?php the_content(); ?>
                            </div>
                            
                            <?php if ($preco) : ?>
                                <div class="preco-destaque text-center my-3">
                                    <span class="h4 text-success font-weight-bold">R$ <?php echo esc_html($preco); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                            <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank" class="btn btn-success">
                                <i class="fab fa-whatsapp"></i> Fazer pedido via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php endwhile;
        
        echo '</div>';
        echo '</div>';
        
        wp_reset_postdata();
    else :
        echo '<div class="container mt-4"><div class="alert alert-info">Nenhum bolo em destaque no momento.</div></div>';
    endif;
    
    // Incluir footer
    if (file_exists(CATALOGO_PLUGIN_PATH . 'templates/footer-catalogo.php')) {
        include CATALOGO_PLUGIN_PATH . 'templates/footer-catalogo.php';
    }
    
    return ob_get_clean();
}
add_shortcode('catalogo_destaques', 'catalogo_destaques_shortcode');

// Shortcode para exibir bolos por categoria
function catalogo_categoria_shortcode($atts) {
    $atts = shortcode_atts(array(
        'categoria' => '',
        'limite' => -1,
    ), $atts, 'catalogo_categoria');
    
    if (empty($atts['categoria'])) {
        return '<div class="alert alert-warning">Por favor, especifique uma categoria usando o parâmetro categoria="nome-da-categoria".</div>';
    }
    
    ob_start();
    
    // Incluir header
    if (file_exists(CATALOGO_PLUGIN_PATH . 'templates/header-catalogo.php')) {
        include CATALOGO_PLUGIN_PATH . 'templates/header-catalogo.php';
    }
    
    // Query para buscar os bolos por categoria
    $args = array(
        'post_type' => 'bolo',
        'posts_per_page' => intval($atts['limite']),
        'order' => 'ASC',
        'orderby' => 'title',
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'categoria_bolo',
                'field' => 'slug',
                'terms' => $atts['categoria'],
            )
        )
    );
    
    $bolos = new WP_Query($args);
    
    // Obter o nome da categoria para exibir
    $categoria = get_term_by('slug', $atts['categoria'], 'categoria_bolo');
    $categoria_nome = $categoria ? $categoria->name : $atts['categoria'];
    
    if ($bolos->have_posts()) :
        echo '<div class="container catalogo-container mt-4">';
        echo '<h2 class="text-center mb-4">' . esc_html($categoria_nome) . '</h2>';
        echo '<div class="row">';
        
        while ($bolos->have_posts()) : $bolos->the_post();
            $preco = get_post_meta(get_the_ID(), '_catalogo_preco', true);
            $destaque = get_post_meta(get_the_ID(), '_catalogo_destaque', true);
            $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $whatsapp_link = catalogo_gerar_link_whatsapp(get_the_ID());
            ?>
            
            <div class="col-md-4 mb-4">
                <div class="card bolo-card h-100 <?php echo ($destaque == 'on') ? 'destaque' : ''; ?>" data-post-id="<?php echo get_the_ID(); ?>">
                    <?php if ($thumbnail_url) : ?>
                        <img src="<?php echo esc_url($thumbnail_url); ?>" class="card-img-top" alt="<?php the_title_attribute(); ?>">
                    <?php else : ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-muted">Sem imagem</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo get_the_excerpt(); ?></p>
                        
                        <?php if ($preco) : ?>
                            <p class="preco text-success font-weight-bold">R$ <?php echo esc_html($preco); ?></p>
                        <?php endif; ?>
                        
                        <div class="btn-group mt-auto" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modalBoloCategoria<?php echo get_the_ID(); ?>">
                                <i class="fas fa-info-circle"></i> Detalhes
                            </button>
                            <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank" class="btn btn-success btn-sm">
                                <i class="fab fa-whatsapp"></i> Peça Agora
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Modal -->
            <div class="modal fade" id="modalBoloCategoria<?php echo get_the_ID(); ?>" tabindex="-1" role="dialog" aria-labelledby="modalBoloCategoriaLabel<?php echo get_the_ID(); ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalBoloCategoriaLabel<?php echo get_the_ID(); ?>"><?php the_title(); ?></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <?php if ($thumbnail_url) : ?>
                                <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>" class="img-fluid rounded mb-3" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                            
                            <div class="bolo-descricao">
                                <?php the_content(); ?>
                            </div>
                            
                            <?php if ($preco) : ?>
                                <div class="preco-destaque text-center my-3">
                                    <span class="h4 text-success font-weight-bold">R$ <?php echo esc_html($preco); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                            <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank" class="btn btn-success">
                                <i class="fab fa-whatsapp"></i> Fazer pedido via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php endwhile;
        
        echo '</div>';
        echo '</div>';
        
        wp_reset_postdata();
    else :
        echo '<div class="container mt-4"><div class="alert alert-info">Nenhum bolo encontrado na categoria "' . esc_html($categoria_nome) . '".</div></div>';
    endif;
    
    // Incluir footer
    if (file_exists(CATALOGO_PLUGIN_PATH . 'templates/footer-catalogo.php')) {
        include CATALOGO_PLUGIN_PATH . 'templates/footer-catalogo.php';
    }
    
    return ob_get_clean();
}
add_shortcode('catalogo_categoria', 'catalogo_categoria_shortcode');

// Função para gerar link do WhatsApp
function catalogo_gerar_link_whatsapp($post_id) {
    $numero_whatsapp = get_option('catalogo_numero_whatsapp', '5511999999999');
    $titulo = get_the_title($post_id);
    $url = get_permalink($post_id);
    
    $mensagem = rawurlencode("Olá! Gostaria de encomendar o bolo: *$titulo*\n\nMais informações: $url");
    
    return "https://wa.me/$numero_whatsapp?text=$mensagem";
}

// Função para obter link geral do WhatsApp (para o rodapé)
function catalogo_obter_link_whatsapp_geral() {
    $whatsapp_url = get_option('catalogo_whatsapp_url', '');
    $numero_whatsapp = get_option('catalogo_numero_whatsapp', '5511999999999');
    
    // Se não tiver URL específica, usa o número padrão
    if (empty($whatsapp_url) || $whatsapp_url == '#') {
        return "https://wa.me/$numero_whatsapp";
    }
    
    return $whatsapp_url;
}

// Shortcodes adicionais para compatibilidade
add_shortcode('catalogo_bolos', 'catalogo_completo_shortcode'); // Redireciona para o completo
add_shortcode('catalogo_destaques', 'catalogo_destaques_shortcode');
add_shortcode('catalogo_categoria', 'catalogo_categoria_shortcode');

// Adicionar JavaScript e CSS necessários para o formulário
function catalogo_enqueue_form_scripts() {
    global $post;
    
    if (is_object($post) && (
        has_shortcode($post->post_content, 'catalogo_completo') || 
        has_shortcode($post->post_content, 'catalogo_bolos'))) {
        
        // JavaScript para formulário e WhatsApp
        wp_add_inline_script('catalogo-script', '
            // Função para pedidos via WhatsApp
            function pedirViaWhatsApp(produto, preco) {
                const numero = "' . get_option('catalogo_numero_whatsapp', '5511999999999') . '";
                const mensagem = `Olá! Tenho interesse no produto: *${produto}* - ${preco}`;
                const url = `https://wa.me/${numero}?text=${encodeURIComponent(mensagem)}`;
                window.open(url, "_blank");
            }
            
            // Máscara de telefone
            document.addEventListener("DOMContentLoaded", function() {
                const telefoneInput = document.getElementById("telefone");
                if (telefoneInput) {
                    telefoneInput.addEventListener("input", function(e) {
                        let valor = e.target.value.replace(/\\D/g, "");
                        if (valor.length <= 10) {
                            valor = valor.replace(/(\\d{2})(\\d{4})(\\d{4})/, "($1) $2-$3");
                        } else {
                            valor = valor.replace(/(\\d{2})(\\d{5})(\\d{4})/, "($1) $2-$3");
                        }
                        e.target.value = valor;
                    });
                }
                
                // Formulário de contato
                const form = document.getElementById("contatoForm");
                if (form) {
                    form.addEventListener("submit", async function(e) {
                        e.preventDefault();
                        
                        const nome = document.getElementById("nome").value.trim();
                        const telefone = document.getElementById("telefone").value.trim();
                        const mensagem = document.getElementById("mensagem").value.trim();
                        
                        if (!nome || !telefone || !mensagem) {
                            alert("Por favor, preencha todos os campos obrigatórios.");
                            return;
                        }
                        
                        // Mostrar loading
                        const btn = form.querySelector(".contact-submit-btn");
                        const spinner = btn.querySelector(".spinner-border");
                        btn.disabled = true;
                        spinner.classList.remove("d-none");
                        
                        try {
                            // Enviar dados via AJAX
                            const formData = new FormData();
                            formData.append("action", "catalogo_salvar_cliente");
                            formData.append("nome", nome);
                            formData.append("telefone", telefone);
                            formData.append("mensagem", mensagem);
                            formData.append("nonce", "' . wp_create_nonce('catalogo_contact_nonce') . '");
                            
                            const response = await fetch("' . admin_url('admin-ajax.php') . '", {
                                method: "POST",
                                body: formData
                            });
                            
                            const result = await response.json();
                            
                            if (result.success) {
                                // Mostrar mensagem de sucesso
                                document.getElementById("successMessage").classList.remove("d-none");
                                
                                // Abrir WhatsApp
                                const numero = "' . get_option('catalogo_numero_whatsapp', '5511999999999') . '";
                                const whatsappMsg = `Olá! Meu nome é ${nome}.

${mensagem}

Meu telefone: ${telefone}`;
                                const whatsappUrl = `https://wa.me/${numero}?text=${encodeURIComponent(whatsappMsg)}`;
                                
                                setTimeout(() => {
                                    window.open(whatsappUrl, "_blank");
                                    form.reset();
                                    document.getElementById("successMessage").classList.add("d-none");
                                }, 2000);
                            } else {
                                alert("Erro ao enviar mensagem: " + (result.data || "Erro desconhecido"));
                            }
                        } catch (error) {
                            console.error("Erro:", error);
                            alert("Erro ao enviar mensagem. Tente novamente.");
                        } finally {
                            btn.disabled = false;
                            spinner.classList.add("d-none");
                        }
                    });
                }
                
                // Botão voltar ao topo
                const btnTopo = document.getElementById("backToTop");
                if (btnTopo) {
                    window.addEventListener("scroll", function() {
                        if (window.pageYOffset > 300) {
                            btnTopo.classList.add("show");
                        } else {
                            btnTopo.classList.remove("show");
                        }
                    });
                    
                    btnTopo.addEventListener("click", function() {
                        window.scrollTo({
                            top: 0,
                            behavior: "smooth"
                        });
                    });
                }
            });
        ');
    }
}
add_action('wp_enqueue_scripts', 'catalogo_enqueue_form_scripts');