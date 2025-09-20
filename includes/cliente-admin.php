<?php
/**
 * Interface administrativa para gerenciar clientes
 */

// Evitar acesso direto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Nota: O menu de clientes é adicionado pelo arquivo admin-menu.php
 * Esta função foi removida para evitar duplicação
 */

/**
 * Página de gerenciamento de clientes
 */
function catalogo_clientes_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('Você não tem permissão para acessar esta página.'));
    }
    
    // Processar ações
    if (isset($_POST['action'])) {
        catalogo_processar_acao_cliente();
    }
    
    // Obter filtros
    $status_filter = $_GET['status'] ?? '';
    $busca = $_GET['busca'] ?? '';
    $page = max(1, intval($_GET['paged'] ?? 1));
    $per_page = 20;
    
    $filtros = array(
        'status' => $status_filter,
        'busca' => $busca,
        'limit' => $per_page,
        'offset' => ($page - 1) * $per_page
    );
    
    $clientes = catalogo_obter_clientes($filtros);
    $stats = catalogo_obter_stats_clientes();
    
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <!-- Estatísticas -->
        <div class="clientes-stats" style="margin: 20px 0;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0; color: #0073aa;">Total de Clientes</h3>
                    <p style="font-size: 2em; margin: 10px 0; font-weight: bold; color: #333;"><?php echo number_format($stats['total']); ?></p>
                </div>
                <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0; color: #00a32a;">Novos (7 dias)</h3>
                    <p style="font-size: 2em; margin: 10px 0; font-weight: bold; color: #333;"><?php echo number_format($stats['novos_semana']); ?></p>
                </div>
                <div class="stat-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0; color: #d63638;">Pendentes</h3>
                    <p style="font-size: 2em; margin: 10px 0; font-weight: bold; color: #333;"><?php echo number_format($stats['por_status']['novo'] ?? 0); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Filtros -->
        <div class="clientes-filters" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin: 20px 0;">
            <form method="get" action="">
                <input type="hidden" name="post_type" value="bolo">
                <input type="hidden" name="page" value="catalogo-clientes">
                
                <div style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                    <div>
                        <label for="status">Status:</label>
                        <select name="status" id="status">
                            <option value="">Todos</option>
                            <option value="novo" <?php selected($status_filter, 'novo'); ?>>Novo</option>
                            <option value="contatado" <?php selected($status_filter, 'contatado'); ?>>Contatado</option>
                            <option value="concluido" <?php selected($status_filter, 'concluido'); ?>>Concluído</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="busca">Buscar:</label>
                        <input type="text" name="busca" id="busca" value="<?php echo esc_attr($busca); ?>" placeholder="Nome, telefone ou mensagem">
                    </div>
                    
                    <div>
                        <input type="submit" class="button" value="Filtrar">
                        <a href="?post_type=bolo&page=catalogo-clientes" class="button">Limpar</a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Lista de Clientes -->
        <div class="clientes-lista" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <?php if ($clientes) : ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Telefone</th>
                            <th>Mensagem</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente) : ?>
                            <tr>
                                <td><strong><?php echo esc_html($cliente->nome); ?></strong></td>
                                <td>
                                    <a href="https://wa.me/<?php echo preg_replace('/\D/', '', $cliente->telefone); ?>" target="_blank" style="color: #25d366;">
                                        <?php echo esc_html($cliente->telefone); ?>
                                        <span class="dashicons dashicons-external" style="font-size: 12px;"></span>
                                    </a>
                                </td>
                                <td>
                                    <div style="max-width: 300px; max-height: 60px; overflow: hidden; text-overflow: ellipsis;">
                                        <?php echo esc_html(wp_trim_words($cliente->mensagem, 15)); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y H:i', strtotime($cliente->data_contato)); ?>
                                    <br><small><?php echo human_time_diff(strtotime($cliente->data_contato)); ?> atrás</small>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo esc_attr($cliente->status); ?>" style="
                                        padding: 4px 8px; 
                                        border-radius: 12px; 
                                        font-size: 11px; 
                                        font-weight: bold;
                                        <?php echo catalogo_get_status_style($cliente->status); ?>
                                    ">
                                        <?php echo catalogo_get_status_label($cliente->status); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="#" onclick="verDetalhesCliente(<?php echo $cliente->id; ?>)" class="button button-small">
                                            Ver Detalhes
                                        </a>
                                        
                                        <form method="post" style="display: inline; margin-left: 5px;">
                                            <input type="hidden" name="action" value="atualizar_status">
                                            <input type="hidden" name="cliente_id" value="<?php echo $cliente->id; ?>">
                                            
                                            <?php if ($cliente->status === 'novo') : ?>
                                                <input type="hidden" name="novo_status" value="contatado">
                                                <input type="submit" class="button button-primary button-small" value="Marcar Contatado">
                                            <?php elseif ($cliente->status === 'contatado') : ?>
                                                <input type="hidden" name="novo_status" value="concluido">
                                                <input type="submit" class="button button-secondary button-small" value="Marcar Concluído">
                                            <?php endif; ?>
                                            
                                            <?php wp_nonce_field('catalogo_cliente_action'); ?>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <!-- Paginação -->
                <?php
                $total_items = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}catalogo_clientes");
                $total_pages = ceil($total_items / $per_page);
                
                if ($total_pages > 1) :
                ?>
                    <div class="pagination" style="padding: 20px; text-align: center;">
                        <?php
                        $pagination_args = array(
                            'base' => add_query_arg('paged', '%#%'),
                            'format' => '',
                            'prev_text' => '&laquo; Anterior',
                            'next_text' => 'Próximo &raquo;',
                            'total' => $total_pages,
                            'current' => $page
                        );
                        echo paginate_links($pagination_args);
                        ?>
                    </div>
                <?php endif; ?>
                
            <?php else : ?>
                <div style="padding: 40px; text-align: center;">
                    <p>Nenhum cliente encontrado.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Modal para detalhes -->
    <div id="clienteModal" style="display: none;">
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 100000;">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 8px; max-width: 600px; width: 90%;">
                <h2>Detalhes do Cliente</h2>
                <div id="clienteDetalhes"></div>
                <button onclick="fecharModal()" class="button">Fechar</button>
            </div>
        </div>
    </div>
    
    <script>
    function verDetalhesCliente(clienteId) {
        // Implementar AJAX para buscar detalhes
        document.getElementById('clienteModal').style.display = 'block';
    }
    
    function fecharModal() {
        document.getElementById('clienteModal').style.display = 'none';
    }
    </script>
    
    <?php
}

/**
 * Processar ações dos clientes
 */
function catalogo_processar_acao_cliente() {
    if (!wp_verify_nonce($_POST['_wpnonce'], 'catalogo_cliente_action')) {
        wp_die('Nonce inválido');
    }
    
    $action = $_POST['action'];
    $cliente_id = intval($_POST['cliente_id']);
    
    if ($action === 'atualizar_status') {
        $novo_status = sanitize_text_field($_POST['novo_status']);
        $observacoes = sanitize_textarea_field($_POST['observacoes'] ?? '');
        
        if (catalogo_atualizar_status_cliente($cliente_id, $novo_status, $observacoes)) {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success"><p>Status atualizado com sucesso!</p></div>';
            });
        }
    }
}

/**
 * Obter estilo do status
 */
function catalogo_get_status_style($status) {
    switch ($status) {
        case 'novo':
            return 'background: #d63638; color: white;';
        case 'contatado':
            return 'background: #f0b849; color: white;';
        case 'concluido':
            return 'background: #00a32a; color: white;';
        default:
            return 'background: #8c8f94; color: white;';
    }
}

/**
 * Obter label do status
 */
function catalogo_get_status_label($status) {
    switch ($status) {
        case 'novo':
            return 'Novo';
        case 'contatado':
            return 'Contatado';
        case 'concluido':
            return 'Concluído';
        default:
            return 'Desconhecido';
    }
}