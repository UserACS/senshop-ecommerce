<?php
/**
 * Vue: views/home/index.php
 * Page d'accueil de la boutique
 * CRÉÉ: fichier manquant dans le projet original
 */
?>

<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-xl p-10 mb-10 text-center">
    <h1 class="text-4xl font-bold mb-4">
        <i class="fas fa-store mr-2"></i> Bienvenue sur <?= APP_NAME ?>
    </h1>
    <p class="text-xl mb-6">La boutique en ligne de référence au Sénégal</p>
    <a href="<?= APP_URL ?>/shop"
       class="bg-white text-blue-600 font-bold px-8 py-3 rounded-lg hover:bg-gray-100 transition text-lg">
        Découvrir la boutique
    </a>
</div>

<!-- Messages flash -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        <?= htmlspecialchars($_SESSION['success']) ?>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<!-- Catégories -->
<?php if (!empty($categories)): ?>
<section class="mb-10">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Nos catégories</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <?php foreach ($categories as $category): ?>
            <a href="<?= APP_URL ?>/category/<?= $category['id'] ?>"
               class="bg-white rounded-lg shadow p-4 text-center hover:shadow-md transition">
                <div class="text-3xl mb-2">🛍️</div>
                <div class="font-medium text-gray-700"><?= htmlspecialchars($category['name']) ?></div>
                <?php if (isset($category['product_count'])): ?>
                    <div class="text-xs text-gray-500 mt-1"><?= $category['product_count'] ?> produits</div>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Produits populaires -->
<?php if (!empty($popularProducts)): ?>
<section class="mb-10">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Produits populaires</h2>
        <a href="<?= APP_URL ?>/shop" class="text-blue-600 hover:underline">Voir tout →</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($popularProducts as $product): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-md transition">
                <div class="bg-gray-100 h-40 flex items-center justify-center">
                    <?php if (!empty($product['image_url'])): ?>
                        <img src="<?= product_image_url($product['image_url']) ?>"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             class="h-full w-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-image text-4xl text-gray-300"></i>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h3 class="font-medium text-gray-800 truncate"><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="mt-2 flex justify-between items-center">
                        <span class="text-blue-600 font-bold">
                            <?= number_format($product['price'], 0, ',', ' ') ?> FCFA
                        </span>
                        <a href="<?= APP_URL ?>/product/<?= $product['id'] ?>"
                           class="text-sm bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                            Voir
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Nouveaux produits -->
<?php if (!empty($newProducts)): ?>
<section class="mb-10">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Nouveautés</h2>
        <a href="<?= APP_URL ?>/shop" class="text-blue-600 hover:underline">Voir tout →</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($newProducts as $product): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-md transition">
                <div class="bg-gray-100 h-40 flex items-center justify-center relative">
                    <span class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">Nouveau</span>
                    <?php if (!empty($product['image_url'])): ?>
                        <img src="<?= product_image_url($product['image_url']) ?>"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             class="h-full w-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-image text-4xl text-gray-300"></i>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h3 class="font-medium text-gray-800 truncate"><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="mt-2 flex justify-between items-center">
                        <span class="text-blue-600 font-bold">
                            <?= number_format($product['price'], 0, ',', ' ') ?> FCFA
                        </span>
                        <a href="<?= APP_URL ?>/product/<?= $product['id'] ?>"
                           class="text-sm bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                            Voir
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Avantages -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <i class="fas fa-truck text-3xl text-blue-600 mb-3"></i>
        <h3 class="font-bold text-gray-800 mb-2">Livraison rapide</h3>
        <p class="text-gray-600 text-sm">Livraison en 24-48h dans tout le Sénégal</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <i class="fas fa-mobile-alt text-3xl text-blue-600 mb-3"></i>
        <h3 class="font-bold text-gray-800 mb-2">Paiement Mobile Money</h3>
        <p class="text-gray-600 text-sm">Wave, Orange Money, Free Money acceptés</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <i class="fas fa-shield-alt text-3xl text-blue-600 mb-3"></i>
        <h3 class="font-bold text-gray-800 mb-2">Achats sécurisés</h3>
        <p class="text-gray-600 text-sm">Transactions 100% sécurisées et garanties</p>
    </div>
</section>
