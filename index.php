<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Core/Database.php';
require_once __DIR__ . '/src/Core/Helpers.php';
require_once __DIR__ . '/src/Repositories/HomeRepository.php';

use App\Repositories\HomeRepository;

$repo     = new HomeRepository();
$trust    = $repo->trustItems();
$services = $repo->services();
$products = $repo->homeProducts(4);
$team     = $repo->homeTeam();
$why      = $repo->whyPoints();
$steps    = $repo->howSteps();
$faqs     = $repo->faqs();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insight Forge | Laptop Repair, Spare Parts &amp; Tech Training</title>
    <meta name="description" content="Insight Forge: laptop diagnosis, BIOS programming, Apple device repair, genuine spare parts and basic tech skills training.">
    <meta name="theme-color" content="#e35f26">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23e35f26'/%3E%3Ctext x='32' y='43' font-size='30' font-family='Arial' font-weight='bold' text-anchor='middle' fill='white'%3EIF%3C/text%3E%3C/svg%3E">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="home.css">
    <script src="site.js"></script>
</head>
<body>

    <script>siteHeader();</script>

    <main id="main">

        <!-- ============ 1. HERO ============ -->
        <section class="home-hero">
            <h1>TECH SERVICES</h1>
            <p>Laptop repair, genuine spare parts and basic tech skills, all in one place.</p>
            <div class="hero-badge"><i class="fa fa-certificate"></i> Led by an Apple Certified Mac Technician</div>
            <div class="hero-actions">
                <a href="#book" class="btn">BOOK A SERVICE</a>
                <a href="shop.html" class="btn">VISIT THE SHOP</a>
            </div>
            <a href="enroll.html" class="hero-link">Learn basic skills <i class="fa fa-arrow-right"></i></a>
        </section>

        <!-- ============ 2. TRUST STRIP ============ -->
        <section class="trust">
            <div class="wrap trust-grid">
                <?php foreach ($trust as $item): ?>
                    <div class="trust-item" data-reveal>
                        <i class="<?= e($item['icon']) ?>"></i>
                        <div>
                            <strong><?= e($item['title']) ?></strong>
                            <span><?= e($item['subtitle']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ============ 3. SERVICES ============ -->
        <section class="block" id="services">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>What we do</h2>
                    <p>Fast, honest help for your laptop and your skills.</p>
                </div>
                <div class="grid">
                    <?php foreach ($services as $s): ?>
                        <article class="info-card" data-reveal>
                            <img class="card-img" src="<?= e($s['image']) ?>" alt="<?= e($s['title']) ?>" loading="lazy" decoding="async">
                            <h3><?= e($s['title']) ?></h3>
                            <p><?= e($s['description']) ?></p>
                            <?php if ($s['link_url'] !== ''): ?>
                                <a class="card-link" href="<?= e($s['link_url']) ?>">
                                    <?= e($s['link_label']) ?> <i class="fa fa-arrow-right"></i>
                                </a>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="section-cta">
                    <a href="services.html" class="btn-solid">See all repair services <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- ============ 4. SHOP PREVIEW ============ -->
        <section class="block alt" id="shop-preview">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>From our shop</h2>
                    <p>A few of the laptops and spare parts you can order today. Pay after delivery, once you confirm the item is as described.</p>
                </div>
                <div class="grid">
                    <?php foreach ($products as $p): ?>
                        <a class="mini-product" href="shop.html" data-reveal>
                            <div class="thumb">
                                <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" decoding="async">
                            </div>
                            <h3><?= e($p['name']) ?></h3>
                            <span class="price"><?= price((float)$p['price']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
                <div class="section-cta">
                    <a href="shop.html" class="btn-solid">View all products <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- ============ 5. TEAM PREVIEW ============ -->
        <section class="block" id="team-preview">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>Meet the team</h2>
                    <p>The people who will fix your laptop and teach you new skills.</p>
                </div>
                <div class="grid grid-3">
                    <?php foreach ($team as $m): ?>
                        <article class="team-card" data-reveal>
                            <img src="<?= e($m['photo']) ?>" alt="<?= e($m['name']) ?>" loading="lazy" decoding="async">
                            <h3><?= e($m['name']) ?></h3>
                            <span><?= e($m['role']) ?></span>
                            <p><?= e($m['bio']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="section-cta">
                    <a href="team.html" class="btn-solid">See the whole team <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- ============ 6. WHY INSIGHT FORGE ============ -->
        <section class="block alt" id="about">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>Why Insight Forge</h2>
                    <p>We combine repair, parts and training so you do not need to go anywhere else.</p>
                </div>
                <ul class="checks" data-reveal>
                    <?php foreach ($why as $w): ?>
                        <li>
                            <i class="fa fa-check-circle"></i>
                            <div>
                                <strong><?= e($w['title']) ?></strong>
                                <span><?= e($w['body']) ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="section-cta">
                    <a href="about.html" class="btn-solid">About our lab &amp; training <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- ============ 7. HOW IT WORKS ============ -->
        <section class="block" id="how-it-works">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>How it works</h2>
                    <p>Four simple steps from a broken laptop to a working one.</p>
                </div>
                <ol class="steps">
                    <?php foreach ($steps as $st): ?>
                        <li data-reveal>
                            <span class="step-num"><?= (int)$st['step_no'] ?></span>
                            <h3><?= e($st['title']) ?></h3>
                            <p><?= e($st['body']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </section>

        <!-- ============ 8. REVIEWS (hidden) ============ -->

        <!-- ============ 9. FAQ ============ -->
        <section class="block alt" id="faq">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>Frequently asked questions</h2>
                </div>
                <div class="faq" data-reveal>
                    <?php foreach ($faqs as $f): ?>
                        <details>
                            <summary><?= e($f['question']) ?></summary>
                            <p><?= e($f['answer']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ============ 10. BOOK A SERVICE + CONTACT ============ -->
        <section class="block book-band" id="book">
            <div class="wrap book-grid">

                <div class="book-info" id="contact" data-reveal>
                    <h2>Is your laptop giving you trouble?</h2>
                    <p>Book a service and we will get it running again.</p>
                    <ul class="contact-details">
                        <li><i class="fa fa-phone"></i> <a href="tel:+254700000000" data-site-href="tel" data-site="phone">+254 700 000 000</a></li>
                        <li><i class="fa-brands fa-whatsapp"></i> <a href="https://wa.me/254700000000" data-site-href="whatsapp">WhatsApp us</a></li>
                        <li><i class="fa-regular fa-envelope"></i> <a href="mailto:info@yourdomain.com" data-site-href="mail" data-site="email">info@yourdomain.com</a></li>
                        <li><i class="fa fa-clock"></i> <span data-site="hours">[Add your working hours]</span></li>
                        <li><i class="fa fa-location-dot"></i> <span data-site="address">[Add your shop address]</span></li>
                    </ul>
                </div>

                <form class="booking-card" id="booking-form" data-whatsapp="auto" data-reveal>
                    <h3>Book a service</h3>
                    <label for="b-name">Your name</label>
                    <input id="b-name" name="name" type="text" required autocomplete="name">

                    <label for="b-phone">Phone number</label>
                    <input id="b-phone" name="phone" type="tel" required autocomplete="tel">

                    <label for="b-service">Service</label>
                    <select id="b-service" name="service" required>
                        <option value="">Choose a service</option>
                        <option>Laptop diagnosis</option>
                        <option>BIOS programming</option>
                        <option>Upgrades and spares</option>
                        <option>Apple device repair</option>
                        <option>Basic skills training</option>
                    </select>

                    <label for="b-message">What is wrong? (optional)</label>
                    <textarea id="b-message" name="message" rows="3"></textarea>

                    <button type="submit" class="btn-solid">Send on WhatsApp <i class="fa-brands fa-whatsapp"></i></button>
                </form>

            </div>
        </section>

    </main>

    <script>siteFooter();</script>
    <a class="float-contact" href="https://wa.me/254700000000"
       data-site-href="whatsapp" aria-label="Chat with us on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span>Chat with us</span>
    </a>

</body>
</html>