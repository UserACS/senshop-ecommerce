<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - <?= $page_title ?? 'Boutique' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow">
        <nav class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="<?= APP_URL ?>/" class="text-2xl font-bold text-blue-600">
                <i class="fas fa-store"></i> <?= APP_NAME ?>
            </a>
            
            <div class="flex items-center space-x-6">
                <a href="<?= APP_URL ?>/shop" class="text-gray-700 hover:text-blue-600">
                    <i class="fas fa-store"></i> Boutique
                </a>
                
                <?php if (session_manager()->isLoggedIn()): ?>
                    <a href="<?= APP_URL ?>/orders" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-box"></i> Commandes
                    </a>
                    <a href="<?= APP_URL ?>/profile" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
                    </a>
                    <?php if (in_array($_SESSION['user_role'] ?? '', ['admin', 'advanced'])): ?>
                        <a href="<?= APP_URL ?>/admin" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-cog"></i> Admin
                        </a>
                    <?php endif; ?>
                    <a href="<?= APP_URL ?>/logout" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/login" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-sign-in-alt"></i> Connexion
                    </a>
                    <a href="<?= APP_URL ?>/register" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        S'inscrire
                    </a>
                <?php endif; ?>
                
                <a href="<?= APP_URL ?>/cart" class="relative text-gray-700 hover:text-blue-600">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5">
                            <?= $_SESSION['cart_count'] ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </nav>
    </header>

    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto px-4 py-6">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-8">
        <div class="max-w-7xl mx-auto px-4 py-6 text-center text-gray-600 text-sm">
            © <?= date('Y') ?> <?= APP_NAME ?> - Tous droits réservés
        </div>
    </footer>
</body>
</html>