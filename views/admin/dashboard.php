<?php 
// Inclure le layout admin
extract($data ?? []);
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold">Dashboard</h2>
    <p class="text-gray-600">Bienvenue dans l'administration de <?= APP_NAME ?></p>
</div>

<!-- Statistiques -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Chiffre d'affaires</p>
                <p class="text-2xl font-bold"><?= number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') ?> FCFA</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-money-bill-wave text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Commandes</p>
                <p class="text-2xl font-bold"><?= $stats['total_orders'] ?? 0 ?></p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-shopping-cart text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Clients</p>
                <p class="text-2xl font-bold"><?= $stats['total_users'] ?? 0 ?></p>
            </div>
            <div class="p-3 bg-purple-100 rounded-full">
                <i class="fas fa-users text-purple-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Panier moyen</p>
                <p class="text-2xl font-bold"><?= number_format($stats['avg_order_value'] ?? 0, 0, ',', ' ') ?> FCFA</p>
            </div>
            <div class="p-3 bg-orange-100 rounded-full">
                <i class="fas fa-chart-line text-orange-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Ventes mensuelles</h3>
        <canvas id="salesChart"></canvas>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Top produits</h3>
        <canvas id="topProductsChart"></canvas>
    </div>
</div>

<!-- Commandes récentes -->
<div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">Commandes récentes</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Client</th>
                    <th class="px-4 py-2">Montant</th>
                    <th class="px-4 py-2">Statut</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders ?? [] as $order): ?>
                <tr class="border-t">
                    <td class="px-4 py-2">#<?= htmlspecialchars($order['order_number']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($order['full_name']) ?></td>
                    <td class="px-4 py-2"><?= number_format($order['total_amount'], 0, ',', ' ') ?> FCFA</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs rounded-full 
                            <?php 
                            switch($order['status']) {
                                case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                case 'processing': echo 'bg-blue-100 text-blue-800'; break;
                                case 'shipped': echo 'bg-purple-100 text-purple-800'; break;
                                case 'delivered': echo 'bg-green-100 text-green-800'; break;
                                default: echo 'bg-gray-100 text-gray-800';
                            }
                            ?>">
                            <?= htmlspecialchars($order['status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-2"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                    <td class="px-4 py-2">
                        <a href="<?= APP_URL ?>/admin/orders/<?= $order['id'] ?>" 
                           class="text-blue-600 hover:underline text-sm">Voir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Graphique des ventes mensuelles
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_keys($monthlySales ?? [])) ?>,
        datasets: [{
            label: 'Ventes (FCFA)',
            data: <?= json_encode(array_values($monthlySales ?? [])) ?>,
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Graphique des top produits
const ctx2 = document.getElementById('topProductsChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($topProducts ?? [])) ?>,
        datasets: [{
            label: 'Ventes',
            data: <?= json_encode(array_values($topProducts ?? [])) ?>,
            backgroundColor: 'rgba(59, 130, 246, 0.8)'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>