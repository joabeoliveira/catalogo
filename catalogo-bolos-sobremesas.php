<?php
/**
 * Plugin Name: Catálogo de Bolos e Sobremesas
 * Plugin URI: https://midiapro.com.br
 * Description: Um catálogo digital para exibir bolos e sobremesas com integração ao WhatsApp
 * Version: 1.0.15
 * Author: Joabe Antonio de Oliveira
 * License: GPL v2 or later
 * Text Domain: catalogo-bolos
 */

// Evitar acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes
define('CATALOGO_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('CATALOGO_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CATALOGO_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CATALOGO_PLUGIN_VERSION', '1.0.0');

// Incluir arquivos necessários
require_once CATALOGO_PLUGIN_PATH . 'includes/post-types.php';
require_once CATALOGO_PLUGIN_PATH . 'includes/shortcodes.php';
require_once CATALOGO_PLUGIN_PATH . 'includes/enqueue-scripts.php';
require_once CATALOGO_PLUGIN_PATH . 'includes/admin-menu.php';
require_once CATALOGO_PLUGIN_PATH . 'includes/stats-database.php';
require_once CATALOGO_PLUGIN_PATH . 'includes/stats-admin.php';
require_once CATALOGO_PLUGIN_PATH . 'includes/cliente-database.php';
require_once CATALOGO_PLUGIN_PATH . 'includes/cliente-admin.php';

// Incluir debug (temporário)
if (defined('WP_DEBUG') && WP_DEBUG) {
    require_once CATALOGO_PLUGIN_PATH . 'debug-stats.php';
}

// Registrar activation hook - CORRIGIDO para criar páginas necessárias
register_activation_hook(__FILE__, 'catalogo_activate');
function catalogo_activate() {
    // Registrar post types e taxonomias primeiro
    catalogo_registrar_post_types();
    catalogo_registrar_taxonomia();
    
    // Criar tabelas de estatísticas
    catalogo_criar_tabelas_stats();
    
    // Criar tabela de clientes
    catalogo_criar_tabela_clientes();
    
    // Limpar permalinks para evitar erro 404
    flush_rewrite_rules();
    
    // Criar página do catálogo se não existir
    if (!get_page_by_title('Catálogo de Bolos')) {
        $catalogo_page = array(
            'post_title'    => 'Catálogo de Bolos',
            'post_content'  => '[catalogo_bolos]',
            'post_status'   => 'publish',
            'post_type'     => 'page',
        );
        wp_insert_post($catalogo_page);
    }
}

// Registrar deactivation hook
register_deactivation_hook(__FILE__, 'catalogo_deactivate');
function catalogo_deactivate() {
    // Limpar permalinks
    flush_rewrite_rules();
}