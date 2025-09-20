<?php
// Obter a URL da logo das opções do plugin
$logo_url = get_option('catalogo_logo_url', CATALOGO_PLUGIN_URL . 'assets/images/logo.png');
$instagram_url = get_option('catalogo_instagram_url', '#');
$whatsapp_url = get_option('catalogo_whatsapp_url', '#');
?>

<header class="catalogo-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="<?php echo esc_url($logo_url); ?>" alt="Logo" class="logo">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#catalogoNavbar" aria-controls="catalogoNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="catalogoNavbar">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="#todos">Todos os Bolos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#bolos">Bolos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#sobremesas">Sobremesas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#outros-produtos">Outros Produtos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contato">Contato</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://nicsweetgourmet.com.br" target="_blank">Site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://nicsweetgourmet.com.br/blog" target="_blank">Blog</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>