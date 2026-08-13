<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">📋 Journal d'audit</h2>
</div>

<!-- Filtres -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="<?= APP_URL ?>/admin/audit" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <input type="text" name="action" placeholder="Action..." 
                   value="<?= htmlspecialchars($_GET['action'] ?? '') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <input type="date" name="date_from" 
                   value="<?= htmlspecialchars($_GET['date_from'] ?? '') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <input type="date" name="date_to" 
                   value="<?= htmlspecialchars($_GET['date_to'] ?? '') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <button type="submit" class="w-full bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900">
                <i class="fas fa-search"></i> Filtrer
            </button>
        </div>
    </form>
</div>

<!-- Liste des logs -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Utilisateur</th>
                    <th class="px-4 py-3">Action</th>
                    <th class="px-4 py-3">Entité</th>
                    <th class="px-4 py-3">Détails</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs ?? [] as $log): ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm"><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
                    <td class="px-4 py-3">
                        <div class="font-medium"><?= htmlspecialchars($log['full_name'] ?? 'Système') ?></div>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($log['email'] ?? '') ?></div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full 
                            <?php 
                            if (strpos($log['action'], 'LOGIN') !== false) echo 'bg-green-100 text-green-800';
                            elseif (strpos($log['action'], 'DELETE') !== false || strpos($log['action'], 'DELETED') !== false) echo 'bg-red-100 text-red-800';
                            elseif (strpos($log['action'], 'CREATE') !== false || strpos($log['action'], 'CREATED') !== false) echo 'bg-blue-100 text-blue-800';
                            elseif (strpos($log['action'], 'UPDATE') !== false || strpos($log['action'], 'UPDATED') !== false) echo 'bg-yellow-100 text-yellow-800';
                            else echo 'bg-gray-100 text-gray-800';
                            ?>">
                            <?= htmlspecialchars($log['action']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <?= htmlspecialchars($log['entity_type']) ?>
                        <?php if ($log['entity_id']): ?>
                            <span class="text-gray-400">#<?= $log['entity_id'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <?php if ($log['details']): ?>
                            <button onclick="showDetails(<?= htmlspecialchars($log['details']) ?>)" 
                                    class="text-blue-600 hover:underline text-xs">
                                <i class="fas fa-eye"></i> Voir
                            </button>
                        <?php else: ?>
                            <span class="text-gray-400 text-xs">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-xs font-mono"><?= htmlspecialchars($log['ip_address'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if (($totalPages ?? 0) > 1): ?>
    <div class="px-4 py-3 border-t flex justify-between items-center">
        <p class="text-sm text-gray-600">Total : <?= $total ?? 0 ?> entrées</p>
        <div class="flex space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" 
                   class="px-3 py-1 border rounded hover:bg-gray-100">Précédent</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" 
                   class="px-3 py-1 border rounded <?= $i == $page ? 'bg-blue-600 text-white' : 'hover:bg-gray-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>" 
                   class="px-3 py-1 border rounded hover:bg-gray-100">Suivant</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function showDetails(details) {
    alert(JSON.stringify(details, null, 2));
}
</script>