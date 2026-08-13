<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">📦 Historique des commandes</h1>

    <?php if (empty($orders)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Vous n'avez pas encore de commandes</p>
            <a href="<?= APP_URL ?>/shop" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Commencer vos achats
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <?php foreach ($orders as $order): ?>
            <div class="border-b last:border-b-0 p-6 hover:bg-gray-50">
                <div class="flex flex-wrap justify-between items-start gap-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-sm bg-gray-100 px-3 py-1 rounded">
                                #<?= htmlspecialchars($order['order_number']) ?>
                            </span>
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
                        </div>
                        <p class="text-sm text-gray-500 mt-1">
                            <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-blue-600"><?= number_format($order['total_amount'], 0, ',', ' ') ?> FCFA</p>
                        <a href="<?= APP_URL ?>/orders/<?= $order['id'] ?>" 
                           class="text-blue-600 hover:underline text-sm">
                            Voir les détails
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="mt-6 flex justify-center space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="px-3 py-1 border rounded hover:bg-gray-100">Précédent</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" 
                   class="px-3 py-1 border rounded <?= $i == $page ? 'bg-blue-600 text-white' : 'hover:bg-gray-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>" class="px-3 py-1 border rounded hover:bg-gray-100">Suivant</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>