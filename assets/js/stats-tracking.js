/**
 * JavaScript para tracking de estatísticas do catálogo
 */

(function($) {
    'use strict';
    
    // Configuração
    const CatalogoStats = {
        ajaxUrl: catalogoStats.ajaxUrl || '/wp-admin/admin-ajax.php',
        nonce: catalogoStats.nonce || '',
        
        init: function() {
            this.trackPageViews();
            this.trackClicks();
            this.trackModalViews();
        },
        
        // Rastrear visualizações da página
        trackPageViews: function() {
            // Rastrear visualização de cada bolo visível na página
            $('.bolo-card').each(function() {
                const $card = $(this);
                const postId = $card.data('post-id');
                
                if (postId) {
                    // Usar Intersection Observer para detectar quando o bolo entra na viewport
                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver(function(entries) {
                            entries.forEach(function(entry) {
                                if (entry.isIntersecting) {
                                    CatalogoStats.recordView(postId);
                                    observer.unobserve(entry.target);
                                }
                            });
                        }, {
                            threshold: 0.5, // 50% do elemento deve estar visível
                            rootMargin: '0px 0px -10% 0px' // Margem inferior para garantir que está realmente visível
                        });
                        
                        observer.observe($card[0]);
                    } else {
                        // Fallback para browsers sem suporte ao Intersection Observer
                        CatalogoStats.recordView(postId);
                    }
                }
            });
        },
        
        // Rastrear cliques nos botões de WhatsApp
        trackClicks: function() {
            // Cliques nos botões "Peça Agora"
            $(document).on('click', 'a[href*="whatsapp"], a[href*="wa.me"], .btn-whatsapp', function(e) {
                const $btn = $(this);
                const $card = $btn.closest('.bolo-card');
                const postId = $card.data('post-id') || CatalogoStats.extractPostIdFromButton($btn);
                
                if (postId) {
                    CatalogoStats.recordClick(postId, 'whatsapp');
                }
            });
            
            // Cliques nos botões "Detalhes" (modais)
            $(document).on('click', '[data-bs-toggle="modal"], [data-toggle="modal"]', function(e) {
                const $btn = $(this);
                const $card = $btn.closest('.bolo-card');
                const postId = $card.data('post-id');
                
                if (postId) {
                    CatalogoStats.recordClick(postId, 'details');
                }
            });
            
            // Cliques nos links do footer/contato
            $(document).on('click', '.social-link[href*="whatsapp"], .social-link[href*="wa.me"]', function(e) {
                CatalogoStats.recordClick(0, 'whatsapp_general'); // 0 = não específico de um bolo
            });
        },
        
        // Rastrear visualizações de modais
        trackModalViews: function() {
            // Bootstrap 5
            $(document).on('shown.bs.modal', '.modal', function(e) {
                const modalId = $(this).attr('id');
                const postId = CatalogoStats.extractPostIdFromModal(modalId);
                
                if (postId) {
                    CatalogoStats.recordClick(postId, 'modal_view');
                }
            });
            
            // Bootstrap 4
            $(document).on('shown.bs.modal', '.modal', function(e) {
                const modalId = $(this).attr('id');
                const postId = CatalogoStats.extractPostIdFromModal(modalId);
                
                if (postId) {
                    CatalogoStats.recordClick(postId, 'modal_view');
                }
            });
        },
        
        // Registrar visualização
        recordView: function(postId) {
            if (!postId || postId <= 0) return;
            
            // Verificar se já foi registrada nesta sessão
            const viewedKey = 'catalogo_viewed_' + postId;
            if (sessionStorage.getItem(viewedKey)) {
                return; // Já foi registrada
            }
            
            $.ajax({
                url: this.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'catalogo_track_view',
                    post_id: postId,
                    nonce: this.nonce
                },
                success: function(response) {
                    if (response.success) {
                        sessionStorage.setItem(viewedKey, '1');
                        console.log('✅ Visualização registrada para bolo ID:', postId, response.data);
                    } else {
                        console.warn('❌ Erro ao registrar visualização:', response.data);
                    }
                },
                error: function(xhr, status, error) {
                    console.warn('🚫 Erro AJAX ao registrar visualização:', {
                        status: xhr.status,
                        statusText: xhr.statusText,
                        responseText: xhr.responseText,
                        error: error
                    });
                }
            });
        },
        
        // Registrar clique
        recordClick: function(postId, clickType) {
            if (!postId || postId < 0) return;
            
            $.ajax({
                url: this.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'catalogo_track_click',
                    post_id: postId,
                    click_type: clickType,
                    nonce: this.nonce
                },
                success: function(response) {
                    if (response.success) {
                        console.log('✅ Clique registrado:', clickType, 'para bolo ID:', postId, response.data);
                    } else {
                        console.warn('❌ Erro ao registrar clique:', response.data);
                    }
                },
                error: function(xhr, status, error) {
                    console.warn('🚫 Erro AJAX ao registrar clique:', {
                        status: xhr.status,
                        statusText: xhr.statusText,
                        responseText: xhr.responseText,
                        error: error
                    });
                }
            });
        },
        
        // Extrair ID do post do botão
        extractPostIdFromButton: function($btn) {
            // Tentar diferentes métodos para extrair o ID
            let postId = $btn.data('post-id');
            
            if (!postId) {
                // Tentar extrair do href ou texto
                const href = $btn.attr('href') || '';
                const match = href.match(/post[_-]?id[=:](\d+)/i);
                if (match) {
                    postId = parseInt(match[1]);
                }
            }
            
            if (!postId) {
                // Tentar extrair do onclick
                const onclick = $btn.attr('onclick') || '';
                const match = onclick.match(/(\d+)/);
                if (match) {
                    postId = parseInt(match[1]);
                }
            }
            
            return postId || 0;
        },
        
        // Extrair ID do post do modal
        extractPostIdFromModal: function(modalId) {
            if (!modalId) return 0;
            
            // Padrões comuns: modalBolo123, modal1, modalBoloCategoria123
            const patterns = [
                /modalBolo(\d+)/,
                /modal(\d+)/,
                /modalBoloCategoria(\d+)/,
                /modalBoloDestaque(\d+)/
            ];
            
            for (let pattern of patterns) {
                const match = modalId.match(pattern);
                if (match) {
                    return parseInt(match[1]);
                }
            }
            
            return 0;
        }
    };
    
    // Inicializar quando o documento estiver pronto
    $(document).ready(function() {
        // Verificar se temos os dados necessários
        if (typeof catalogoStats !== 'undefined' && catalogoStats.ajaxUrl && catalogoStats.nonce) {
            // Atualizar configuração com dados localizados
            CatalogoStats.ajaxUrl = catalogoStats.ajaxUrl;
            CatalogoStats.nonce = catalogoStats.nonce;
            
            console.log('📊 Sistema de Estatísticas INICIADO com sucesso!');
            console.log('Ajax URL:', CatalogoStats.ajaxUrl);
            console.log('Nonce:', CatalogoStats.nonce ? 'Configurado' : 'Não configurado');
            console.log('Cards encontrados:', $('.bolo-card').length);
            console.log('Cards com data-post-id:', $('.bolo-card[data-post-id]').length);
            
            CatalogoStats.init();
        } else {
            console.warn('⚠️ Variáveis de configuração do CatalogoStats não encontradas');
            console.log('catalogoStats disponível:', typeof catalogoStats !== 'undefined');
            if (typeof catalogoStats !== 'undefined') {
                console.log('catalogoStats.ajaxUrl:', catalogoStats.ajaxUrl);
                console.log('catalogoStats.nonce:', catalogoStats.nonce);
            }
            console.log('Variáveis globais disponíveis:', Object.keys(window).filter(k => k.toLowerCase().includes('catalogo')));
        }
    });
    
    // Tornar disponível globalmente para uso externo se necessário
    window.CatalogoStats = CatalogoStats;
    
})(jQuery);