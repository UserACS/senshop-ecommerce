<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Gestion des Commandes</h2>
    <a href="<?= APP_URL ?>/admin/export/orders?format=csv" 
       class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
        <i class="fas fa-file-export"></i> Exporter CSV
    </a>
</div>

<!-- Statistiques rapides -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <p class="text-2xl font-bold text-blue-600"><?= $stats['total_orders'] ?? 0 ?></p>
        <p class="text-sm text-gray-600">Total</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <p class="text-2xl font-bold text-yellow-600"><?= $stats['pending_orders'] ?? 0 ?></p>
        <p class="text-sm text-gray-600">En attente</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <p class="text-2xl font-bold text-blue-600"><?= $stats['processing_orders'] ?? 0 ?></p>
        <p class="text-sm text-gray-600">En cours</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <p class="text-2xl font-bold text-purple-600"><?= $stats['shipped_orders'] ?? 0 ?></p>
        <p class="text-sm text-gray-600">Expédiées</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <p class="text-2xl font-bold text-green-600"><?= $stats['delivered_orders'] ?? 0 ?></p>
        <p class="text-sm text-gray-600">Livrées</p>
    </div>
</div>

<!-- Filtres -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="<?= APP_URL ?>/admin/orders" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <input type="text" name="search" placeholder="Rechercher..." 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">Tous les statuts</option>
                <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>En attente</option>
                <option value="processing" <?= ($_GET['status'] ?? '') == 'processing' ? 'selected' : '' ?>>En cours</option>
                <option value="shipped" <?= ($_GET['status'] ?? '') == 'shipped' ? 'selected' : '' ?>>Expédiée</option>
                <option value="delivered" <?= ($_GET['status'] ?? '') == 'delivered' ? 'selected' : '' ?>>Livrée</option>
                <option value="cancelled" <?= ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : '' ?>>Annulée</option>
            </select>
        </div>
        <div>
            <button type="submit" class="w-full bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900">
                <i class="fas fa-search"></i> Filtrer
            </button>
        </div>
    </form>
</div>

<!-- Liste des commandes -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3">N° Commande</th>
                    <th class="px-4 py-3">Client</th>
                    <th class="px-4 py-3">Montant</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Paiement</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders ?? [] as $order): ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-sm">#<?= htmlspecialchars($order['order_number']) ?></td>
                    <td class="px-4 py-3">
                        <div class="font-medium"><?= htmlspecialchars($order['full_name']) ?></div>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($order['email']) ?></div>
                    </td>
                    <td class="px-4 py-3 font-bold"><?= number_format($order['total_amount'], 0, ',', ' ') ?> FCFA</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full 
                            <?php 
                            switch($order['status']) {
                                case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                case 'processing': echo 'bg-blue-100 text-blue-800'; break;
                                case 'shipped': echo 'bg-purple-100 text-purple-800'; break;
                                case 'delivered': echo 'bg-green-100 text-green-800'; break;
                                case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                default: echo 'bg-gray-100 text-gray-800';
                            }
                            ?>">
                            <?= htmlspecialchars($order['status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full <?= $order['payment_status'] == 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= htmlspecialchars($order['payment_status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                    <td class="px-4 py-3">
                        <a href="<?= APP_URL ?>/admin/orders/<?= $order['id'] ?>" 
                           class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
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