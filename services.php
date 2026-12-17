<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Core/Database.php';
require_once __DIR__ . '/src/Core/Helpers.php';
require_once __DIR__ . '/src/Repositories/ServicesRepository.php';

use App\Repositories\ServicesRepository;

$servicesRepo = new ServicesRepository();
$faults       = $servicesRepo->faults();
$symptoms     = $servicesRepo->symptomGuide();
$steps        = $servicesRepo->howSteps();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Services | Insight Forge</title>
    <meta name="description" content="Hardware repair for Apple and non-Apple devices: MacBook, iPhone, iPad, Windows laptops and desktops. Find your fault and book a diagnosis.">
    <meta name="theme-color" content="#e35f26">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="pages.css">
    <script src="site.js"></script>
</head>
<body>

    <script>siteHeader();</script>

    <main id="main">

        <!-- ============ PAGE BANNER ============ -->
        <section class="page-hero">
            <h1>Hardware repair services</h1>
            <p>From a cracked iPhone screen to a Windows laptop that will not start. Find your fault, see what we do, then book a diagnosis.</p>
            <div class="hero-actions">
                <a href="index.php#book" class="btn primary">BOOK A DIAGNOSIS</a>
                <a href="#" class="btn" data-site-href="whatsapp">CHAT ON WHATSAPP</a>
            </div>
        </section>

        <!-- ============ FAULT FINDER ============ -->
        <section class="block alt" id="faults">
            <div class="wrap">
                <div class="section-head">
                    <h2>Find your fault</h2>
                    <p>Choose your type of device or search for a symptom such as "battery", "liquid" or "no display".</p>
                </div>

                <div class="filter-bar" role="group" aria-label="Filter by device type">
                    <button type="button" class="filter-btn active" data-filter="all">All devices</button>
                    <button type="button" class="filter-btn" data-filter="apple"><i class="fa-brands fa-apple"></i> Apple (Mac, iPhone, iPad)</button>
                    <button type="button" class="filter-btn" data-filter="pc"><i class="fa fa-laptop"></i> Windows, Linux &amp; other</button>
                </div>

                <div class="search-box">
                    <i class="fa fa-magnifying-glass"></i>
                    <input type="search" id="fault-search" placeholder="Search a symptom or device" aria-label="Search faults">
                </div>
                <p class="result-count" id="fault-count" aria-live="polite"></p>

                <div class="note">
                    <i class="fa fa-circle-info"></i>
                    <p><strong>About Apple repairs.</strong> Some features, such as Face ID, True Tone or the battery health reading, can be limited after a repair with non-Apple parts. We tell you before we start, so you can decide.</p>
                </div>

                <div class="fault-grid" id="fault-grid">

                    <?php foreach ($faults as $f): ?>
                        <article class="fault-card" data-cat="<?= e($f['category']) ?>">
                            <div class="fault-top">
                                <span class="fault-icon"><i class="<?= e($f['icon']) ?>"></i></span>
                                <span class="tag"><?= e($f['device_tag']) ?></span>
                            </div>
                            <h3><?= e($f['title']) ?></h3>
                            <p><strong>Signs:</strong> <?= e($f['signs']) ?></p>
                            <p><strong>What we do:</strong> <?= e($f['what_we_do']) ?></p>
                        </article>
                    <?php endforeach; ?>

                </div>

                <p class="empty-state" id="fault-empty">No fault matches your search. Try a simpler word, or <a href="index.php#book">book a diagnosis</a> and we will find it for you.</p>
            </div>
        </section>

        <!-- ============ SYMPTOM GUIDE ============ -->
        <section class="block" id="guide">
            <div class="wrap">
                <div class="section-head">
                    <h2>What your symptom may mean</h2>
                    <p>A quick guide, and what to do while you wait. Only a diagnosis can confirm the real cause.</p>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Symptom</th><th>Possible cause</th><th>What to do now</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($symptoms as $s): ?>
                                <tr>
                                    <td><?= e($s['symptom']) ?></td>
                                    <td><?= e($s['possible_cause']) ?></td>
                                    <td><?= e($s['what_to_do']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ============ BEFORE YOU COME + PROCESS ============ -->
        <section class="block alt" id="process">
            <div class="wrap">
                <div class="section-head">
                    <h2>How a repair works</h2>
                    <p>Diagnosis first, so you only pay for what is needed.</p>
                </div>
                <ol class="steps">
                    <?php foreach ($steps as $st): ?>
                        <li>
                            <span class="step-num"><?= (int)$st['step_no'] ?></span>
                            <h3><?= e($st['title']) ?></h3>
                            <p><?= e($st['body']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <div class="grid" style="margin-top:50px;">
                    <div class="card-box">
                        <span class="icon-circle"><i class="fa fa-clipboard-check"></i></span>
                        <h3>Before you bring your device</h3>
                        <ul class="tick-list">
                            <li><i class="fa fa-check"></i> Back up your files if the device still turns on.</li>
                            <li><i class="fa fa-check"></i> Note when the fault started and anything that happened before it.</li>
                            <li><i class="fa fa-check"></i> Bring the charger and remove SIM and memory cards.</li>
                            <li><i class="fa fa-check"></i> Tell us about any spill, drop or earlier repair.</li>
                            <li><i class="fa fa-check"></i> Know your passcode or Apple ID, and share it only if a test needs it.</li>
                        </ul>
                    </div>
                    <div class="card-box">
                        <span class="icon-circle"><i class="fa fa-shield-halved"></i></span>
                        <h3>Our promise</h3>
                        <ul class="tick-list">
                            <li><i class="fa fa-check"></i> No repair without your approval.</li>
                            <li><i class="fa fa-check"></i> We tell you if a part is not genuine and what that means.</li>
                            <li><i class="fa fa-check"></i> We tell you honestly when a device is not worth repairing.</li>
                            <li><i class="fa fa-check"></i> We test everything before you collect it.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ CALL TO ACTION ============ -->
        <section class="block cta-band">
            <div class="wrap">
                <h2>Not sure what is wrong?</h2>
                <p>Book a diagnosis and we will tell you the real fault before any repair.</p>
                <div class="hero-actions">
                    <a href="index.php#book" class="btn-solid">Book a service</a>
                    <a href="shop.php#spares" class="btn-outline">Buy spare parts</a>
                </div>
            </div>
        </section>

    </main>

    <script>siteFooter();</script>
    <script src="services.js"></script>
</body>
</html>