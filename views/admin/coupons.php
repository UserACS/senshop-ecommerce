<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">🎫 Gestion des coupons</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Formulaire d'ajout -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Ajouter un coupon</h3>
        <form method="POST" action="<?= APP_URL ?>/admin/coupons">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Code</label>
                    <input type="text" name="code" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 uppercase">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Type</label>
                        <select name="discount_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="percentage">Pourcentage</option>
                            <option value="fixed">Montant fixe</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Valeur</label>
                        <input type="number" name="discount_value" required step="0.01"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Montant minimum</label>
                    <input type="number" name="min_order_amount" value="0" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Réduction maximale</label>
                    <input type="number" name="max_discount" step="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Date de début</label>
                        <input type="datetime-local" name="start_date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Date de fin</label>
                        <input type="datetime-local" name="end_date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Limite d'utilisation</label>
                    <input type="number" name="usage_limit"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus"></i> Ajouter le coupon
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des coupons -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Coupons existants</h3>
        
        <div class="space-y-3">
            <?php foreach ($coupons ?? [] as $coupon): ?>
            <div class="border rounded-lg p-4 hover:bg-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="font-mono font-bold text-blue-600"><?= htmlspecialchars($coupon['code']) ?></span>
                        <div class="text-sm mt-1">
                            <?php if ($coupon['discount_type'] === 'percentage'): ?>
                                <span class="text-green-600">-<?= $coupon['discount_value'] ?>%</span>
                            <?php else: ?>
                                <span class="text-green-600">-<?= number_format($coupon['discount_value'], 0, ',', ' ') ?> FCFA</span>
                            <?php endif; ?>
                            <?php if ($coupon['min_order_amount'] > 0): ?>
                                <span class="text-gray-400 text-xs">(min <?= number_format($coupon['min_order_amount'], 0, ',', ' ') ?> FCFA)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 text-xs rounded-full <?= $coupon['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= $coupon['is_active'] ? 'Actif' : 'Inactif' ?>
                        </span>
                        <span class="text-xs text-gray-500">
                            <?= $coupon['used_count'] ?? 0 ?> / <?= $coupon['usage_limit'] ?? '∞' ?>
                        </span>
                        <form method="POST" action="<?= APP_URL ?>/admin/coupons/<?= $coupon['id'] ?>" 
                              class="inline" onsubmit="return confirm('Supprimer ce coupon ?')">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <?php if ($coupon['end_date']): ?>
                    <div class="text-xs text-gray-400 mt-1">
                        Valide jusqu'au <?= date('d/m/Y', strtotime($coupon['end_date'])) ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination des coupons -->
        <?php if (($totalPages ?? 0) > 1): ?>
        <div class="mt-4 flex justify-center space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="px-3 py-1 border rounded hover:bg-gray-100 text-sm">Précédent</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" 
                   class="px-3 py-1 border rounded text-sm <?= $i == $page ? 'bg-blue-600 text-white' : 'hover:bg-gray-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>" class="px-3 py-1 border rounded hover:bg-gray-100 text-sm">Suivant</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>