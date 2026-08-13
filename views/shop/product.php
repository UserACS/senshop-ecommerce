<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Image du produit -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <?php if (!empty($product['image_url'])): ?>
            <img src="<?= product_image_url($product['image_url']) ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>"
                 class="w-full h-auto"
                 onerror="this.parentNode.innerHTML='<div class=\'w-full h-96 bg-gray-100 flex items-center justify-center\'><i class=\'fas fa-box text-6xl text-gray-300\'></i></div>'">
        <?php else: ?>
            <div class="w-full h-96 bg-gray-100 flex items-center justify-center">
                <i class="fas fa-box text-6xl text-gray-300"></i>
            </div>
        <?php endif; ?>
    </div>

    <!-- Informations du produit -->
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-2"><?= htmlspecialchars($product['name']) ?></h1>
        <p class="text-gray-600 text-sm mb-4">Catégorie : <?= htmlspecialchars($product['category_name'] ?? '') ?></p>
        
        <!-- Note moyenne -->
        <div class="flex items-center mb-4">
            <?php if ($averageRating['total'] > 0): ?>
                <div class="flex text-yellow-400">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star <?= $i <= round($averageRating['average']) ? '' : 'text-gray-300' ?>"></i>
                    <?php endfor; ?>
                </div>
                <span class="text-sm text-gray-600 ml-2">
                    (<?= $averageRating['total'] ?> avis)
                </span>
            <?php else: ?>
                <span class="text-sm text-gray-500">Aucun avis pour le moment</span>
            <?php endif; ?>
        </div>

        <p class="text-3xl font-bold text-blue-600 mb-4">
            <?= number_format($product['price'], 0, ',', ' ') ?> FCFA
        </p>

        <div class="mb-4">
            <span class="text-sm <?= $product['stock_quantity'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                <i class="fas <?= $product['stock_quantity'] > 0 ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                <?= $product['stock_quantity'] > 0 ? "En stock ({$product['stock_quantity']})" : 'Rupture de stock' ?>
            </span>
        </div>

        <div class="prose max-w-none mb-6">
            <p><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>
        </div>

        <?php if ($product['stock_quantity'] > 0): ?>
            <div class="flex items-center space-x-4">
                <div class="flex items-center border rounded-lg">
                    <button onclick="changeQuantity(-1)" class="px-3 py-2 hover:bg-gray-100">-</button>
                    <input type="number" id="quantity" value="1" min="1" max="<?= $product['stock_quantity'] ?>"
                           class="w-16 text-center border-x py-2 outline-none">
                    <button onclick="changeQuantity(1)" class="px-3 py-2 hover:bg-gray-100">+</button>
                </div>
                <button onclick="addToCart(<?= $product['id'] ?>)" 
                        class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-cart-plus"></i> Ajouter au panier
                </button>
                <button onclick="addToWishlist(<?= $product['id'] ?>)" 
                        class="p-3 border rounded-lg hover:bg-gray-50 transition">
                    <i class="fas fa-heart text-gray-400 hover:text-red-500"></i>
                </button>
            </div>
        <?php endif; ?>

        <div class="mt-6 pt-4 border-t">
            <p class="text-sm text-gray-500">
                <i class="fas fa-truck"></i> Livraison à partir de 1500 FCFA
            </p>
            <p class="text-sm text-gray-500">
                <i class="fas fa-credit-card"></i> Paiement sécurisé : Wave, Orange Money, Free Money
            </p>
        </div>
    </div>
</div>

<!-- Avis clients -->
<div class="mt-8 bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold mb-4">Avis clients</h2>
    
    <?php if (session_manager()->isLoggedIn() && !$hasReviewed): ?>
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="font-semibold mb-2">Donnez votre avis</h3>
            <form id="reviewForm" onsubmit="submitReview(event)">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Note</label>
                    <div class="flex space-x-2 text-2xl" id="starRating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star text-gray-300 cursor-pointer hover:text-yellow-400" 
                               data-value="<?= $i ?>" onclick="setRating(<?= $i ?>)"></i>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" id="rating" name="rating" value="5">
                </div>
                
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Commentaire</label>
                    <textarea name="comment" rows="3" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                              placeholder="Partagez votre expérience..."></textarea>
                </div>
                
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Publier l'avis
                </button>
            </form>
            <div id="reviewMessage" class="mt-2"></div>
        </div>
    <?php endif; ?>
    
    <div id="reviewsList" class="space-y-4">
        <?php foreach ($reviews as $review): ?>
            <div class="border-b pb-4">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="font-semibold"><?= htmlspecialchars($review['full_name']) ?></span>
                        <div class="text-yellow-400 text-sm">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= $review['rating'] ? '' : 'text-gray-300' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500"><?= date('d/m/Y', strtotime($review['created_at'])) ?></span>
                </div>
                <p class="mt-2 text-gray-700"><?= nl2br(htmlspecialchars($review['comment'] ?? '')) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
let currentRating = 5;

function setRating(value) {
    currentRating = value;
    document.getElementById('rating').value = value;
    
    document.querySelectorAll('#starRating .fa-star').forEach((star, index) => {
        if (index < value) {
            star.classList.remove('text-gray-300');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300');
        }
    });
}

function changeQuantity(delta) {
    const input = document.getElementById('quantity');
    let value = parseInt(input.value) + delta;
    if (value < 1) value = 1;
    if (value > <?= $product['stock_quantity'] ?>) value = <?= $product['stock_quantity'] ?>;
    input.value = value;
}

function submitReview(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    
    fetch('<?= APP_URL ?>/reviews', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const messageDiv = document.getElementById('reviewMessage');
        if (data.success) {
            messageDiv.innerHTML = `<div class="text-green-600">${data.message}</div>`;
            form.reset();
            setRating(5);
            location.reload();
        } else {
            messageDiv.innerHTML = `<div class="text-red-600">${data.message}</div>`;
        }
    });
}

function addToCart(productId) {
    const quantity = document.getElementById('quantity')?.value || 1;
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('csrf_token', '<?= $csrf_token ?? '' ?>');
    
    fetch('<?= APP_URL ?>/cart/add', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    });
}
</script>