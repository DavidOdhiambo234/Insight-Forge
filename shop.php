<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Core/Database.php';
require_once __DIR__ . '/src/Core/Helpers.php';
require_once __DIR__ . '/src/Repositories/ShopRepository.php';

use App\Repositories\ShopRepository;

$shopRepo = new ShopRepository();
$products = $shopRepo->allProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | Insight Forge</title>
    <meta name="description" content="Laptops and genuine spare parts from Insight Forge. Add to your cart and send your order on WhatsApp.">
    <meta name="theme-color" content="#e35f26">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="shop.css">
    <script src="site.js"></script>
</head>
<body>

    <!-- Shared header: Shop is highlighted automatically, and the cart icon is added -->
    <script>siteHeader({cart:true});</script>

    <div class="cart">
        <h2 class="cart-title">Your Cart</h2>
        <div class="cart-content"></div>
        <div class="total">
            <div class="total-title">Total</div>
            <div class="total-price">0.00 sh</div>
        </div>

        <div class="cart-customer" style="padding: 10px 20px;">
            <input type="text" id="order-name" placeholder="Your name *" required
                   style="width:100%; padding:10px; margin-bottom:8px; border:1px solid #ccc; border-radius:6px;">
            <input type="tel" id="order-phone" placeholder="Phone / WhatsApp *" required
                   style="width:100%; padding:10px; margin-bottom:8px; border:1px solid #ccc; border-radius:6px;">
        </div>

        <button class="btn-buy">Order on WhatsApp</button>
        <i class="ri-close-line" id="cart-close"></i>
    </div>

    <main id="main">
        <section class="shop" id="spares">
            <h1 class="section-title">Laptops and spare parts</h1>
            <p class="shop-intro">Add items to your cart, then send your order on WhatsApp. Pay after delivery, once you confirm the item is as described.</p>

            <div class="product-content">
                <?php foreach ($products as $p): ?>
                    <div class="product-box" data-id="<?= (int)$p['id'] ?>">
                        <div class="img-box">
                            <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                        </div>
                        <h2 class="product-title"><?= e($p['name']) ?></h2>
                        <div class="price-and-cart">
                            <span class="price"><?= price((float)$p['price']) ?></span>
                            <i class="ri-shopping-bag-line add-cart" role="button" aria-label="Add <?= e($p['name']) ?> to cart"></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Shared footer: edit your phone, address and hours once in site.js -->
    <script>siteFooter();</script>

    <script src="shop.js"></script>
</body>
</html>