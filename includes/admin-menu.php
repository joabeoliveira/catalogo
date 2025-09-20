<?php
// Adicionar menu de administração
function catalogo_add_admin_menu() {
    // Menu principal
    add_menu_page(
        'Catálogo de Bolos', 
        'Catálogo de Bolos', 
        'manage_options', 
        'catalogo-bolos', 
        'catalogo_documentacao_page',
        'dashicons-food',
        6
    );
    
    // Submenu - Documentação (página principal)
    add_submenu_page(
        'catalogo-bolos',
        'Documentação - Catálogo de Bolos', 
        'Documentação', 
        'manage_options', 
        'catalogo-bolos', 
        'catalogo_documentacao_page'
    );
    
    // Submenu - Configurações
    add_submenu_page(
        'catalogo-bolos',
        'Configurações - Catálogo de Bolos', 
        'Configurações', 
        'manage_options', 
        'catalogo-configuracoes', 
        'catalogo_configuracoes_page'
    );
    
    // Submenu - Todos os Bolos (link para o CPT)
    add_submenu_page(
        'catalogo-bolos',
        'Todos os Bolos', 
        'Todos os Bolos', 
        'manage_options', 
        'edit.php?post_type=bolo',
        ''
    );
    
    // Submenu - Adicionar Novo Bolo
    add_submenu_page(
        'catalogo-bolos',
        'Adicionar Novo Bolo', 
        'Adicionar Novo', 
        'manage_options', 
        'post-new.php?post_type=bolo',
        ''
    );
    
    // Submenu - Categorias
    add_submenu_page(
        'catalogo-bolos',
        'Categorias de Bolos', 
        'Categorias', 
        'manage_options', 
        'edit-tags.php?taxonomy=categoria_bolo&post_type=bolo',
        ''
    );
    
    // Submenu - Estatísticas
    add_submenu_page(
        'catalogo-bolos',
        'Estatísticas do Catálogo', 
        'Estatísticas', 
        'manage_options', 
        'catalogo-stats',
        'catalogo_stats_page'
    );
    
    // Submenu - Clientes
    add_submenu_page(
        'catalogo-bolos',
        'Lista de Clientes', 
        'Clientes', 
        'manage_options', 
        'catalogo-clientes',
        'catalogo_clientes_page'
    );
}
add_action('admin_menu', 'catalogo_add_admin_menu');

// Página de documentação
function catalogo_documentacao_page() {
    ?>
    <div class="wrap">
        <h1>Documentação do Catálogo de Bolos</h1>
        
        <div class="card">
            <h2>Como usar o plugin</h2>
            <p>Este plugin permite criar um catálogo digital de bolos e sobremesas com integração direta ao WhatsApp.</p>
        </div>
        
        <div class="card">
            <h2>1. Configuração Inicial</h2>
            <p>Após ativar o plugin, acesse a página <strong>Configurações</strong> para definir:</p>
            <ul>
                <li>Número do WhatsApp para pedidos</li>
                <li>URL do Instagram</li>
                <li>URL do WhatsApp para contato</li>
                <li>URL da logo</li>
            </ul>
        </div>
        
        <div class="card">
            <h2>2. Adicionando Bolos</h2>
            <p>Para adicionar bolos ao catálogo:</p>
            <ol>
                <li>Acesse <strong>Catálogo de Bolos → Adicionar Novo</strong></li>
                <li>Preencha o título e descrição do bolo</li>
                <li>Adicione uma imagem destacada</li>
                <li>Defina o preço no metabox "Informações do Bolo"</li>
                <li>Marque como "Destaque" se desejar</li>
                <li>Atribua categorias para organizar seus bolos</li>
                <li>Publique o bolo</li>
            </ol>
        </div>
        
        <div class="card">
            <h2>3. Shortcodes Disponíveis</h2>
            
            <h3>[catalogo_bolos]</h3>
            <p>Exibe o catálogo completo de bolos em layout de grid.</p>
            <p><strong>Exemplo:</strong> <code>[catalogo_bolos]</code></p>
            
            <h3>[catalogo_destaques]</h3>
            <p>Exibe apenas os bolos marcados como destaque.</p>
            <p><strong>Exemplo:</strong> <code>[catalogo_destaques]</code></p>
            
            <h3>[catalogo_categoria]</h3>
            <p>Exibe bolos de uma categoria específica.</p>
            <p><strong>Parâmetros:</strong></p>
            <ul>
                <li><code>categoria</code> (obrigatório): slug da categoria</li>
                <li><code>limite</code> (opcional): número de bolos a exibir (padrão: -1 para todos)</li>
            </ul>
            <p><strong>Exemplo:</strong> <code>[catalogo_categoria categoria="bolos-de-aniversario" limite="6"]</code></p>
        </div>
        
        <div class="card">
            <h2>4. Personalização</h2>
            <p>Para personalizar a aparência do catálogo, edite os arquivos CSS em:</p>
            <p><code>/wp-content/plugins/catalogo-bolos-sobremesas/assets/css/style.css</code></p>
            
            <p>Para modificar a estrutura HTML, edite os templates em:</p>
            <p><code>/wp-content/plugins/catalogo-bolos-sobremesas/templates/</code></p>
        </div>
        
        <div class="card">
            <h2>5. Solução de Problemas</h2>
            
            <h3>Página não encontrada (404) ao visualizar um bolo</h3>
            <p>Se isso acontecer, acesse <strong>Configurações → Links Permanentes</strong> e simplesmente clique em "Salvar Alterações" para regenerar as regras de rewrite.</p>
            
            <h3>Os estilos não carregam</h3>
            <p>Verifique se os arquivos CSS e JS estão nas pastas corretas:</p>
            <ul>
                <li>CSS: <code>/assets/css/bootstrap.min.css</code> e <code>style.css</code></li>
                <li>JS: <code>/assets/js/bootstrap.bundle.min.js</code> e <code>script.js</code></li>
            </ul>
            
            <h3>Botão do WhatsApp não funciona</h3>
            <p>Verifique se o número do WhatsApp está configurado corretamente no formato 5511999999999 (código do país + DDD + número).</p>
        </div>
    </div>
    
    <style>
        .card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.04);
        }
        .card h2 {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-top: 0;
        }
        code {
            background: #f1f1f1;
            padding: 2px 5px;
            border-radius: 3px;
        }
    </style>
    <?php
}

// Página de configurações
function catalogo_configuracoes_page() {
    // Processar salvamento das configurações
    if (isset($_POST['catalogo_config_nonce']) && wp_verify_nonce($_POST['catalogo_config_nonce'], 'catalogo_save_config')) {
        update_option('catalogo_numero_whatsapp', sanitize_text_field($_POST['numero_whatsapp']));
        update_option('catalogo_instagram_url', esc_url_raw($_POST['instagram_url']));
        update_option('catalogo_whatsapp_url', esc_url_raw($_POST['whatsapp_url']));
        update_option('catalogo_logo_url', esc_url_raw($_POST['logo_url']));
        
        echo '<div class="notice notice-success"><p>Configurações salvas com sucesso!</p></div>';
    }
    
    // Recuperar valores atuais
    $numero_whatsapp = get_option('catalogo_numero_whatsapp', '5511999999999');
    $instagram_url = get_option('catalogo_instagram_url', '#');
    $whatsapp_url = get_option('catalogo_whatsapp_url', '#');
    $logo_url = get_option('catalogo_logo_url', CATALOGO_PLUGIN_URL . 'assets/images/logo.png');
    ?>
    
    <div class="wrap">
        <h1>Configurações do Catálogo de Bolos</h1>
        
        <form method="post">
            <?php wp_nonce_field('catalogo_save_config', 'catalogo_config_nonce'); ?>
            
            <h2>Configurações do WhatsApp</h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="numero_whatsapp">Número do WhatsApp para Pedidos</label></th>
                    <td>
                        <input type="text" id="numero_whatsapp" name="numero_whatsapp" value="<?php echo esc_attr($numero_whatsapp); ?>" class="regular-text">
                        <p class="description">Número que receberá os pedidos dos clientes. Formato: 5511999999999 (código do país + DDD + número, sem espaços ou caracteres especiais)</p>
                        <p class="description">Este número será usado para gerar os links de "Peça Agora" em cada bolo.</p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="whatsapp_url">Link do WhatsApp para Contato Geral</label></th>
                    <td>
                        <input type="url" id="whatsapp_url" name="whatsapp_url" value="<?php echo esc_attr($whatsapp_url); ?>" class="regular-text" placeholder="https://wa.me/5511999999999">
                        <p class="description">Link completo para contato geral no WhatsApp (será usado no rodapé).</p>
                        <p class="description">Deixe em branco se quiser usar o mesmo número dos pedidos.</p>
                        <p class="description"><strong>Sugestão para seu número:</strong> <code>https://wa.me/5521967665167?text=Olá! Gostaria de fazer um pedido ou tirar dúvidas sobre seus bolos e sobremesas.</code></p>
                    </td>
                </tr>
            </table>
            
            <h2>Redes Sociais</h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="instagram_url">URL do Instagram</label></th>
                    <td>
                        <input type="url" id="instagram_url" name="instagram_url" value="<?php echo esc_attr($instagram_url); ?>" class="regular-text" placeholder="https://instagram.com/seuperfil">
                    </td>
                </tr>
            </table>
            
            <h2>Personalização</h2>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="logo_url">URL da Logo</label></th>
                    <td>
                        <input type="url" id="logo_url" name="logo_url" value="<?php echo esc_attr($logo_url); ?>" class="regular-text">
                        <p class="description">URL completa para a imagem da logo (usada no cabeçalho do catálogo)</p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button('Salvar Configurações'); ?>
        </form>
        
        <div class="card">
            <h3>Como obter o link do WhatsApp</h3>
            <p>Para gerar o link do WhatsApp para contato geral:</p>
            <ol>
                <li>Acesse <a href="https://wa.me" target="_blank">https://wa.me</a></li>
                <li>Digite seu número completo no formato: código do país + DDD + número (ex: 5521967665167)</li>
                <li>Clique em "Conversar"</li>
                <li>Copie a URL do navegador e cole no campo acima</li>
            </ol>
            <p>Exemplo de link: <code>https://wa.me/5521967665167</code></p>
            <p>Para adicionar uma mensagem pré-definida, adicione <code>?text=</code> seguido da mensagem codificada.</p>
            <p>Exemplo: <code>https://wa.me/5521967665167?text=Olá! Gostaria de informações sobre seus bolos.</code></p>
        </div>
    </div>
    
    <style>
        .card {
            background: #fff;
            padding: 20px;
            margin-top: 20px;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.04);
            max-width: 600px;
        }
        .card h3 {
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
    </style>
    <?php
}

// Adicionar link de configurações na página de plugins
function catalogo_plugin_action_links($links) {
    $settings_link = '<a href="admin.php?page=catalogo-configuracoes">Configurações</a>';
    $docs_link = '<a href="admin.php?page=catalogo-bolos">Documentação</a>';
    array_unshift($links, $settings_link, $docs_link);
    return $links;
}
add_filter('plugin_action_links_catalogo-bolos-sobremesas/catalogo-bolos-sobremesas.php', 'catalogo_plugin_action_links');