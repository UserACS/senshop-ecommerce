<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">🚚 Tableau de bord - Livraisons</h1>

    <!-- Statistiques -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <p class="text-2xl font-bold text-blue-600"><?= $stats['total'] ?? 0 ?></p>
            <p class="text-sm text-gray-600">Total livraisons</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <p class="text-2xl font-bold text-green-600"><?= $stats['delivered'] ?? 0 ?></p>
            <p class="text-sm text-gray-600">Livrées</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <p class="text-2xl font-bold text-yellow-600"><?= $stats['in_transit'] ?? 0 ?></p>
            <p class="text-sm text-gray-600">En cours</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <p class="text-2xl font-bold text-red-600"><?= $stats['pending'] ?? 0 ?></p>
            <p class="text-sm text-gray-600">En attente</p>
        </div>
    </div>

    <!-- Livraisons du jour -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h2 class="text-lg font-bold">📦 Livraisons du jour</h2>
            <span class="text-sm text-gray-500"><?= date('d/m/Y') ?></span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">N° Commande</th>
                        <th class="px-4 py-3">Client</th>
                        <th class="px-4 py-3">Téléphone</th>
                        <th class="px-4 py-3">Adresse</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($deliveries ?? [] as $delivery): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-sm">#<?= htmlspecialchars($delivery['order_number']) ?></td>
                        <td class="px-4 py-3 font-medium"><?= htmlspecialchars($delivery['client_name'] ?? '') ?></td>
                        <td class="px-4 py-3"><?= htmlspecialchars($delivery['client_phone'] ?? '') ?></td>
                        <td class="px-4 py-3 text-sm max-w-xs truncate">
                            <?= htmlspecialchars(substr($delivery['shipping_address'] ?? '', 0, 50)) ?>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full 
                                <?php 
                                switch($delivery['delivery_status']) {
                                    case 'delivered': echo 'bg-green-100 text-green-800'; break;
                                    case 'in_transit': echo 'bg-blue-100 text-blue-800'; break;
                                    case 'picked_up': echo 'bg-purple-100 text-purple-800'; break;
                                    case 'assigned': echo 'bg-yellow-100 text-yellow-800'; break;
                                    default: echo 'bg-gray-100 text-gray-800';
                                }
                                ?>">
                                <?= htmlspecialchars($delivery['delivery_status'] ?? 'pending') ?>
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <?php if (in_array(session_manager()->getUserRole(), ['admin', 'advanced'])): ?>
                                <form method="POST" action="<?= APP_URL ?>/delivery/<?= $delivery['order_id'] ?>/assign" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                    <select name="delivery_person_id" onchange="this.form.submit()"
                                            class="text-xs border rounded px-1 py-0.5 focus:outline-none">
                                        <option value="">Assigner</option>
                                        <?php foreach ($deliveryPersons ?? [] as $person): ?>
                                            <?php if ($person['role'] === 'standard'): ?>
                                                <option value="<?= $person['id'] ?>">
                                                    <?= htmlspecialchars($person['full_name']) ?>
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            <?php endif; ?>
                            
                            <?php if (session_manager()->getUserRole() === 'standard' || in_array(session_manager()->getUserRole(), ['admin', 'advanced'])): ?>
                                <form method="POST" action="<?= APP_URL ?>/delivery/<?= $delivery['order_id'] ?>/status" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                    <select name="status" onchange="this.form.submit()"
                                            class="text-xs border rounded px-1 py-0.5 focus:outline-none">
                                        <option value="pending" <?= $delivery['delivery_status'] === 'pending' ? 'selected' : '' ?>>En attente</option>
                                        <option value="assigned" <?= $delivery['delivery_status'] === 'assigned' ? 'selected' : '' ?>>Assignée</option>
                                        <option value="picked_up" <?= $delivery['delivery_status'] === 'picked_up' ? 'selected' : '' ?>>Récupérée</option>
                                        <option value="in_transit" <?= $delivery['delivery_status'] === 'in_transit' ? 'selected' : '' ?>>En livraison</option>
                                        <option value="delivered" <?= $delivery['delivery_status'] === 'delivered' ? 'selected' : '' ?>>Livrée</option>
                                    </select>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($deliveries)): ?>
            <div class="p-12 text-center text-gray-500">
                <i class="fas fa-truck text-4xl mb-4 block"></i>
                <p>Aucune livraison programmée aujourd'hui</p>
            </div>
        <?php endif; ?>
    </div>
</div>