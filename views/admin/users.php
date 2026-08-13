<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">👥 Gestion des utilisateurs</h2>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3">Rôle</th>
                    <th class="px-4 py-3">Points</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users ?? [] as $user): ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium"><?= htmlspecialchars($user['full_name']) ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($user['email']) ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                    <td class="px-4 py-3">
                        <?php if (session_manager()->getUserRole() === 'admin'): ?>
                            <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>/role" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                <select name="role" onchange="this.form.submit()" 
                                        class="text-sm border rounded px-2 py-1 focus:outline-none focus:border-blue-500">
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="advanced" <?= $user['role'] === 'advanced' ? 'selected' : '' ?>>Avancé</option>
                                    <option value="standard" <?= $user['role'] === 'standard' ? 'selected' : '' ?>>Standard</option>
                                </select>
                            </form>
                        <?php else: ?>
                            <span class="px-2 py-1 text-xs rounded-full 
                                <?php 
                                switch($user['role']) {
                                    case 'admin': echo 'bg-red-100 text-red-800'; break;
                                    case 'advanced': echo 'bg-blue-100 text-blue-800'; break;
                                    default: echo 'bg-gray-100 text-gray-800';
                                }
                                ?>">
                                <?= htmlspecialchars($user['role']) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 font-bold text-blue-600"><?= $user['points'] ?? 0 ?></td>
                    <td class="px-4 py-3 text-sm"><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                    <td class="px-4 py-3">
                        <?php if (session_manager()->getUserRole() === 'admin' && $user['id'] != session_manager()->getUserId()): ?>
                            <form method="POST" action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>" 
                                  class="inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if (($totalPages ?? 0) > 1): ?>
    <div class="px-4 py-3 border-t flex justify-between items-center">
        <p class="text-sm text-gray-600">Total : <?= $total ?? 0 ?> utilisateurs</p>
        <div class="flex space-x-2">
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
    </div>
    <?php endif; ?>
</div>