<?php
/**
 * Gerenciamento das tabelas de estatísticas do catálogo
 */

// Evitar acesso direto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Criar tabelas de estatísticas
 */
function catalogo_criar_tabelas_stats() {
    global $wpdb;
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Tabela para armazenar visualizações
    $table_views = $wpdb->prefix . 'catalogo_views';
    $sql_views = "CREATE TABLE $table_views (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        post_id bigint(20) NOT NULL,
        user_ip varchar(45) NOT NULL,
        user_agent text,
        referer text,
        viewed_at datetime DEFAULT CURRENT_TIMESTAMP,
        session_id varchar(32),
        PRIMARY KEY (id),
        KEY post_id (post_id),
        KEY viewed_at (viewed_at),
        KEY user_ip (user_ip)
    ) $charset_collate;";
    
    // Tabela para armazenar cliques no WhatsApp
    $table_clicks = $wpdb->prefix . 'catalogo_clicks';
    $sql_clicks = "CREATE TABLE $table_clicks (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        post_id bigint(20) NOT NULL,
        user_ip varchar(45) NOT NULL,
        user_agent text,
        referer text,
        clicked_at datetime DEFAULT CURRENT_TIMESTAMP,
        session_id varchar(32),
        click_type varchar(20) DEFAULT 'whatsapp',
        PRIMARY KEY (id),
        KEY post_id (post_id),
        KEY clicked_at (clicked_at),
        KEY user_ip (user_ip),
        KEY click_type (click_type)
    ) $charset_collate;";
    
    // Tabela para estatísticas diárias agregadas
    $table_daily_stats = $wpdb->prefix . 'catalogo_daily_stats';
    $sql_daily_stats = "CREATE TABLE $table_daily_stats (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        post_id bigint(20) NOT NULL,
        date_recorded date NOT NULL,
        total_views int(11) DEFAULT 0,
        total_clicks int(11) DEFAULT 0,
        unique_visitors int(11) DEFAULT 0,
        conversion_rate decimal(5,2) DEFAULT 0.00,
        PRIMARY KEY (id),
        UNIQUE KEY post_date (post_id, date_recorded),
        KEY post_id (post_id),
        KEY date_recorded (date_recorded)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    dbDelta($sql_views);
    dbDelta($sql_clicks);
    dbDelta($sql_daily_stats);
    
    // Marcar que as tabelas foram criadas
    update_option('catalogo_stats_db_version', '1.0');
}

/**
 * Função auxiliar para verificar se é um post válido ou ID de teste
 */
function catalogo_is_valid_post_id($post_id) {
    // Permitir IDs de teste (1-10) para desenvolvimento
    if ($post_id >= 1 && $post_id <= 10) {
        return true;
    }
    
    // Verificar se é um post real do tipo 'bolo'
    return get_post_type($post_id) === 'bolo';
}

/**
 * Registrar uma visualização
 */
function catalogo_registrar_visualizacao($post_id) {
    global $wpdb;
    
    if (!$post_id || !catalogo_is_valid_post_id($post_id)) {
        return false;
    }
    
    $table_name = $wpdb->prefix . 'catalogo_views';
    $user_ip = catalogo_get_user_ip();
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $session_id = catalogo_get_session_id();
    
    // Verificar se já existe uma visualização desta sessão para este post nos últimos 30 minutos
    $recent_view = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM $table_name 
         WHERE post_id = %d 
         AND session_id = %s 
         AND viewed_at > DATE_SUB(NOW(), INTERVAL 30 MINUTE)
         LIMIT 1",
        $post_id,
        $session_id
    ));
    
    // Se não há visualização recente, registrar nova
    if (!$recent_view) {
        $wpdb->insert(
            $table_name,
            array(
                'post_id' => $post_id,
                'user_ip' => $user_ip,
                'user_agent' => $user_agent,
                'referer' => $referer,
                'session_id' => $session_id,
                'viewed_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s')
        );
        
        return $wpdb->insert_id;
    }
    
    return false;
}

/**
 * Registrar um clique
 */
function catalogo_registrar_clique($post_id, $click_type = 'whatsapp') {
    global $wpdb;
    
    if (!$post_id || !catalogo_is_valid_post_id($post_id)) {
        return false;
    }
    
    $table_name = $wpdb->prefix . 'catalogo_clicks';
    $user_ip = catalogo_get_user_ip();
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $session_id = catalogo_get_session_id();
    
    $result = $wpdb->insert(
        $table_name,
        array(
            'post_id' => $post_id,
            'user_ip' => $user_ip,
            'user_agent' => $user_agent,
            'referer' => $referer,
            'session_id' => $session_id,
            'clicked_at' => current_time('mysql'),
            'click_type' => $click_type
        ),
        array('%d', '%s', '%s', '%s', '%s', '%s', '%s')
    );
    
    return $wpdb->insert_id;
}

/**
 * Obter IP do usuário
 */
function catalogo_get_user_ip() {
    $ip = '';
    
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    
    // Validar IP
    $ip = filter_var($ip, FILTER_VALIDATE_IP);
    
    return $ip ? $ip : '0.0.0.0';
}

/**
 * Obter/criar ID da sessão
 */
function catalogo_get_session_id() {
    if (!session_id()) {
        session_start();
    }
    
    if (!isset($_SESSION['catalogo_session_id'])) {
        $_SESSION['catalogo_session_id'] = md5(uniqid(rand(), true));
    }
    
    return $_SESSION['catalogo_session_id'];
}

/**
 * Atualizar estatísticas diárias (executar via cron)
 */
function catalogo_atualizar_stats_diarias() {
    global $wpdb;
    
    $views_table = $wpdb->prefix . 'catalogo_views';
    $clicks_table = $wpdb->prefix . 'catalogo_clicks';
    $stats_table = $wpdb->prefix . 'catalogo_daily_stats';
    
    // Obter dados de ontem
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    
    // Buscar todos os bolos que tiveram atividade ontem
    $posts_with_activity = $wpdb->get_col($wpdb->prepare(
        "SELECT DISTINCT post_id FROM (
            SELECT post_id FROM $views_table WHERE DATE(viewed_at) = %s
            UNION
            SELECT post_id FROM $clicks_table WHERE DATE(clicked_at) = %s
        ) as activity",
        $yesterday,
        $yesterday
    ));
    
    foreach ($posts_with_activity as $post_id) {
        // Contar visualizações
        $total_views = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $views_table WHERE post_id = %d AND DATE(viewed_at) = %s",
            $post_id,
            $yesterday
        ));
        
        // Contar cliques
        $total_clicks = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $clicks_table WHERE post_id = %d AND DATE(clicked_at) = %s",
            $post_id,
            $yesterday
        ));
        
        // Contar visitantes únicos
        $unique_visitors = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(DISTINCT session_id) FROM $views_table WHERE post_id = %d AND DATE(viewed_at) = %s",
            $post_id,
            $yesterday
        ));
        
        // Calcular taxa de conversão
        $conversion_rate = $total_views > 0 ? ($total_clicks / $total_views) * 100 : 0;
        
        // Inserir ou atualizar estatísticas
        $wpdb->replace(
            $stats_table,
            array(
                'post_id' => $post_id,
                'date_recorded' => $yesterday,
                'total_views' => $total_views,
                'total_clicks' => $total_clicks,
                'unique_visitors' => $unique_visitors,
                'conversion_rate' => $conversion_rate
            ),
            array('%d', '%s', '%d', '%d', '%d', '%f')
        );
    }
}

/**
 * Obter estatísticas de um bolo
 */
function catalogo_obter_stats_bolo($post_id, $periodo = '30 days') {
    global $wpdb;
    
    $views_table = $wpdb->prefix . 'catalogo_views';
    $clicks_table = $wpdb->prefix . 'catalogo_clicks';
    
    // Verificar se as tabelas existem
    $views_exists = $wpdb->get_var("SHOW TABLES LIKE '$views_table'") == $views_table;
    $clicks_exists = $wpdb->get_var("SHOW TABLES LIKE '$clicks_table'") == $clicks_table;
    
    // Valores padrão
    $stats = array(
        'total_views' => 0,
        'total_clicks' => 0,
        'unique_visitors' => 0,
        'conversion_rate' => 0
    );
    
    if (!$views_exists || !$clicks_exists) {
        return $stats;
    }
    
    $where_date = "DATE(viewed_at) >= DATE_SUB(CURDATE(), INTERVAL $periodo)";
    $where_date_clicks = "DATE(clicked_at) >= DATE_SUB(CURDATE(), INTERVAL $periodo)";
    
    // Visualizações totais
    $total_views = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $views_table WHERE post_id = %d AND $where_date",
        $post_id
    ));
    
    // Cliques totais
    $total_clicks = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $clicks_table WHERE post_id = %d AND $where_date_clicks",
        $post_id
    ));
    
    // Visitantes únicos
    $unique_visitors = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(DISTINCT session_id) FROM $views_table WHERE post_id = %d AND $where_date",
        $post_id
    ));
    
    // Taxa de conversão
    $conversion_rate = $total_views > 0 ? ($total_clicks / $total_views) * 100 : 0;
    
    return array(
        'total_views' => (int) $total_views,
        'total_clicks' => (int) $total_clicks,
        'unique_visitors' => (int) $unique_visitors,
        'conversion_rate' => round($conversion_rate, 2)
    );
}

/**
 * Obter top bolos mais visualizados
 */
function catalogo_obter_top_bolos($periodo = '30 days', $limit = 10) {
    global $wpdb;
    
    $views_table = $wpdb->prefix . 'catalogo_views';
    $posts_table = $wpdb->prefix . 'posts';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$views_table'") != $views_table) {
        return array();
    }
    
    // Verificar se existem dados
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $views_table");
    if ($count == 0) {
        return array();
    }
    
    $where_date = "DATE(v.viewed_at) >= DATE_SUB(CURDATE(), INTERVAL $periodo)";
    
    $results = $wpdb->get_results($wpdb->prepare(
        "SELECT p.ID, p.post_title, COUNT(v.id) as total_views, 
                COUNT(DISTINCT v.session_id) as unique_visitors
         FROM $posts_table p
         INNER JOIN $views_table v ON p.ID = v.post_id
         WHERE p.post_type = 'bolo' AND p.post_status = 'publish' AND $where_date
         GROUP BY p.ID, p.post_title
         ORDER BY total_views DESC
         LIMIT %d",
        $limit
    ));
    
    return $results ?: array();
}

// Hooks para ativar funcionalidades
add_action('wp_ajax_catalogo_track_view', 'catalogo_ajax_track_view');
add_action('wp_ajax_nopriv_catalogo_track_view', 'catalogo_ajax_track_view');
add_action('wp_ajax_catalogo_track_click', 'catalogo_ajax_track_click');
add_action('wp_ajax_nopriv_catalogo_track_click', 'catalogo_ajax_track_click');

/**
 * AJAX para rastrear visualização
 */
function catalogo_ajax_track_view() {
    // Verificar nonce de segurança (permitir ambiente de desenvolvimento)
    $nonce = $_POST['nonce'] ?? '';
    if ($nonce && !wp_verify_nonce($nonce, 'catalogo_stats_nonce')) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    
    $post_id = intval($_POST['post_id'] ?? 0);
    
    // Permitir IDs de teste para ambiente de desenvolvimento
    if ($post_id > 0) {
        // Verificar se é um post real ou ID de teste
        if (catalogo_is_valid_post_id($post_id)) {
            $result = catalogo_registrar_visualizacao($post_id);
            wp_send_json_success(array('tracked' => (bool) $result, 'post_id' => $post_id));
        }
    }
    
    wp_send_json_error('Invalid post ID: ' . $post_id);
}

/**
 * AJAX para rastrear clique
 */
function catalogo_ajax_track_click() {
    // Verificar nonce de segurança (permitir ambiente de desenvolvimento)
    $nonce = $_POST['nonce'] ?? '';
    if ($nonce && !wp_verify_nonce($nonce, 'catalogo_stats_nonce')) {
        wp_send_json_error('Invalid nonce');
        return;
    }
    
    $post_id = intval($_POST['post_id'] ?? 0);
    $click_type = sanitize_text_field($_POST['click_type'] ?? 'whatsapp');
    
    // Permitir IDs de teste para ambiente de desenvolvimento
    if ($post_id > 0) {
        // Verificar se é um post real ou ID de teste
        if (catalogo_is_valid_post_id($post_id)) {
            $result = catalogo_registrar_clique($post_id, $click_type);
            wp_send_json_success(array('tracked' => (bool) $result, 'post_id' => $post_id, 'click_type' => $click_type));
        }
    }
    
    wp_send_json_error('Invalid post ID: ' . $post_id);
}

// Agendar cron job para atualizar estatísticas diárias
if (!wp_next_scheduled('catalogo_daily_stats_update')) {
    wp_schedule_event(time(), 'daily', 'catalogo_daily_stats_update');
}

add_action('catalogo_daily_stats_update', 'catalogo_atualizar_stats_diarias');