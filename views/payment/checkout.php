<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">💳 Finaliser la commande</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form id="checkoutForm" onsubmit="processPayment(event)">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informations de livraison -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold mb-4">📍 Adresse de livraison</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Adresse complète *</label>
                        <textarea name="shipping_address" rows="3" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                  placeholder="Ex: Quartier, Rue, N° de porte, Ville"><?= htmlspecialchars($_SESSION['shipping_address'] ?? '') ?></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Téléphone de livraison *</label>
                        <input type="tel" name="phone" required
                               value="<?= htmlspecialchars($_SESSION['user_phone'] ?? '') ?>"
                               placeholder="77 123 45 67"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Instructions de livraison</label>
                        <textarea name="delivery_notes" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                  placeholder="Sonnette, code, bâtiment..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Résumé et paiement -->
            <div class="bg-white rounded-lg shadow p-6 h-fit">
                <h2 class="text-lg font-bold mb-4">📦 Résumé</h2>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span>Sous-total</span>
                        <span><?= number_format($total, 0, ',', ' ') ?> FCFA</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Livraison</span>
                        <span><?= $shippingFee > 0 ? number_format($shippingFee, 0, ',', ' ') . ' FCFA' : 'Gratuite' ?></span>
                    </div>
                    <div class="border-t pt-2 mt-2">
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span class="text-blue-600"><?= number_format($grandTotal, 0, ',', ' ') ?> FCFA</span>
                        </div>
                    </div>
                </div>

                <!-- Code promo -->
                <div class="mt-4">
                    <label class="block text-sm font-medium mb-1">Code promo</label>
                    <div class="flex gap-2">
                        <input type="text" id="coupon_code" name="coupon_code" 
                               placeholder="Entrez votre code"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm uppercase">
                        <button type="button" onclick="applyCoupon()" 
                                class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 text-sm">
                            Appliquer
                        </button>
                    </div>
                    <div id="couponMessage" class="text-sm mt-1"></div>
                </div>

                <hr class="my-4">

                <!-- Méthode de paiement -->
                <h3 class="font-semibold mb-3">Moyen de paiement *</h3>
                <div class="space-y-2">
                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="radio" name="payment_method" value="wave" checked class="mr-3">
                        <span class="font-medium">Wave</span>
                        <span class="ml-2 text-xs text-gray-500">Paiement mobile</span>
                    </label>
                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="radio" name="payment_method" value="orange_money" class="mr-3">
                        <span class="font-medium">Orange Money</span>
                        <span class="ml-2 text-xs text-gray-500">Paiement mobile</span>
                    </label>
                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="radio" name="payment_method" value="free_money" class="mr-3">
                        <span class="font-medium">Free Money</span>
                        <span class="ml-2 text-xs text-gray-500">Paiement mobile</span>
                    </label>
                </div>

                <button type="submit" id="submitPayment"
                        class="w-full mt-4 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition disabled:opacity-50">
                    <i class="fas fa-check"></i> Confirmer la commande
                </button>
            </div>
        </div>
    </form>
</div>

<script>
let appliedCoupon = null;

function applyCoupon() {
    const code = document.getElementById('coupon_code').value;
    const messageDiv = document.getElementById('couponMessage');
    
    if (!code) {
        messageDiv.innerHTML = '<span class="text-red-600">Veuillez entrer un code</span>';
        return;
    }
    
    // Vérification du coupon via AJAX
    fetch('<?= APP_URL ?>/coupon/validate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            code: code,
            csrf_token: '<?= $csrf_token ?? '' ?>'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            appliedCoupon = data.coupon;
            messageDiv.innerHTML = `<span class="text-green-600">✅ ${data.message}</span>`;
            // Mettre à jour le total
            updateTotal(data.discount);
        } else {
            messageDiv.innerHTML = `<span class="text-red-600">${data.message}</span>`;
        }
    });
}

function updateTotal(discount) {
    const totalSpan = document.querySelector('.text-blue-600');
    let currentTotal = <?= $grandTotal ?>;
    let newTotal = currentTotal - discount;
    totalSpan.textContent = newTotal.toLocaleString('fr-FR') + ' FCFA';
}

function processPayment(event) {
    event.preventDefault();
    const form = document.getElementById('checkoutForm');
    const submitBtn = document.getElementById('submitPayment');
    const formData = new FormData(form);
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';
    
    fetch('<?= APP_URL ?>/payment/process', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirection vers la confirmation
            window.location.href = `/senshop/orders/${data.order_id}`;
        } else {
            alert(data.message || 'Erreur lors du paiement');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Confirmer la commande';
        }
    })
    .catch(error => {
        alert('Une erreur est survenue. Veuillez réessayer.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-check"></i> Confirmer la commande';
    });
}
</script>