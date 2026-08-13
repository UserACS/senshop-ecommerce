<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="<?= APP_URL ?>/admin" class="text-xl font-bold text-blue-600">
                        <i class="fas fa-store"></i> <?= APP_NAME ?>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">
                        <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>
                    </span>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                        <?= htmlspecialchars($_SESSION['user_role'] ?? '') ?>
                    </span>
                    <a href="<?= APP_URL ?>/logout" class="text-sm text-red-600 hover:text-red-800">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen p-4">
            <ul class="space-y-2">
                <li>
                    <a href="<?= APP_URL ?>/admin" class="block px-4 py-2 rounded hover:bg-blue-50">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/admin/products" class="block px-4 py-2 rounded hover:bg-blue-50">
                        <i class="fas fa-box"></i> Produits
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/admin/categories" class="block px-4 py-2 rounded hover:bg-blue-50">
                        <i class="fas fa-tags"></i> Catégories
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/admin/orders" class="block px-4 py-2 rounded hover:bg-blue-50">
                        <i class="fas fa-shopping-cart"></i> Commandes
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/admin/users" class="block px-4 py-2 rounded hover:bg-blue-50">
                        <i class="fas fa-users"></i> Utilisateurs
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/admin/coupons" class="block px-4 py-2 rounded hover:bg-blue-50">
                        <i class="fas fa-ticket"></i> Coupons
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/admin/audit" class="block px-4 py-2 rounded hover:bg-blue-50">
                        <i class="fas fa-history"></i> Audit
                    </a>
                </li>
            </ul>
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-6">
            <?= $content ?? '' ?>
        </div>
    </div>
</body>
</html>