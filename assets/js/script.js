// Função global para pedidos via WhatsApp
function pedirViaWhatsApp(produto, preco) {
    // Obter número do WhatsApp das configurações ou usar padrão
    const numero = window.catalogoConfig?.whatsapp || '5521967665167';
    const mensagem = `Olá! 👋

Gostaria de encomendar o produto:
*${produto}* - ${preco}

Poderia me dar mais informações sobre disponibilidade e entrega?

Obrigado! 😊`;
    
    const url = `https://wa.me/${numero}?text=${encodeURIComponent(mensagem)}`;
    window.open(url, '_blank');
    
    // Log para debug
    console.log('Pedido WhatsApp:', { produto: produto, preco: preco, numero: numero });
}

// Função para contato geral via WhatsApp
function contatoWhatsApp() {
    const numero = window.catalogoConfig?.whatsapp || '5521967665167';
    const mensagem = `Olá! 👋

Gostaria de informações sobre seus bolos e sobremesas.

Poderia me ajudar com mais detalhes sobre os produtos e valores?

Obrigado! 😊`;
    
    const url = `https://wa.me/${numero}?text=${encodeURIComponent(mensagem)}`;
    window.open(url, '_blank');
}

// Usar jQuery no modo compatibilidade WordPress
jQuery(document).ready(function($) {
    // Efeitos de hover nos cards
    $('.bolo-card').hover(
        function() {
            $(this).css('transform', 'translateY(-5px)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
        }
    );
    
    // Fechar modal ao clicar no botão de pedir pelo WhatsApp
    $('.modal .btn-success').on('click', function() {
        $(this).closest('.modal').modal('hide');
    });
    
    // Animar elementos ao rolar a página
    function animateOnScroll() {
        $('.bolo-card').each(function() {
            var position = $(this).offset().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            
            if (scroll + windowHeight - 100 > position) {
                $(this).addClass('animated fadeIn');
            }
        });
    }
    
    // Executar na carga inicial e no scroll
    animateOnScroll();
    $(window).on('scroll', animateOnScroll);
    
    // Configurar botão voltar ao topo
    initBackToTopButton();
    
    // Configurar formulário de contato
    initContactForm();
    
    // Inicializar modais genéricos
    initGenericModals();
    
    // Adicionar funcionalidade de filtro (opcional)
    $('.filter-button').on('click', function() {
        var filterValue = $(this).attr('data-filter');
        
        if (filterValue === 'all') {
            $('.bolo-card').show();
        } else {
            $('.bolo-card').hide();
            $('.bolo-card.' + filterValue).show();
        }
    });
    
    // Função para configurar botão voltar ao topo
    function initBackToTopButton() {
        var backToTopBtn = $('#backToTop');
        
        if (backToTopBtn.length === 0) return;
        
        // Mostrar/ocultar botão baseado na posição do scroll
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 300) {
                backToTopBtn.addClass('show');
            } else {
                backToTopBtn.removeClass('show');
            }
        });
        
        // Ação de clique - voltar ao topo suavemente
        backToTopBtn.on('click', function(e) {
            e.preventDefault();
            
            // Animação de clique
            $(this).css('transform', 'scale(0.95)');
            setTimeout(function() {
                backToTopBtn.css('transform', 'scale(1)');
            }, 150);
            
            // Scroll suave para o topo
            $('html, body').animate({
                scrollTop: 0
            }, 800, 'swing');
        });
        
        // Melhorar acessibilidade
        backToTopBtn.on('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                $(this).click();
            }
        });
    }
    
    // Função para configurar formulário de contato
    function initContactForm() {
        // Máscara de telefone
        $('#telefone').on('input', function(e) {
            let valor = e.target.value.replace(/\D/g, '');
            if (valor.length <= 10) {
                valor = valor.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
            } else {
                valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
            }
            e.target.value = valor;
        });
        
        // Submissão do formulário
        $('#contatoForm').on('submit', function(e) {
            e.preventDefault();
            
            const nome = $('#nome').val().trim();
            const telefone = $('#telefone').val().trim();
            const mensagem = $('#mensagem').val().trim();
            
            if (!nome || !telefone || !mensagem) {
                alert('Por favor, preencha todos os campos obrigatórios.');
                return;
            }
            
            // Estado de loading
            const submitBtn = $('.contact-submit-btn');
            const spinner = submitBtn.find('.spinner-border');
            submitBtn.prop('disabled', true);
            spinner.removeClass('d-none');
            submitBtn.html('<i class="fab fa-whatsapp"></i> Enviando... <span class="spinner-border spinner-border-sm ms-2" role="status"></span>');
            
            // Simular processamento e redirecionar para WhatsApp
            setTimeout(() => {
                // Mostrar mensagem de sucesso
                $('#successMessage').removeClass('d-none');
                
                // Gerar mensagem do WhatsApp
                const numero = window.catalogoConfig?.whatsapp || '5521967665167';
                const whatsappMessage = `Olá! 👋

Meu nome é *${nome}*.

${mensagem}

Meu telefone: ${telefone}

Obrigado! 😊`;
                const whatsappUrl = `https://wa.me/${numero}?text=${encodeURIComponent(whatsappMessage)}`;
                
                // Restaurar botão
                submitBtn.prop('disabled', false);
                spinner.addClass('d-none');
                submitBtn.html('<i class="fab fa-whatsapp"></i> Redirecionando...');
                
                // Redirecionar para WhatsApp após 2 segundos
                setTimeout(() => {
                    window.open(whatsappUrl, '_blank');
                    
                    // Reset do formulário
                    $('#contatoForm')[0].reset();
                    $('#successMessage').addClass('d-none');
                    submitBtn.html('<i class="fab fa-whatsapp"></i> Enviar via WhatsApp');
                }, 2000);
                
            }, 1500);
        });
    }
    
    // Função para inicializar modais genéricos
    function initGenericModals() {
        // Interceptar cliques em botões de detalhes que não têm modal correspondente
        $(document).on('click', '[data-bs-toggle="modal"], [data-toggle="modal"]', function(e) {
            const modalTarget = $(this).attr('data-bs-target') || $(this).attr('data-target');
            
            // Verificar se o modal existe
            if (modalTarget && $(modalTarget).length === 0) {
                e.preventDefault();
                
                // Obter informações do card
                const $card = $(this).closest('.bolo-card');
                const titulo = $card.find('.card-title').text();
                const preco = $card.find('.preco').text();
                const imagem = $card.find('.card-img-top').attr('src');
                
                // Tentar buscar conteúdo completo de várias fontes
                let descricaoCompleta = '';
                
                // 1. Primeiro: buscar de atributo data-content (para WordPress)
                if ($card.attr('data-content')) {
                    descricaoCompleta = $card.attr('data-content');
                }
                // 2. Segundo: buscar conteúdo de modal existente correspondente
                else {
                    const modalExistente = $(modalTarget);
                    if (modalExistente.length > 0) {
                        const modalBody = modalExistente.find('.modal-body');
                        const paragrafos = modalBody.find('p').not('.text-center');
                        if (paragrafos.length > 0) {
                            descricaoCompleta = paragrafos.map(function() { return $(this).text(); }).get().join('\n\n');
                        }
                    }
                }
                // 3. Fallback: usar o resumo do card
                if (!descricaoCompleta) {
                    descricaoCompleta = $card.find('.card-text').text();
                }
                
                // Criar modal dinâmicamente
                createDynamicModal(modalTarget.substring(1), titulo, descricaoCompleta, preco, imagem);
                
                // Abrir o modal
                setTimeout(() => {
                    $(modalTarget).modal('show');
                }, 100);
            }
            // Se o modal já existe, garantir que ele abra corretamente
            else if (modalTarget && $(modalTarget).length > 0) {
                // Limpar qualquer estado anterior e reabrir
                const $modal = $(modalTarget);
                $modal.modal('hide'); // Garantir que está fechado
                setTimeout(() => {
                    $modal.modal('show'); // Reabrir após pequeno delay
                }, 50);
            }
        });
    }
    
    // Função para criar modal dinâmicamente
    function createDynamicModal(modalId, titulo, descricao, preco, imagem) {
        const modalHtml = `
            <div class="modal fade" id="${modalId}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${titulo}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar" style="background: transparent !important; border: none; font-size: 1.8rem; color: #000; opacity: 0.8; padding: 0.5rem; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">×</button>
                        </div>
                        <div class="modal-body">
                            <img src="${imagem}" class="img-fluid rounded mb-3" alt="${titulo}" style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="mb-3" style="white-space: pre-line; line-height: 1.6;">${descricao}</div>
                            <div class="text-center my-3">
                                <span class="h4 text-success fw-bold">${preco}</span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <a href="#" class="btn btn-success" onclick="pedirViaWhatsApp('${titulo}', '${preco}')">
                                <i class="fab fa-whatsapp"></i> Fazer pedido via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remover modal existente se houver e recrear sempre
        const existingModal = $('#' + modalId);
        if (existingModal.length > 0) {
            existingModal.modal('hide'); // Fechar se estiver aberto
            existingModal.remove(); // Remover do DOM
        }
        
        // Adicionar o novo modal ao body
        $('body').append(modalHtml);
        
        // Configurar eventos do modal
        const $modal = $('#' + modalId);
        
        // Garantir que o botão de fechar funcione
        $modal.on('click', '[data-bs-dismiss="modal"]', function() {
            $modal.modal('hide');
        });
        
        // Garantir foco no modal quando aberto
        $modal.on('shown.bs.modal', function() {
            $modal.focus();
        });
    }
});