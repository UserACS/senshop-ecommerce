<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">👤 Mon profil</h1>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Informations personnelles -->
        <div class="md:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="font-bold text-lg mb-4">Mes informations</h2>
            
            <form method="POST" action="<?= APP_URL ?>/profile/update">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nom complet</label>
                        <input type="text" name="full_name" required
                               value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" required
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Téléphone</label>
                        <input type="tel" name="phone"
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <hr>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Nouveau mot de passe</label>
                        <input type="password" name="password" 
                               placeholder="Laissez vide pour conserver l'actuel"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirm"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    
                    <button type="submit" 
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>

        <!-- Points de fidélité -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-bold text-lg mb-4">⭐ Points de fidélité</h2>
            
            <div class="text-center">
                <p class="text-4xl font-bold text-blue-600"><?= $user['points'] ?? 0 ?></p>
                <p class="text-sm text-gray-500">points</p>
            </div>
            
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                <p class="text-sm text-gray-700">
                    <i class="fas fa-info-circle text-blue-600"></i> 
                    Gagnez 1 point pour 1000 FCFA d'achat
                </p>
            </div>
            
            <?php if (!empty($pointsHistory)): ?>
                <div class="mt-4">
                    <h3 class="font-medium text-sm mb-2">Historique</h3>
                    <div class="space-y-1 max-h-40 overflow-y-auto">
                        <?php foreach (array_slice($pointsHistory, 0, 5) as $point): ?>
                            <div class="flex justify-between text-sm border-b py-1">
                                <span class="text-gray-600"><?= htmlspecialchars($point['source']) ?></span>
                                <span class="font-medium text-green-600">+<?= $point['points'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>