<?php
/**
 * Sistema de gerenciamento de clientes do catálogo
 */

// Evitar acesso direto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Criar tabela de clientes
 */
function catalogo_criar_tabela_clientes() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'catalogo_clientes';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        nome varchar(100) NOT NULL,
        telefone varchar(20) NOT NULL,
        mensagem text NOT NULL,
        data_contato datetime DEFAULT CURRENT_TIMESTAMP,
        status varchar(20) DEFAULT 'novo',
        ip_address varchar(45),
        user_agent text,
        origem varchar(50) DEFAULT 'formulario_contato',
        observacoes text,
        PRIMARY KEY (id),
        KEY data_contato (data_contato),
        KEY status (status),
        KEY telefone (telefone)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    
    // Marcar que a tabela foi criada
    update_option('catalogo_clientes_db_version', '1.0');
}

/**
 * Salvar dados do cliente
 */
function catalogo_salvar_cliente($nome, $telefone, $mensagem) {
    global $wpdb;
    
    // Validar dados
    if (empty($nome) || empty($telefone) || empty($mensagem)) {
        return new WP_Error('campos_obrigatorios', 'Todos os campos são obrigatórios.');
    }
    
    // Sanitizar dados
    $nome = sanitize_text_field($nome);
    $telefone = sanitize_text_field($telefone);
    $mensagem = sanitize_textarea_field($mensagem);
    
    // Validar telefone
    if (!catalogo_validar_telefone($telefone)) {
        return new WP_Error('telefone_invalido', 'Formato de telefone inválido.');
    }
    
    $table_name = $wpdb->prefix . 'catalogo_clientes';
    
    $resultado = $wpdb->insert(
        $table_name,
        array(
            'nome' => $nome,
            'telefone' => $telefone,
            'mensagem' => $mensagem,
            'data_contato' => current_time('mysql'),
            'status' => 'novo',
            'ip_address' => catalogo_get_user_ip(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'origem' => 'formulario_contato'
        ),
        array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
    );
    
    if ($resultado === false) {
        return new WP_Error('erro_banco', 'Erro ao salvar os dados no banco.');
    }
    
    return $wpdb->insert_id;
}

/**
 * Validar formato do telefone
 */
function catalogo_validar_telefone($telefone) {
    // Remove caracteres não numéricos para validação
    $telefone_limpo = preg_replace('/\D/', '', $telefone);
    
    // Verifica se tem entre 10 e 11 dígitos
    if (strlen($telefone_limpo) < 10 || strlen($telefone_limpo) > 11) {
        return false;
    }
    
    // Se chegou até aqui, o telefone é válido
    return true;
}

/**
 * Obter lista de clientes
 */
function catalogo_obter_clientes($filtros = array()) {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'catalogo_clientes';
    
    $where = array('1=1');
    $valores = array();
    
    // Filtro por status
    if (!empty($filtros['status'])) {
        $where[] = 'status = %s';
        $valores[] = $filtros['status'];
    }
    
    // Filtro por data
    if (!empty($filtros['data_inicio'])) {
        $where[] = 'DATE(data_contato) >= %s';
        $valores[] = $filtros['data_inicio'];
    }
    
    if (!empty($filtros['data_fim'])) {
        $where[] = 'DATE(data_contato) <= %s';
        $valores[] = $filtros['data_fim'];
    }
    
    // Filtro por busca
    if (!empty($filtros['busca'])) {
        $where[] = '(nome LIKE %s OR telefone LIKE %s OR mensagem LIKE %s)';
        $busca = '%' . $wpdb->esc_like($filtros['busca']) . '%';
        $valores[] = $busca;
        $valores[] = $busca;
        $valores[] = $busca;
    }
    
    // Ordenação
    $orderby = !empty($filtros['orderby']) ? $filtros['orderby'] : 'data_contato';
    $order = !empty($filtros['order']) ? $filtros['order'] : 'DESC';
    
    // Limite
    $limit = !empty($filtros['limit']) ? intval($filtros['limit']) : 50;
    $offset = !empty($filtros['offset']) ? intval($filtros['offset']) : 0;
    
    $sql = "SELECT * FROM $table_name WHERE " . implode(' AND ', $where) . 
           " ORDER BY $orderby $order LIMIT $limit OFFSET $offset";
    
    if (!empty($valores)) {
        $sql = $wpdb->prepare($sql, $valores);
    }
    
    return $wpdb->get_results($sql);
}

/**
 * Atualizar status do cliente
 */
function catalogo_atualizar_status_cliente($cliente_id, $novo_status, $observacoes = '') {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'catalogo_clientes';
    
    $dados = array(
        'status' => $novo_status
    );
    
    if (!empty($observacoes)) {
        $dados['observacoes'] = sanitize_textarea_field($observacoes);
    }
    
    $resultado = $wpdb->update(
        $table_name,
        $dados,
        array('id' => $cliente_id),
        array('%s', '%s'),
        array('%d')
    );
    
    return $resultado !== false;
}

/**
 * Obter estatísticas de clientes
 */
function catalogo_obter_stats_clientes() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'catalogo_clientes';
    
    $stats = array();
    
    // Total de clientes
    $stats['total'] = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    
    // Novos (últimos 7 dias)
    $stats['novos_semana'] = $wpdb->get_var(
        "SELECT COUNT(*) FROM $table_name 
         WHERE data_contato >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
    );
    
    // Por status
    $status_results = $wpdb->get_results(
        "SELECT status, COUNT(*) as total FROM $table_name GROUP BY status"
    );
    
    foreach ($status_results as $row) {
        $stats['por_status'][$row->status] = $row->total;
    }
    
    // Por mês (últimos 12 meses)
    $monthly_results = $wpdb->get_results(
        "SELECT DATE_FORMAT(data_contato, '%Y-%m') as mes, COUNT(*) as total 
         FROM $table_name 
         WHERE data_contato >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
         GROUP BY mes ORDER BY mes DESC"
    );
    
    foreach ($monthly_results as $row) {
        $stats['por_mes'][$row->mes] = $row->total;
    }
    
    return $stats;
}

/**
 * AJAX para salvar cliente
 */
function catalogo_ajax_salvar_cliente() {
    // Log para debug
    error_log('CATALOGO DEBUG: Função catalogo_ajax_salvar_cliente chamada');
    error_log('CATALOGO DEBUG: POST data: ' . print_r($_POST, true));
    
    // Verificar nonce
    if (!wp_verify_nonce($_POST['nonce'], 'catalogo_contact_nonce')) {
        error_log('CATALOGO DEBUG: Nonce inválido');
        wp_send_json_error('Nonce inválido');
    }
    
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';
    
    error_log('CATALOGO DEBUG: Dados recebidos - Nome: ' . $nome . ', Telefone: ' . $telefone);
    
    $resultado = catalogo_salvar_cliente($nome, $telefone, $mensagem);
    
    if (is_wp_error($resultado)) {
        error_log('CATALOGO DEBUG: Erro ao salvar: ' . $resultado->get_error_message());
        wp_send_json_error($resultado->get_error_message());
    }
    
    error_log('CATALOGO DEBUG: Cliente salvo com ID: ' . $resultado);
    
    // Gerar mensagem do WhatsApp
    $whatsapp_message = catalogo_gerar_mensagem_whatsapp($nome, $telefone, $mensagem);
    
    wp_send_json_success(array(
        'cliente_id' => $resultado,
        'whatsapp_message' => $whatsapp_message,
        'message' => 'Cliente salvo com sucesso!'
    ));
}

/**
 * Gerar mensagem personalizada do WhatsApp
 */
function catalogo_gerar_mensagem_whatsapp($nome, $telefone, $mensagem) {
    $timestamp = date('d/m/Y H:i');
    
    return "Olá! Meu nome é *{$nome}* 😊

📞 *Telefone:* {$telefone}

💬 *Mensagem:*
{$mensagem}

---
🎂 Enviado através do Catálogo de Bolos NSG
🕰 {$timestamp}";
}

// Hooks AJAX
add_action('wp_ajax_catalogo_salvar_cliente', 'catalogo_ajax_salvar_cliente');
add_action('wp_ajax_nopriv_catalogo_salvar_cliente', 'catalogo_ajax_salvar_cliente');

/**
 * Inicializar sistema de clientes
 */
function catalogo_init_sistema_clientes() {
    // Verificar se a tabela existe
    global $wpdb;
    $table_name = $wpdb->prefix . 'catalogo_clientes';
    
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        catalogo_criar_tabela_clientes();
    }
}

// Hook para inicialização
add_action('init', 'catalogo_init_sistema_clientes');