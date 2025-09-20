<?php
// Registrar Custom Post Type para Bolos
function catalogo_registrar_post_types() {
    $labels = array(
        'name' => __('Bolos e Sobremesas', 'catalogo-bolos'),
        'singular_name' => __('Bolo', 'catalogo-bolos'),
        'add_new' => __('Adicionar Novo', 'catalogo-bolos'),
        'add_new_item' => __('Adicionar Novo Bolo', 'catalogo-bolos'),
        'edit_item' => __('Editar Bolo', 'catalogo-bolos'),
        'new_item' => __('Novo Bolo', 'catalogo-bolos'),
        'view_item' => __('Ver Bolo', 'catalogo-bolos'),
        'search_items' => __('Pesquisar Bolos', 'catalogo-bolos'),
        'not_found' => __('Nenhum bolo encontrado', 'catalogo-bolos'),
        'not_found_in_trash' => __('Nenhum bolo na lixeira', 'catalogo-bolos'),
        'menu_name' => __('Bolos e Sobremesas', 'catalogo-bolos') // Adicione esta linha
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-food',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'bolos'),
        'show_in_menu' => false, // Importante: não mostrar no menu padrão
        'capability_type' => 'post',
        'show_in_nav_menus' => true,
    );

    register_post_type('bolo', $args);
}
add_action('init', 'catalogo_registrar_post_types');

// Adicionar metabox para informações adicionais
function catalogo_adicionar_metabox() {
    add_meta_box(
        'catalogo_info_bolo',
        __('Informações do Bolo', 'catalogo-bolos'),
        'catalogo_metabox_callback',
        'bolo',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'catalogo_adicionar_metabox');

function catalogo_metabox_callback($post) {
    wp_nonce_field('catalogo_save_meta', 'catalogo_nonce');
    
    $preco = get_post_meta($post->ID, '_catalogo_preco', true);
    $destaque = get_post_meta($post->ID, '_catalogo_destaque', true);
    
    echo '<p><label for="catalogo_preco">' . __('Preço', 'catalogo-bolos') . ':</label>';
    echo '<input type="text" id="catalogo_preco" name="catalogo_preco" value="' . esc_attr($preco) . '" /></p>';
    
    echo '<p><label for="catalogo_destaque">' . __('Destacar este item?', 'catalogo-bolos') . ':</label>';
    echo '<input type="checkbox" id="catalogo_destaque" name="catalogo_destaque" ' . checked($destaque, 'on', false) . ' /></p>';
}

function catalogo_save_meta($post_id) {
    if (!isset($_POST['catalogo_nonce']) || !wp_verify_nonce($_POST['catalogo_nonce'], 'catalogo_save_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['catalogo_preco'])) {
        update_post_meta($post_id, '_catalogo_preco', sanitize_text_field($_POST['catalogo_preco']));
    }
    
    $destaque = isset($_POST['catalogo_destaque']) ? 'on' : 'off';
    update_post_meta($post_id, '_catalogo_destaque', $destaque);
}
add_action('save_post', 'catalogo_save_meta');

// Registrar taxonomia para categorias de bolos

function catalogo_registrar_taxonomia() {
    $labels = array(
        'name' => __('Categorias de Bolos', 'catalogo-bolos'),
        'singular_name' => __('Categoria', 'catalogo-bolos'),
        'search_items' => __('Pesquisar Categorias', 'catalogo-bolos'),
        'all_items' => __('Todas as Categorias', 'catalogo-bolos'),
        'parent_item' => __('Categoria Pai', 'catalogo-bolos'),
        'parent_item_colon' => __('Categoria Pai:', 'catalogo-bolos'),
        'edit_item' => __('Editar Categoria', 'catalogo-bolos'),
        'update_item' => __('Atualizar Categoria', 'catalogo-bolos'),
        'add_new_item' => __('Adicionar Nova Categoria', 'catalogo-bolos'),
        'new_item_name' => __('Nova Categoria', 'catalogo-bolos'),
        'menu_name' => __('Categorias', 'catalogo-bolos'),
    );

    $args = array(
        'hierarchical' => true,
        'labels' => $labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'categoria-bolo'),
    );

    register_taxonomy('categoria_bolo', array('bolo'), $args);
}
add_action('init', 'catalogo_registrar_taxonomia');

// Criar categorias padrão após registro da taxonomia
function catalogo_criar_categorias_padrao() {
    // Verificar se as categorias já existem antes de criar
    if (!term_exists('bolos', 'categoria_bolo')) {
        wp_insert_term(
            'Bolos',
            'categoria_bolo',
            array(
                'slug' => 'bolos',
                'description' => 'Categoria para todos os tipos de bolos'
            )
        );
    }
    
    if (!term_exists('sobremesas', 'categoria_bolo')) {
        wp_insert_term(
            'Sobremesas',
            'categoria_bolo',
            array(
                'slug' => 'sobremesas',
                'description' => 'Categoria para sobremesas e doces'
            )
        );
    }
    
    if (!term_exists('outros-produtos', 'categoria_bolo')) {
        wp_insert_term(
            'Outros Produtos',
            'categoria_bolo',
            array(
                'slug' => 'outros-produtos',
                'description' => 'Categoria para produtos diversos como salgados, docinhos, etc.'
            )
        );
    }
}
add_action('init', 'catalogo_criar_categorias_padrao', 20); // Prioridade 20 para executar após o registro da taxonomia