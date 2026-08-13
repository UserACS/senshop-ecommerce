<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">🛒 Mon panier</h1>

    <?php if (empty($items)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Votre panier est vide</p>
            <a href="<?= APP_URL ?>/shop" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Découvrir nos produits
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Articles du panier -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                <?php foreach ($items as $item): ?>
                <div class="flex items-center gap-4 border-b py-4 last:border-b-0" id="cart-item-<?= $item['id'] ?? $item['product_id'] ?>">
                    <?php if ($item['image_url']): ?>
                        <img src="<?= product_image_url($item['image_url']) ?>" 
                             alt="<?= htmlspecialchars($item['name']) ?>"
                             class="w-20 h-20 object-cover rounded">
                    <?php else: ?>
                        <div class="w-20 h-20 bg-gray-100 rounded flex items-center justify-center">
                            <i class="fas fa-box text-2xl text-gray-300"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="flex-1">
                        <h3 class="font-semibold"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="text-blue-600 font-bold"><?= number_format($item['price'], 0, ',', ' ') ?> FCFA</p>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button onclick="updateCart(<?= $item['id'] ?? $item['product_id'] ?>, -1)" 
                                class="px-2 py-1 border rounded hover:bg-gray-100">-</button>
                        <span class="w-8 text-center"><?= $item['quantity'] ?></span>
                        <button onclick="updateCart(<?= $item['id'] ?? $item['product_id'] ?>, 1)" 
                                class="px-2 py-1 border rounded hover:bg-gray-100">+</button>
                        <button onclick="removeFromCart(<?= $item['id'] ?? $item['product_id'] ?>)" 
                                class="ml-2 text-red-500 hover:text-red-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    
                    <div class="text-right font-bold min-w-[100px]">
                        <?= number_format($item['price'] * $item['quantity'], 0, ',', ' ') ?> FCFA
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Résumé -->
            <div class="bg-white rounded-lg shadow p-6 h-fit">
                <h2 class="text-lg font-bold mb-4">Résumé de la commande</h2>
                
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
                            <span class="text-blue-600"><?= number_format($total + $shippingFee, 0, ',', ' ') ?> FCFA</span>
                        </div>
                    </div>
                </div>

                <?php if ($total > 0): ?>
                    <a href="<?= APP_URL ?>/checkout" 
                       class="block w-full mt-4 bg-blue-600 text-white text-center py-3 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-credit-card"></i> Passer la commande
                    </a>
                <?php endif; ?>
                
                <a href="<?= APP_URL ?>/shop" class="block w-full mt-2 text-center text-blue-600 hover:underline text-sm">
                    <i class="fas fa-arrow-left"></i> Continuer mes achats
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function updateCart(itemId, delta) {
    const row = document.getElementById(`cart-item-${itemId}`);
    const quantitySpan = row.querySelector('span.w-8');
    let quantity = parseInt(quantitySpan.textContent) + delta;
    if (quantity < 1) return;
    
    const formData = new FormData();
    formData.append('cart_id', itemId);
    formData.append('quantity', quantity);
    formData.append('csrf_token', '<?= session_manager()->generateCsrfToken() ?>');
    
    fetch('<?= APP_URL ?>/cart/update', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Erreur lors de la mise à jour');
        }
    });
}

function removeFromCart(itemId) {
    if (!confirm('Supprimer cet article du panier ?')) return;
    
    const formData = new FormData();
    formData.append('cart_id', itemId);
    formData.append('csrf_token', '<?= session_manager()->generateCsrfToken() ?>');
    
    fetch('<?= APP_URL ?>/cart/remove', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Erreur lors de la suppression');
        }
    });
}
</script>