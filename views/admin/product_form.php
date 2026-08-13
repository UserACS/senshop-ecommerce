<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">
            <?= isset($product) ? 'Modifier le produit' : 'Nouveau produit' ?>
        </h2>
        <a href="<?= APP_URL ?>/admin/products" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['errors'])): ?>
        <?php foreach ($_SESSION['errors'] as $error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endforeach; unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-lg shadow">
        <form method="POST" enctype="multipart/form-data" 
              action="<?= isset($product) ? '/senshop/admin/products/'.$product['id'] : '/senshop/admin/products' ?>">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            <?php if (isset($product)): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="name">
                        Nom du produit
                    </label>
                    <input type="text" id="name" name="name" required
                           value="<?= htmlspecialchars($product['name'] ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="category_id">
                        Catégorie
                    </label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Sélectionner une catégorie</option>
                        <?php foreach ($categories ?? [] as $cat): ?>
                            <option value="<?= $cat['id'] ?>" 
                                    <?= (($product['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="price">
                        Prix (FCFA)
                    </label>
                    <input type="number" id="price" name="price" required step="0.01" min="0"
                           value="<?= htmlspecialchars($product['price'] ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="stock_quantity">
                        Quantité en stock
                    </label>
                    <input type="number" id="stock_quantity" name="stock_quantity" required min="0"
                           value="<?= htmlspecialchars($product['stock_quantity'] ?? 0) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-bold mb-2" for="description">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="image">
                        Image du produit
                    </label>
                    <?php if (isset($product) && $product['image_url']): ?>
                        <div class="mb-2">
                            <img src="<?= product_image_url($product['image_url']) ?>" 
                                 class="w-32 h-32 object-cover rounded">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Formats: JPG, PNG, GIF, WebP (max 2MB)</p>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="is_active">
                        Statut
                    </label>
                    <select id="is_active" name="is_active"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="1" <?= (($product['is_active'] ?? 1) == 1) ? 'selected' : '' ?>>Actif</option>
                        <option value="0" <?= (($product['is_active'] ?? 1) == 0) ? 'selected' : '' ?>>Inactif</option>
                    </select>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-4">
                <a href="<?= APP_URL ?>/admin/products" 
                   class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <?= isset($product) ? 'Mettre à jour' : 'Créer le produit' ?>
                </button>
            </div>
        </form>
    </div>
</div>