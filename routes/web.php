<?php
/**
 * Fichier: routes/web.php
 * Définition des routes de l'application
 * CORRIGÉ: ajout de toutes les routes manquantes + suppression des routes orphelines
 */

// Routes publiques
$router->add('GET',  '/',             'HomeController@index');
$router->add('GET',  '/shop',         'ShopController@index');
$router->add('GET',  '/product/{id}', 'ShopController@show');
$router->add('GET',  '/category/{id}','ShopController@category');

// Routes d'authentification
$router->add('GET',  '/login',    'AuthController@showLogin');
$router->add('POST', '/login',    'AuthController@login');
$router->add('GET',  '/register', 'AuthController@showRegister');
$router->add('POST', '/register', 'AuthController@register');
$router->add('GET',  '/logout',   'AuthController@logout');

// Routes du panier
$router->add('GET',  '/cart',          'CartController@index');
$router->add('POST', '/cart/add',      'CartController@add');
$router->add('POST', '/cart/update',   'CartController@update');
$router->add('POST', '/cart/remove',   'CartController@remove');

// Routes de paiement
$router->add('GET',  '/checkout',          'PaymentController@checkout');
$router->add('POST', '/payment/process',   'PaymentController@process');
$router->add('POST', '/payment/callback',  'PaymentController@callback');

// Routes avis (AJOUTÉ)
$router->add('POST', '/reviews', 'ReviewController@store');

// Routes clients authentifiées
$router->add('GET',  '/profile',         'UserController@profile');
$router->add('POST', '/profile/update',  'UserController@updateProfile');
$router->add('GET',  '/orders',          'OrderController@index');
$router->add('GET',  '/orders/{id}',     'OrderController@clientShow');  // CORRIGÉ: clientShow

// =====================
// Routes Admin
// =====================

// Dashboard
$router->add('GET',  '/admin', 'DashboardController@index');

// Produits
$router->add('GET',  '/admin/products',             'ProductController@index');
$router->add('GET',  '/admin/products/create',      'ProductController@create');
$router->add('POST', '/admin/products',             'ProductController@store');
$router->add('GET',  '/admin/products/{id}/edit',   'ProductController@edit');
$router->add('POST', '/admin/products/{id}',        'ProductController@update');
$router->add('POST', '/admin/products/{id}/delete', 'ProductController@delete');

// Commandes admin
$router->add('GET',  '/admin/orders',               'OrderController@adminIndex');
$router->add('GET',  '/admin/orders/{id}',          'OrderController@show');        // AJOUTÉ
$router->add('POST', '/admin/orders/{id}/status',   'OrderController@updateStatus'); // AJOUTÉ

// Utilisateurs admin
$router->add('GET',  '/admin/users',                'UserController@adminIndex');
$router->add('POST', '/admin/users/{id}/delete',    'UserController@delete');      // AJOUTÉ
$router->add('POST', '/admin/users/{id}/role',      'UserController@changeRole');  // AJOUTÉ

// Catégories admin
$router->add('GET',  '/admin/categories',           'CategoryController@index');
$router->add('POST', '/admin/categories',           'CategoryController@store');   // AJOUTÉ
$router->add('POST', '/admin/categories/{id}',      'CategoryController@update'); // AJOUTÉ
$router->add('POST', '/admin/categories/{id}/delete','CategoryController@delete');// AJOUTÉ

// Coupons admin
$router->add('GET',  '/admin/coupons',              'CouponController@index');
$router->add('POST', '/admin/coupons',              'CouponController@store');     // AJOUTÉ
$router->add('POST', '/admin/coupons/{id}',         'CouponController@update');   // AJOUTÉ
$router->add('POST', '/admin/coupons/{id}/delete',  'CouponController@delete');   // AJOUTÉ
$router->add('POST', '/admin/coupons/validate',     'CouponController@validate'); // AJOUTÉ

// Audit
$router->add('GET',  '/admin/audit', 'AuditController@index');

// Exports
$router->add('GET',  '/admin/export/orders',   'ExportController@orders');
$router->add('GET',  '/admin/export/products', 'ExportController@products');
$router->add('GET',  '/admin/export/users',    'ExportController@users');  // AJOUTÉ

// =====================
// Routes Livreur
// =====================
$router->add('GET',  '/delivery',               'DeliveryController@index');
$router->add('GET',  '/delivery/today',         'DeliveryController@today');     // AJOUTÉ: méthode manquante
$router->add('POST', '/delivery/update-status', 'DeliveryController@updateStatus');
$router->add('POST', '/delivery/{id}/assign',   'DeliveryController@assign');   // AJOUTÉ
