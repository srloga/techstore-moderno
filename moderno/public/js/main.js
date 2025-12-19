// public/js/main.js

// Funções gerais do site
document.addEventListener('DOMContentLoaded', function() {
    console.log('TechStore carregado');
    
    // Inicializar tooltips
    initTooltips();
    
    // Inicializar carrinho
    initCart();
    
    // Adicionar eventos aos botões
    initButtons();
    
    // Formulário de newsletter
    initNewsletter();
});

function initTooltips() {
    // Implementar tooltips se necessário
}

function initCart() {
    // Recuperar carrinho do localStorage
    let cart = JSON.parse(localStorage.getItem('techstore_cart')) || [];
    
    // Atualizar contador do carrinho
    updateCartCount(cart.length);
    
    // Adicionar evento aos botões de adicionar ao carrinho
    document.addEventListener('click', function(e) {
        if (e.target.closest('.add-to-cart')) {
            const button = e.target.closest('.add-to-cart');
            const productId = button.dataset.productId;
            addToCart(productId);
        }
    });
}

function addToCart(productId) {
    let cart = JSON.parse(localStorage.getItem('techstore_cart')) || [];
    
    // Verificar se produto já está no carrinho
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            quantity: 1,
            addedAt: new Date().toISOString()
        });
    }
    
    localStorage.setItem('techstore_cart', JSON.stringify(cart));
    updateCartCount(cart.length);
    
    // Feedback visual
    showNotification('Produto adicionado ao carrinho!', 'success');
}

function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(element => {
        element.textContent = count;
        element.style.display = count > 0 ? 'inline-block' : 'none';
    });
}

function initButtons() {
    // Botões de wishlist
    document.addEventListener('click', function(e) {
        if (e.target.closest('.wishlist')) {
            const button = e.target.closest('.wishlist');
            const productId = button.dataset.productId;
            toggleWishlist(productId, button);
        }
    });
}

function toggleWishlist(productId, button) {
    let wishlist = JSON.parse(localStorage.getItem('techstore_wishlist')) || [];
    const index = wishlist.indexOf(productId);
    
    if (index > -1) {
        // Remover
        wishlist.splice(index, 1);
        button.innerHTML = '<i class="far fa-heart"></i>';
        showNotification('Removido da lista de desejos', 'info');
    } else {
        // Adicionar
        wishlist.push(productId);
        button.innerHTML = '<i class="fas fa-heart"></i>';
        showNotification('Adicionado à lista de desejos!', 'success');
    }
    
    localStorage.setItem('techstore_wishlist', JSON.stringify(wishlist));
}

function initNewsletter() {
    const newsletterForms = document.querySelectorAll('.newsletter-form');
    
    newsletterForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('input[type="email"]');
            const email = emailInput.value.trim();
            
            if (!validateEmail(email)) {
                showNotification('Por favor, insira um email válido.', 'error');
                return;
            }
            
            // Simular envio
            emailInput.value = '';
            showNotification('Inscrição realizada com sucesso! Obrigado.', 'success');
            
            // Aqui você faria uma requisição AJAX para sua API
            /*
            fetch('/api/newsletter/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ email: email })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    emailInput.value = '';
                } else {
                    showNotification(data.error, 'error');
                }
            })
            .catch(error => {
                showNotification('Erro ao processar inscrição.', 'error');
            });
            */
        });
    });
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showNotification(message, type = 'info') {
    // Criar elemento de notificação
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            ${message}
        </div>
    `;
    
    // Estilos
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Remover após 3 segundos
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
    
    // Adicionar animações CSS
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
}

// API Helper
window.TechStoreAPI = {
    async getProducts(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const response = await fetch(`/api/products?${queryString}`);
        return response.json();
    },
    
    async getProduct(id) {
        const response = await fetch(`/api/products/${id}`);
        return response.json();
    },
    
    async addToCart(productId, quantity = 1) {
        const response = await fetch('/api/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ productId, quantity })
        });
        return response.json();
    }
};