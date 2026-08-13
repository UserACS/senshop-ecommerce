/**
 * Fichier: public/assets/js/validation.js
 * Validation des formulaires côté client
 */

document.addEventListener('DOMContentLoaded', function() {
    // Validation du formulaire d'inscription
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const errors = [];
            
            const fullName = document.getElementById('full_name');
            if (fullName && fullName.value.trim().length < 3) {
                errors.push('Le nom doit contenir au moins 3 caractères');
            }
            
            const email = document.getElementById('email');
            if (email && !isValidEmail(email.value)) {
                errors.push('Email invalide');
            }
            
            const password = document.getElementById('password');
            if (password && password.value.length < 6) {
                errors.push('Le mot de passe doit contenir au moins 6 caractères');
            }
            
            const passwordConfirm = document.getElementById('password_confirm');
            if (password && passwordConfirm && password.value !== passwordConfirm.value) {
                errors.push('Les mots de passe ne correspondent pas');
            }
            
            const phone = document.getElementById('phone');
            if (phone && !isValidSenegalPhone(phone.value)) {
                errors.push('Numéro de téléphone invalide (ex: 77 123 45 67)');
            }
            
            if (errors.length > 0) {
                e.preventDefault();
                showValidationErrors(errors);
            }
        });
    }
    
    // Validation du formulaire de paiement
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            const errors = [];
            
            const address = document.querySelector('textarea[name="shipping_address"]');
            if (address && address.value.trim().length < 10) {
                errors.push('L\'adresse de livraison est trop courte');
            }
            
            const phone = document.querySelector('input[name="phone"]');
            if (phone && !isValidSenegalPhone(phone.value)) {
                errors.push('Numéro de téléphone invalide');
            }
            
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethod) {
                errors.push('Veuillez sélectionner un moyen de paiement');
            }
            
            if (errors.length > 0) {
                e.preventDefault();
                showValidationErrors(errors);
            }
        });
    }
});

/**
 * Valide un email
 */
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Valide un numéro de téléphone sénégalais
 */
function isValidSenegalPhone(phone) {
    // Nettoyer le numéro
    const cleaned = phone.replace(/\s/g, '');
    const re = /^(77|78|76|75|70)[0-9]{7}$/;
    return re.test(cleaned);
}

/**
 * Valide un prix
 */
function isValidPrice(price) {
    return !isNaN(price) && parseFloat(price) >= 0;
}

/**
 * Valide une quantité
 */
function isValidQuantity(quantity) {
    return Number.isInteger(quantity) && quantity > 0;
}

/**
 * Affiche les erreurs de validation
 */
function showValidationErrors(errors) {
    // Supprimer les anciennes erreurs
    const existingErrors = document.querySelector('.validation-errors');
    if (existingErrors) {
        existingErrors.remove();
    }
    
    const container = document.createElement('div');
    container.className = 'validation-errors bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4';
    
    const title = document.createElement('p');
    title.className = 'font-bold mb-2';
    title.textContent = 'Veuillez corriger les erreurs suivantes :';
    container.appendChild(title);
    
    const list = document.createElement('ul');
    list.className = 'list-disc pl-5';
    
    errors.forEach(error => {
        const li = document.createElement('li');
        li.textContent = error;
        list.appendChild(li);
    });
    
    container.appendChild(list);
    
    const form = document.querySelector('form');
    if (form) {
        form.prepend(container);
        
        // Scroll vers les erreurs
        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}