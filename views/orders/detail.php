<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">
            Commande #<?= htmlspecialchars($order['order_number'] ?? '') ?>
        </h1>
        <a href="<?= APP_URL ?>/orders" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Statut -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Statut de la commande</p>
                <p class="text-xl font-bold">
                    <span class="px-3 py-1 rounded-full text-sm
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
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Date</p>
                <p><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Informations de livraison -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-bold text-lg mb-4">📍 Adresse de livraison</h2>
            <p><?= nl2br(htmlspecialchars($order['shipping_address'] ?? '')) ?></p>
            <?php if ($order['delivery_notes']): ?>
                <p class="mt-2 text-sm text-gray-600">
                    <strong>Notes :</strong> <?= htmlspecialchars($order['delivery_notes']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Résumé -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-bold text-lg mb-4">📊 Résumé</h2>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Sous-total</span>
                    <span><?= number_format($order['total_amount'] + $order['discount_amount'] - $order['shipping_fee'], 0, ',', ' ') ?> FCFA</span>
                </div>
                <div class="flex justify-between">
                    <span>Livraison</span>
                    <span><?= number_format($order['shipping_fee'], 0, ',', ' ') ?> FCFA</span>
                </div>
                <?php if ($order['discount_amount'] > 0): ?>
                    <div class="flex justify-between text-green-600">
                        <span>Réduction</span>
                        <span>-<?= number_format($order['discount_amount'], 0, ',', ' ') ?> FCFA</span>
                    </div>
                <?php endif; ?>
                <?php if ($order['coupon_code']): ?>
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Code promo</span>
                        <span><?= htmlspecialchars($order['coupon_code']) ?></span>
                    </div>
                <?php endif; ?>
                <div class="border-t pt-2 mt-2">
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span class="text-blue-600"><?= number_format($order['total_amount'], 0, ',', ' ') ?> FCFA</span>
                    </div>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Paiement</span>
                    <span><?= htmlspecialchars($order['payment_method']) ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Statut paiement</span>
                    <span class="<?= $order['payment_status'] == 'paid' ? 'text-green-600' : 'text-red-600' ?>">
                        <?= htmlspecialchars($order['payment_status']) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits -->
    <div class="mt-6 bg-white rounded-lg shadow p-6">
        <h2 class="font-bold text-lg mb-4">📦 Produits commandés</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2">Produit</th>
                        <th class="px-4 py-2 text-center">Quantité</th>
                        <th class="px-4 py-2 text-right">Prix unitaire</th>
                        <th class="px-4 py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items ?? [] as $item): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                <?php if ($item['image_url']): ?>
                                    <img src="<?= product_image_url($item['image_url']) ?>" 
                                         class="w-12 h-12 object-cover rounded">
                                <?php endif; ?>
                                <span><?= htmlspecialchars($item['name']) ?></span>
                            </div>
                        </td>
                        <td class="px-4 py-2 text-center"><?= $item['quantity'] ?></td>
                        <td class="px-4 py-2 text-right"><?= number_format($item['unit_price'], 0, ',', ' ') ?> FCFA</td>
                        <td class="px-4 py-2 text-right font-bold"><?= number_format($item['total_price'], 0, ',', ' ') ?> FCFA</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>