<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Core/Database.php';
require_once __DIR__ . '/src/Core/Helpers.php';
require_once __DIR__ . '/src/Repositories/TeamRepository.php';

use App\Repositories\TeamRepository;

$teamRepo = new TeamRepository();
$members  = $teamRepo->all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team | Insight Forge</title>

    <!-- Poppins font (used inside the team cards only) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome (same version as the other pages) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.css">

    <!-- Shared styles first, then page styles -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="team.css">
    <script src="site.js"></script>
</head>
<body>

    <!-- Shared Header -->
    <script>siteHeader();</script>

    <main id="main">
        <section class="team">
            <h1 class="section-title">Meet our team</h1>
            <p class="section-sub">The people who repair your laptop and teach you new skills.</p>

            <div class="team-slider">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">

                        <?php foreach ($members as $m): ?>
                            <div class="swiper-slide card">
                                <div class="card-content">
                                    <div class="image">
                                        <img src="<?= e($m['photo']) ?>" alt="<?= e($m['name']) ?>">
                                    </div>
                                    <div class="media-icons">
                                        <a href="<?= e($m['facebook'] ?: '#') ?>" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                                        <a href="<?= e($m['twitter'] ?: '#') ?>" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                                        <a href="<?= e($m['github'] ?: '#') ?>" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                                    </div>
                                    <div class="name-profession">
                                        <span class="name"><?= e($m['name']) ?></span>
                                        <span class="profession"><?= e($m['role']) ?></span>
                                    </div>
                                    <div class="rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fa-<?= $i <= (int)$m['rating'] ? 'solid' : 'regular' ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="card-buttons">
                                        <button class="aboutMe" data-name="<?= e($m['name']) ?>" data-bio="<?= e($m['bio'] ?: 'No bio available yet.') ?>">About Me</button>
                                        <button class="hireMe" onclick="window.location.href='index.php#book'">Hire Me</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>
    </main>

    <!-- Shared Footer -->
    <script>siteFooter();</script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            grabCursor: true,
            breakpoints: {
                640: { slidesPerView: 2 },
                1000: { slidesPerView: 3 }
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });

        // Handle "About Me" button click
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll(".aboutMe").forEach((btn) => {
                btn.addEventListener("click", () => {
                    const name = btn.dataset.name;
                    const bio  = btn.dataset.bio;
                    alert(name + "\n\n" + bio);
                });
            });
        });
    </script>
</body>
</html>