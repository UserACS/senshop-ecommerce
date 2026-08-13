<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">
            Commande #<?= htmlspecialchars($order['order_number'] ?? '') ?>
        </h2>
        <a href="<?= APP_URL ?>/admin/orders" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Informations client -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-4">Informations client</h3>
            <div class="space-y-2">
                <p><strong>Nom :</strong> <?= htmlspecialchars($order['full_name'] ?? '') ?></p>
                <p><strong>Email :</strong> <?= htmlspecialchars($order['email'] ?? '') ?></p>
                <p><strong>Téléphone :</strong> <?= htmlspecialchars($order['phone'] ?? '') ?></p>
            </div>
        </div>

        <!-- Informations commande -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-4">Détails commande</h3>
            <div class="space-y-2">
                <p><strong>Date :</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'] ?? '')) ?></p>
                <p><strong>Méthode paiement :</strong> <?= htmlspecialchars($order['payment_method'] ?? '') ?></p>
                <p><strong>Statut paiement :</strong> 
                    <span class="px-2 py-1 text-xs rounded-full <?= ($order['payment_status'] ?? '') == 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                        <?= htmlspecialchars($order['payment_status'] ?? '') ?>
                    </span>
                </p>
                <p><strong>Frais livraison :</strong> <?= number_format($order['shipping_fee'] ?? 0, 0, ',', ' ') ?> FCFA</p>
            </div>
        </div>

        <!-- Mise à jour statut -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold text-lg mb-4">Statut</h3>
            <form method="POST" action="<?= APP_URL ?>/admin/orders/<?= $order['id'] ?>/status">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                <div class="space-y-4">
                    <select name="status" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="pending" <?= ($order['status'] ?? '') == 'pending' ? 'selected' : '' ?>>En attente</option>
                        <option value="processing" <?= ($order['status'] ?? '') == 'processing' ? 'selected' : '' ?>>En cours</option>
                        <option value="shipped" <?= ($order['status'] ?? '') == 'shipped' ? 'selected' : '' ?>>Expédiée</option>
                        <option value="delivered" <?= ($order['status'] ?? '') == 'delivered' ? 'selected' : '' ?>>Livrée</option>
                        <option value="cancelled" <?= ($order['status'] ?? '') == 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                    </select>
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Mettre à jour
                    </button>
                </div>
            </form>
            <div class="mt-4 flex space-x-2">
                <a href="<?= APP_URL ?>/admin/export/orders?format=pdf&id=<?= $order['id'] ?>" 
                   class="flex-1 bg-red-600 text-white text-center px-4 py-2 rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
                <a href="<?= APP_URL ?>/admin/export/orders?format=pdf&id=<?= $order['id'] ?>&type=delivery" 
                   class="flex-1 bg-blue-600 text-white text-center px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-truck"></i> Bon livraison
                </a>
            </div>
        </div>
    </div>

    <!-- Produits -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <h3 class="font-semibold text-lg mb-4">Produits commandés</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2">Produit</th>
                        <th class="px-4 py-2">Prix unitaire</th>
                        <th class="px-4 py-2">Quantité</th>
                        <th class="px-4 py-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items ?? [] as $item): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2">
                            <div class="flex items-center space-x-3">
                                <?php if ($item['image_url']): ?>
                                    <img src="<?= product_image_url($item['image_url']) ?>" 
                                         class="w-12 h-12 object-cover rounded">
                                <?php endif; ?>
                                <span><?= htmlspecialchars($item['name']) ?></span>
                            </div>
                        </td>
                        <td class="px-4 py-2"><?= number_format($item['unit_price'], 0, ',', ' ') ?> FCFA</td>
                        <td class="px-4 py-2"><?= $item['quantity'] ?></td>
                        <td class="px-4 py-2 font-bold"><?= number_format($item['total_price'], 0, ',', ' ') ?> FCFA</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-gray-50 font-bold">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right">Total</td>
                        <td class="px-4 py-3"><?= number_format($order['total_amount'] ?? 0, 0, ',', ' ') ?> FCFA</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Adresse de livraison -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <h3 class="font-semibold text-lg mb-4">Adresse de livraison</h3>
        <p class="text-gray-700"><?= nl2br(htmlspecialchars($order['shipping_address'] ?? '')) ?></p>
        <?php if ($order['delivery_notes'] ?? ''): ?>
            <div class="mt-2">
                <h4 class="font-medium">Notes :</h4>
                <p class="text-gray-600"><?= nl2br(htmlspecialchars($order['delivery_notes'])) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>