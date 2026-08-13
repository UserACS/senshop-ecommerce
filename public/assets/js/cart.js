/**
 * Fichier: public/assets/js/cart.js
 * Gestion du panier
 */

/**
 * Ajoute un produit au panier
 */
function addToCart(productId, quantity = 1) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    
    const csrfToken = document.querySelector('input[name="csrf_token"]');
    if (csrfToken) {
        formData.append('csrf_token', csrfToken.value);
    }
    
    fetch('/senshop/cart/add', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            updateCartCount();
        } else {
            showNotification(data.message || 'Erreur lors de l\'ajout', 'error');
        }
    })
    .catch(error => {
        showNotification('Une erreur est survenue', 'error');
    });
}

/**
 * Met à jour la quantité d'un article
 */
function updateCartItem(cartId, quantity) {
    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);
    
    const csrfToken = document.querySelector('input[name="csrf_token"]');
    if (csrfToken) {
        formData.append('csrf_token', csrfToken.value);
    }
    
    fetch('/senshop/cart/update', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            showNotification(data.message || 'Erreur de mise à jour', 'error');
        }
    });
}

/**
 * Supprime un article du panier
 */
function removeFromCart(cartId) {
    if (!confirm('Supprimer cet article du panier ?')) return;
    
    const formData = new FormData();
    formData.append('cart_id', cartId);
    
    const csrfToken = document.querySelector('input[name="csrf_token"]');
    if (csrfToken) {
        formData.append('csrf_token', csrfToken.value);
    }
    
    fetch('/senshop/cart/remove', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            showNotification(data.message || 'Erreur de suppression', 'error');
        }
    });
}

/**
 * Met à jour le compteur du panier
 */
function updateCartCount() {
    fetch('/senshop/cart/count')
        .then(response => response.json())
        .then(data => {
            const counter = document.querySelector('.cart-count');
            if (counter) {
                counter.textContent = data.count || 0;
                if (data.count > 0) {
                    counter.classList.remove('hidden');
                } else {
                    counter.classList.add('hidden');
                }
            }
        });
}

/**
 * Affiche une notification
 */
function showNotification(message, type = 'info') {
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500'
    };
    
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${colors[type] || colors.info} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-500`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            notification.remove();
        }, 500);
    }, 3000);
}