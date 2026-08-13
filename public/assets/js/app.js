/**
 * Fichier: public/assets/js/app.js
 * Script principal de l'application
 */

document.addEventListener('DOMContentLoaded', function() {
    // Gestion du menu mobile
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    // Gestion des messages flash
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function(message) {
        setTimeout(function() {
            message.style.transition = 'opacity 0.5s';
            message.style.opacity = '0';
            setTimeout(function() {
                message.remove();
            }, 500);
        }, 5000);
    });
    
    // Confirmation de suppression
    const deleteButtons = document.querySelectorAll('.delete-confirm');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        });
    });
});

/**
 * Fonction utilitaire pour les requêtes AJAX
 */
function fetchAPI(url, options = {}) {
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };
    
    const mergedOptions = { ...defaultOptions, ...options };
    
    return fetch(url, mergedOptions)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('Erreur API:', error);
            return { success: false, message: error.message };
        });
}

/**
 * Formatage des nombres
 */
function formatPrice(amount) {
    return amount.toLocaleString('fr-FR') + ' FCFA';
}

/**
 * Gestion des erreurs de formulaire
 */
function displayFormErrors(errors) {
    const errorContainer = document.querySelector('.form-errors');
    if (!errorContainer) return;
    
    errorContainer.innerHTML = '';
    
    if (typeof errors === 'object') {
        Object.values(errors).forEach(error => {
            const div = document.createElement('div');
            div.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2 text-sm';
            div.textContent = error;
            errorContainer.appendChild(div);
        });
    }
}