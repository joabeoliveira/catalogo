<?php
/**
 * Interface administrativa para estatísticas do catálogo
 */

// Evitar acesso direto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Nota: O menu de estatísticas é adicionado pelo arquivo admin-menu.php
 * Esta função foi removida para evitar duplicação
 */

/**
 * Página de estatísticas
 */
function catalogo_stats_page() {
    // Verificar permissões
    if (!current_user_can('manage_options')) {
        wp_die(__('Você não tem permissão para acessar esta página.'));
    }
    
    // Garantir que as funções de banco estão disponíveis
    if (!function_exists('catalogo_obter_top_bolos')) {
        require_once CATALOGO_PLUGIN_DIR . 'includes/stats-database.php';
    }
    
    // Processar filtros
    $periodo = sanitize_text_field($_GET['periodo'] ?? '30 days');
    $post_id = intval($_GET['post_id'] ?? 0);
    
    // Períodos disponíveis
    $periodos = array(
        '7 days' => 'Últimos 7 dias',
        '30 days' => 'Últimos 30 dias',
        '90 days' => 'Últimos 90 dias',
        '1 year' => 'Último ano'
    );
    
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <!-- Filtros -->
        <div class="stats-filters" style="margin: 20px 0; padding: 15px; background: #f1f1f1; border-radius: 5px;">
            <form method="get" action="">
                <input type="hidden" name="post_type" value="bolo">
                <input type="hidden" name="page" value="catalogo-stats">
                
                <label for="periodo">Período:</label>
                <select name="periodo" id="periodo">
                    <?php foreach ($periodos as $value => $label) : ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($periodo, $value); ?>>
                            <?php echo esc_html($label); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <label for="post_id" style="margin-left: 20px;">Bolo específico:</label>
                <select name="post_id" id="post_id">
                    <option value="0">Todos os bolos</option>
                    <?php 
                    $bolos = get_posts(array(
                        'post_type' => 'bolo',
                        'posts_per_page' => -1,
                        'post_status' => 'publish',
                        'orderby' => 'title',
                        'order' => 'ASC'
                    ));
                    
                    foreach ($bolos as $bolo) :
                    ?>
                        <option value="<?php echo $bolo->ID; ?>" <?php selected($post_id, $bolo->ID); ?>>
                            <?php echo esc_html($bolo->post_title); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <input type="submit" class="button" value="Filtrar">
            </form>
        </div>
        
        <?php if ($post_id > 0) : ?>
            <?php catalogo_mostrar_stats_individual($post_id, $periodo); ?>
        <?php else : ?>
            <?php catalogo_mostrar_stats_gerais($periodo); ?>
        <?php endif; ?>
    </div>
    
    <style>
        .stats-card {
            background: white;
            border: 1px solid #ccd0d4;
            border-radius: 5px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            display: block;
        }
        
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        .top-bolos-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .top-bolos-table th,
        .top-bolos-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .top-bolos-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .top-bolos-table tr:hover {
            background-color: #f5f5f5;
        }
    </style>
    <?php
}

/**
 * Mostrar estatísticas gerais
 */
function catalogo_mostrar_stats_gerais($periodo) {
    global $wpdb;
    
    $views_table = $wpdb->prefix . 'catalogo_views';
    $clicks_table = $wpdb->prefix . 'catalogo_clicks';
    
    // Verificar se as tabelas existem
    $views_exists = $wpdb->get_var("SHOW TABLES LIKE '$views_table'") == $views_table;
    $clicks_exists = $wpdb->get_var("SHOW TABLES LIKE '$clicks_table'") == $clicks_table;
    
    if (!$views_exists || !$clicks_exists) {
        echo '<div class="notice notice-warning"><p>';
        echo '<strong>⚠️ Tabelas de Estatísticas Não Encontradas!</strong><br>';
        echo 'Status das tabelas:<br>';
        echo '• Tabela de visualizações: ' . ($views_exists ? '✅ Existe' : '❌ Não existe') . '<br>';
        echo '• Tabela de cliques: ' . ($clicks_exists ? '✅ Existe' : '❌ Não existe') . '<br><br>';
        echo '<strong>Para corrigir:</strong><br>';
        echo '1. Desative o plugin "Catálogo de Bolos e Sobremesas"<br>';
        echo '2. Ative novamente o plugin<br>';
        echo '3. As tabelas serão criadas automaticamente<br>';
        echo '</p></div>';
        return;
    }
    
    $where_date = "DATE(viewed_at) >= DATE_SUB(CURDATE(), INTERVAL $periodo)";
    $where_date_clicks = "DATE(clicked_at) >= DATE_SUB(CURDATE(), INTERVAL $periodo)";
    
    // Estatísticas gerais
    $total_views = $wpdb->get_var("SELECT COUNT(*) FROM $views_table WHERE $where_date");
    $total_clicks = $wpdb->get_var("SELECT COUNT(*) FROM $clicks_table WHERE $where_date_clicks");
    $unique_visitors = $wpdb->get_var("SELECT COUNT(DISTINCT session_id) FROM $views_table WHERE $where_date");
    $conversion_rate = $total_views > 0 ? ($total_clicks / $total_views) * 100 : 0;
    
    ?>
    <div class="stats-card">
        <h2>Estatísticas Gerais</h2>
        <div class="stats-grid">
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($total_views); ?></span>
                <span class="stat-label">Total de Visualizações</span>
            </div>
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($total_clicks); ?></span>
                <span class="stat-label">Total de Cliques</span>
            </div>
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($unique_visitors); ?></span>
                <span class="stat-label">Visitantes Únicos</span>
            </div>
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($conversion_rate, 2); ?>%</span>
                <span class="stat-label">Taxa de Conversão</span>
            </div>
        </div>
    </div>
    
    <!-- Top Bolos -->
    <div class="stats-card">
        <h3>🏆 Bolos Mais Visualizados</h3>
        <?php
        // Verificar se a função existe antes de chamar
        if (function_exists('catalogo_obter_top_bolos')) {
            $top_bolos = catalogo_obter_top_bolos($periodo, 10);
        } else {
            $top_bolos = array();
        }
        
        if ($top_bolos) :
        ?>
            <table class="top-bolos-table">
                <thead>
                    <tr>
                        <th>Posição</th>
                        <th>Bolo</th>
                        <th>Visualizações</th>
                        <th>Visitors Únicos</th>
                        <th>Cliques</th>
                        <th>Taxa de Conversão</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $posicao = 1;
                    foreach ($top_bolos as $bolo) :
                        // Verificar se a função existe e executar com segurança
                        if (function_exists('catalogo_obter_stats_bolo')) {
                            $stats = catalogo_obter_stats_bolo($bolo->ID, $periodo);
                        } else {
                            $stats = array('total_clicks' => 0, 'conversion_rate' => 0);
                        }
                    ?>
                        <tr>
                            <td><?php echo $posicao++; ?>°</td>
                            <td>
                                <strong><?php echo esc_html($bolo->post_title); ?></strong>
                            </td>
                            <td><?php echo number_format($bolo->total_views); ?></td>
                            <td><?php echo number_format($bolo->unique_visitors); ?></td>
                            <td><?php echo number_format($stats['total_clicks']); ?></td>
                            <td><?php echo number_format($stats['conversion_rate'], 2); ?>%</td>
                            <td>
                                <a href="?post_type=bolo&page=catalogo-stats&post_id=<?php echo $bolo->ID; ?>&periodo=<?php echo urlencode($periodo); ?>" class="button button-small">
                                    Ver Detalhes
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>Nenhum dado encontrado para o período selecionado.</p>
        <?php endif; ?>
    </div>
    
    <!-- Gráfico por data -->
    <div class="stats-card">
        <h3>📊 Visualizações por Data</h3>
        <?php catalogo_mostrar_grafico_periodo($periodo); ?>
    </div>
    <?php
}

/**
 * Mostrar estatísticas de um bolo específico
 */
function catalogo_mostrar_stats_individual($post_id, $periodo) {
    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'bolo') {
        echo '<div class="notice notice-error"><p>Bolo não encontrado.</p></div>';
        return;
    }
    
    // Verificar se a função existe antes de usar
    if (function_exists('catalogo_obter_stats_bolo')) {
        $stats = catalogo_obter_stats_bolo($post_id, $periodo);
    } else {
        $stats = array(
            'total_views' => 0,
            'total_clicks' => 0,
            'unique_visitors' => 0,
            'conversion_rate' => 0
        );
    }
    
    ?>
    <div class="stats-card">
        <h2>Estatísticas: <?php echo esc_html($post->post_title); ?></h2>
        <div class="stats-grid">
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($stats['total_views']); ?></span>
                <span class="stat-label">Total de Visualizações</span>
            </div>
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($stats['total_clicks']); ?></span>
                <span class="stat-label">Total de Cliques</span>
            </div>
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($stats['unique_visitors']); ?></span>
                <span class="stat-label">Visitantes Únicos</span>
            </div>
            <div class="stat-box">
                <span class="stat-number"><?php echo number_format($stats['conversion_rate'], 2); ?>%</span>
                <span class="stat-label">Taxa de Conversão</span>
            </div>
        </div>
    </div>
    
    <!-- Gráfico específico do bolo -->
    <div class="stats-card">
        <h3>📈 Performance ao Longo do Tempo</h3>
        <?php catalogo_mostrar_grafico_bolo($post_id, $periodo); ?>
    </div>
    <?php
}

/**
 * Mostrar gráfico simples por período
 */
function catalogo_mostrar_grafico_periodo($periodo) {
    global $wpdb;
    
    $views_table = $wpdb->prefix . 'catalogo_views';
    
    // Verificar se a tabela existe
    if ($wpdb->get_var("SHOW TABLES LIKE '$views_table'") != $views_table) {
        echo '<p>Tabela de visualizações não encontrada.</p>';
        return;
    }
    
    // Obter dados agrupados por data
    $dados = $wpdb->get_results($wpdb->prepare(
        "SELECT DATE(viewed_at) as data, COUNT(*) as total_views
         FROM $views_table 
         WHERE DATE(viewed_at) >= DATE_SUB(CURDATE(), INTERVAL %s)
         GROUP BY DATE(viewed_at)
         ORDER BY data ASC",
        $periodo
    ));
    
    if (!$dados) {
        echo '<p>Nenhum dado disponível para o gráfico.</p>';
        return;
    }
    
    ?>
    <div style="max-width: 100%; overflow-x: auto;">
        <table class="widefat">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Visualizações</th>
                    <th>Gráfico</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $max_views = max(array_column($dados, 'total_views'));
                foreach ($dados as $dia) :
                    $porcentagem = $max_views > 0 ? ($dia->total_views / $max_views) * 100 : 0;
                ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($dia->data)); ?></td>
                        <td><?php echo number_format($dia->total_views); ?></td>
                        <td>
                            <div style="background: #ddd; height: 20px; border-radius: 3px; position: relative;">
                                <div style="background: linear-gradient(90deg, #667eea, #764ba2); height: 100%; width: <?php echo $porcentagem; ?>%; border-radius: 3px;"></div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/**
 * Mostrar gráfico específico de um bolo
 */
function catalogo_mostrar_grafico_bolo($post_id, $periodo) {
    global $wpdb;
    
    $views_table = $wpdb->prefix . 'catalogo_views';
    $clicks_table = $wpdb->prefix . 'catalogo_clicks';
    
    // Verificar se as tabelas existem
    $views_exists = $wpdb->get_var("SHOW TABLES LIKE '$views_table'") == $views_table;
    $clicks_exists = $wpdb->get_var("SHOW TABLES LIKE '$clicks_table'") == $clicks_table;
    
    if (!$views_exists || !$clicks_exists) {
        echo '<p>Tabelas de estatísticas não encontradas.</p>';
        return;
    }
    
    // Obter dados de visualizações
    $views_data = $wpdb->get_results($wpdb->prepare(
        "SELECT DATE(viewed_at) as data, COUNT(*) as total_views
         FROM $views_table 
         WHERE post_id = %d AND DATE(viewed_at) >= DATE_SUB(CURDATE(), INTERVAL %s)
         GROUP BY DATE(viewed_at)
         ORDER BY data ASC",
        $post_id,
        $periodo
    ));
    
    // Obter dados de cliques
    $clicks_data = $wpdb->get_results($wpdb->prepare(
        "SELECT DATE(clicked_at) as data, COUNT(*) as total_clicks
         FROM $clicks_table 
         WHERE post_id = %d AND DATE(clicked_at) >= DATE_SUB(CURDATE(), INTERVAL %s)
         GROUP BY DATE(clicked_at)
         ORDER BY data ASC",
        $post_id,
        $periodo
    ));
    
    // Combinar dados
    $combined_data = array();
    foreach ($views_data as $view) {
        $combined_data[$view->data]['views'] = $view->total_views;
    }
    foreach ($clicks_data as $click) {
        $combined_data[$click->data]['clicks'] = $click->total_clicks;
    }
    
    if (empty($combined_data)) {
        echo '<p>Nenhum dado disponível para o gráfico.</p>';
        return;
    }
    
    ?>
    <div style="max-width: 100%; overflow-x: auto;">
        <table class="widefat">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Visualizações</th>
                    <th>Cliques</th>
                    <th>Taxa de Conversão</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($combined_data as $data => $valores) :
                    $views = $valores['views'] ?? 0;
                    $clicks = $valores['clicks'] ?? 0;
                    $conversion = $views > 0 ? ($clicks / $views) * 100 : 0;
                ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($data)); ?></td>
                        <td><?php echo number_format($views); ?></td>
                        <td><?php echo number_format($clicks); ?></td>
                        <td><?php echo number_format($conversion, 2); ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}