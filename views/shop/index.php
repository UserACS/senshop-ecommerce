<?php
/**
 * Fichier: views/shop/index.php
 * Page d'accueil de la boutique
 * CORRIGÉ: préfixe APP_URL . '/public' pour les chemins d'images
 */
?>

<!-- Section Hero -->
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg p-8 mb-8">
    <div class="max-w-2xl">
        <h1 class="text-4xl font-bold mb-4"><?= APP_NAME ?></h1>
        <p class="text-xl mb-6">Découvrez notre sélection de produits de qualité au meilleur prix</p>
        <a href="#products" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Voir les produits
        </a>
    </div>
</div>

<!-- Produits populaires -->
<?php if (!empty($popularProducts)): ?>
<div class="mb-8">
    <h2 class="text-2xl font-bold mb-4">⭐ Produits populaires</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach ($popularProducts as $product): ?>
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
            <a href="<?= APP_URL ?>/product/<?= $product['id'] ?>">
                <?php if (!empty($product['image_url'])): ?>
                    <img src="<?= product_image_url($product['image_url']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         class="w-full h-48 object-cover rounded-t-lg"
                         onerror="this.parentNode.innerHTML='<div class=\'w-full h-48 bg-gray-200 rounded-t-lg flex items-center justify-center\'><i class=\'fas fa-box text-4xl text-gray-400\'></i></div>'">
                <?php else: ?>
                    <div class="w-full h-48 bg-gray-200 rounded-t-lg flex items-center justify-center">
                        <i class="fas fa-box text-4xl text-gray-400"></i>
                    </div>
                <?php endif; ?>
                <div class="p-4">
                    <h3 class="font-semibold text-sm truncate"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="text-blue-600 font-bold mt-1"><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</p>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Liste des produits -->
<div id="products" class="bg-white rounded-lg shadow p-6">
    <div class="flex flex-wrap justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Tous les produits</h2>
        
        <!-- Filtres -->
        <form method="GET" action="<?= APP_URL ?>/shop" class="flex flex-wrap gap-2">
            <input type="text" name="search" placeholder="Rechercher..." 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
            
            <select name="category" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories ?? [] as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($_GET['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?> (<?= $cat['product_count'] ?? 0 ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            
            <input type="number" name="min_price" placeholder="Prix min" 
                   value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm w-24">
            
            <input type="number" name="max_price" placeholder="Prix max"
                   value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm w-24">
            
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                <i class="fas fa-search"></i> Filtrer
            </button>
            
            <a href="<?= APP_URL ?>/shop" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition text-sm">
                <i class="fas fa-times"></i> Réinitialiser
            </a>
        </form>
    </div>

    <!-- Grille des produits -->
    <?php if (empty($products)): ?>
        <div class="text-center py-12">
            <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Aucun produit trouvé</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php foreach ($products as $product): ?>
            <div class="bg-white border rounded-lg hover:shadow-lg transition group">
                <a href="<?= APP_URL ?>/product/<?= $product['id'] ?>">
                    <div class="relative">
                        <?php if (!empty($product['image_url'])): ?>
                            <img src="<?= product_image_url($product['image_url']) ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 class="w-full h-48 object-cover rounded-t-lg"
                                 onerror="this.parentNode.innerHTML='<div class=\'w-full h-48 bg-gray-100 rounded-t-lg flex items-center justify-center\'><i class=\'fas fa-box text-4xl text-gray-300\'></i></div>'">
                        <?php else: ?>
                            <div class="w-full h-48 bg-gray-100 rounded-t-lg flex items-center justify-center">
                                <i class="fas fa-box text-4xl text-gray-300"></i>
                            </div>
                        <?php endif; ?>
                        <?php if ($product['stock_quantity'] <= 0): ?>
                            <div class="absolute top-2 right-2 bg-red-600 text-white px-2 py-1 text-xs rounded">
                                Rupture de stock
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-sm truncate"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="text-xs text-gray-500 mb-1"><?= htmlspecialchars($product['category_name'] ?? '') ?></p>
                        <p class="text-blue-600 font-bold"><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</p>
                        
                        <?php if ($product['stock_quantity'] > 0): ?>
                            <button onclick="addToCart(<?= $product['id'] ?>)" 
                                    class="mt-2 w-full bg-blue-600 text-white text-sm py-1 rounded hover:bg-blue-700 transition">
                                <i class="fas fa-cart-plus"></i> Ajouter
                            </button>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="mt-6 flex justify-between items-center border-t pt-4">
            <p class="text-sm text-gray-600">
                Produits <?= ($page - 1) * ITEMS_PER_PAGE + 1 ?> à <?= min($page * ITEMS_PER_PAGE, $total) ?> sur <?= $total ?>
            </p>
            <div class="flex space-x-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" 
                       class="px-3 py-1 border rounded hover:bg-gray-100">Précédent</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= min($totalPages, 5); $i++): ?>
                    <a href="?page=<?= $i ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" 
                       class="px-3 py-1 border rounded <?= $i == $page ? 'bg-blue-600 text-white' : 'hover:bg-gray-100' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" 
                       class="px-3 py-1 border rounded hover:bg-gray-100">Suivant</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>