<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Gestion des Catégories</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Formulaire -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Ajouter une catégorie</h3>
        <form method="POST" action="<?= APP_URL ?>/admin/categories">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="name">Nom</label>
                    <input type="text" id="name" name="name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="parent_id">Catégorie parente</label>
                    <select id="parent_id" name="parent_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Aucune (Catégorie principale)</option>
                        <?php foreach ($categories ?? [] as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-bold mb-2" for="description">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Ajouter la catégorie
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des catégories -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Liste des catégories</h3>
        <div class="space-y-2">
            <?php foreach ($categories ?? [] as $cat): ?>
                <div class="flex justify-between items-center p-3 border rounded-lg hover:bg-gray-50">
                    <div>
                        <span class="font-medium"><?= htmlspecialchars($cat['name']) ?></span>
                        <?php if ($cat['parent_id']): ?>
                            <span class="text-xs text-gray-500">- Sous-catégorie</span>
                        <?php endif; ?>
                        <span class="text-xs text-gray-500 ml-2">
                            (<?= $cat['product_count'] ?? 0 ?> produits)
                        </span>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="editCategory(<?= $cat['id'] ?>, '<?= addslashes($cat['name']) ?>')"
                                class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="<?= APP_URL ?>/admin/categories/<?= $cat['id'] ?>" 
                              class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function editCategory(id, name) {
    const newName = prompt('Modifier le nom de la catégorie :', name);
    if (newName && newName !== name) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/senshop/admin/categories/${id}`;
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = 'csrf_token';
        csrf.value = '<?= $csrf_token ?? '' ?>';
        
        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'PUT';
        
        const nameInput = document.createElement('input');
        nameInput.type = 'hidden';
        nameInput.name = 'name';
        nameInput.value = newName;
        
        form.appendChild(csrf);
        form.appendChild(method);
        form.appendChild(nameInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>