<?php
function catalogo_enqueue_scripts() {
    // jQuery do WordPress
    wp_enqueue_script('jquery');
    
    // Bootstrap CSS com fallback
    $bs_css_version = '4.5.3';
    $bs_css_cdn = 'https://cdn.jsdelivr.net/npm/bootstrap@' . $bs_css_version . '/dist/css/bootstrap.min.css';
    wp_enqueue_style('catalogo-bootstrap', $bs_css_cdn, array(), $bs_css_version);
    add_filter('style_loader_tag', 'catalogo_add_bootstrap_fallback', 10, 2);
    
    // Bootstrap JS com fallback
    $bs_js_version = '4.5.3';
    $bs_js_cdn = 'https://cdn.jsdelivr.net/npm/bootstrap@' . $bs_js_version . '/dist/js/bootstrap.bundle.min.js';
    wp_enqueue_script('catalogo-bootstrap', $bs_js_cdn, array('jquery'), $bs_js_version, true);
    add_filter('script_loader_tag', 'catalogo_add_bootstrap_js_fallback', 10, 2);
    
    // Seu CSS personalizado
    wp_enqueue_style('catalogo-style', CATALOGO_PLUGIN_URL . 'assets/css/style.css');
    
    // Seu JS personalizado
    wp_enqueue_script('catalogo-script', CATALOGO_PLUGIN_URL . 'assets/js/script.js', array('jquery', 'catalogo-bootstrap'), '1.0.0', true);
    
    // Script de tracking de estatísticas
    wp_enqueue_script('catalogo-stats-tracking', CATALOGO_PLUGIN_URL . 'assets/js/stats-tracking.js', array('jquery'), '1.0.0', true);
    
    // Localizar script para AJAX
    wp_localize_script('catalogo-stats-tracking', 'catalogoStats', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('catalogo_stats_nonce')
    ));
    
    // Localizar configurações do catálogo para JavaScript
    wp_localize_script('catalogo-script', 'catalogoConfig', array(
        'whatsapp' => get_option('catalogo_numero_whatsapp', '5521967665167'),
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('catalogo_nonce')
    ));
    
    // Localizar script para formulário de contato
    wp_localize_script('catalogo-script', 'catalogoContact', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('catalogo_contact_nonce')
    ));
    
    // Font Awesome via CDN
    wp_enqueue_style('catalogo-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css');
}

// Função para adicionar fallback ao CSS do Bootstrap
function catalogo_add_bootstrap_fallback($html, $handle) {
    if ($handle === 'catalogo-bootstrap') {
        return str_replace(
            "href='https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css'", 
            "href='https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css' onerror=\"this.onerror=null;this.href='" . CATALOGO_PLUGIN_URL . "assets/css/bootstrap.min.css'\"", 
            $html
        );
    }
    return $html;
}

// Função para adicionar fallback ao JS do Bootstrap
function catalogo_add_bootstrap_js_fallback($tag, $handle) {
    if ($handle === 'catalogo-bootstrap') {
        return str_replace(
            "src='https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js'", 
            "src='https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js' onerror=\"this.onerror=null;this.src='" . CATALOGO_PLUGIN_URL . "assets/js/bootstrap.bundle.min.js'\"", 
            $tag
        );
    }
    return $tag;
}

add_action('wp_enqueue_scripts', 'catalogo_enqueue_scripts');