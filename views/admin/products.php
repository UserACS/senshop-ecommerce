<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Gestion des Produits</h2>
    <a href="<?= APP_URL ?>/admin/products/create" 
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus"></i> Nouveau produit
    </a>
</div>

<!-- Filtres et recherche -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="<?= APP_URL ?>/admin/products" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <input type="text" name="search" placeholder="Rechercher..." 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories ?? [] as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($_GET['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <input type="number" name="min_price" placeholder="Prix min" 
                   value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <input type="number" name="max_price" placeholder="Prix max"
                   value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <button type="submit" class="w-full bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900">
                <i class="fas fa-search"></i> Filtrer
            </button>
        </div>
    </form>
</div>

<!-- Liste des produits -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3">Image</th>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Catégorie</th>
                    <th class="px-4 py-3">Prix</th>
                    <th class="px-4 py-3">Stock</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products ?? [] as $product): ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <?php if ($product['image_url']): ?>
                            <img src="<?= product_image_url($product['image_url']) ?>" 
                                 class="w-12 h-12 object-cover rounded">
                        <?php else: ?>
                            <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-box text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3"><?= htmlspecialchars($product['name']) ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($product['category_name'] ?? '') ?></td>
                    <td class="px-4 py-3"><?= number_format($product['price'], 0, ',', ' ') ?> FCFA</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full <?= $product['stock_quantity'] > 10 ? 'bg-green-100 text-green-800' : ($product['stock_quantity'] > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                            <?= $product['stock_quantity'] ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full <?= $product['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= $product['is_active'] ? 'Actif' : 'Inactif' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex space-x-2">
                            <a href="<?= APP_URL ?>/admin/products/<?= $product['id'] ?>/edit" 
                               class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="<?= APP_URL ?>/admin/products/<?= $product['id'] ?>/delete" 
                                  class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if (($totalPages ?? 0) > 1): ?>
    <div class="px-4 py-3 border-t flex justify-between items-center">
        <p class="text-sm text-gray-600">
            Affichage de <?= ($page - 1) * ITEMS_PER_PAGE + 1 ?> à <?= min($page * ITEMS_PER_PAGE, $total ?? 0) ?> 
            sur <?= $total ?? 0 ?>
        </p>
        <div class="flex space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&<?= http_build_query($_GET) ?>" 
                   class="px-3 py-1 border rounded hover:bg-gray-100">Précédent</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&<?= http_build_query($_GET) ?>" 
                   class="px-3 py-1 border rounded <?= $i == $page ? 'bg-blue-600 text-white' : 'hover:bg-gray-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>&<?= http_build_query($_GET) ?>" 
                   class="px-3 py-1 border rounded hover:bg-gray-100">Suivant</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>