<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Core/Database.php';
require_once __DIR__ . '/src/Core/Helpers.php';
require_once __DIR__ . '/src/Repositories/CoursesRepository.php';

use App\Repositories\CoursesRepository;

$coursesRepo = new CoursesRepository();
$courses     = $coursesRepo->courses();
$rates       = $coursesRepo->courseRates();

$onlineRate   = null;
$physicalRate = null;
foreach ($rates as $r) {
    if ($r['mode'] === 'online')   $onlineRate   = $r;
    if ($r['mode'] === 'physical') $physicalRate = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrol in a Hardware Course | Insight Forge</title>
    <meta name="description" content="Apply for a hardware course at Insight Forge: computer hardware basics, laptop repair, Apple device repair and BIOS. Online and physical classes.">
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
            <h1>Enrol in a hardware course</h1>
            <p>Learn to diagnose and repair real devices with trainers who do it every day. Choose online or physical classes.</p>
            <div class="hero-actions">
                <a href="#apply" class="btn primary">APPLY NOW</a>
                <a href="about.php#fees" class="btn">CLASS TIMES &amp; FEES</a>
            </div>
        </section>

        <!-- ============ COURSES ============ -->
        <section class="block" id="courses">
            <div class="wrap">
                <div class="section-head">
                    <h2>Our hardware courses</h2>
                    <p>Pick the course that matches your goal, then apply below.</p>
                </div>
                <div class="grid">
                    <?php foreach ($courses as $c): ?>
                        <article class="card-box course-card">
                            <span class="icon-circle"><i class="<?= e($c['icon']) ?>"></i></span>
                            <h3><?= e($c['title']) ?></h3>
                            <p><?= e($c['description']) ?></p>
                            <a href="#apply" class="btn-outline" data-course="<?= e($c['title']) ?>">Apply for this course</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ============ APPLICATION FORM ============ -->
        <section class="block alt" id="apply">
            <div class="wrap">
                <div class="section-head">
                    <h2>Application form</h2>
                    <p>Fill this in and send it to us on WhatsApp or by email. We will reply to confirm your place.</p>
                </div>

                <div class="enroll-layout">

                    <form class="form-card" id="enroll-form" novalidate>

                        <h3>About you</h3>
                        <div class="field">
                            <label for="e-name">Full name</label>
                            <input type="text" id="e-name" name="name" autocomplete="name" required>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="e-email">Email</label>
                                <input type="email" id="e-email" name="email" autocomplete="email" required>
                            </div>
                            <div class="field">
                                <label for="e-phone">Phone / WhatsApp</label>
                                <input type="tel" id="e-phone" name="phone" autocomplete="tel" required>
                            </div>
                        </div>
                        <div class="field">
                            <label for="e-town">Town or area</label>
                            <input type="text" id="e-town" name="town" autocomplete="address-level2" required>
                        </div>

                        <h3>Your course</h3>
                        <div class="field">
                            <label for="e-course">Course</label>
                            <select id="e-course" name="course" required>
                                <option value="">Choose a course</option>
                                <?php foreach ($courses as $c): ?>
                                    <option><?= e($c['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <fieldset class="field">
                            <legend>How would you like to learn?</legend>
                            <div class="choice-row">
                                <label class="choice"><input type="radio" name="mode" value="Physical classes" required><span><i class="fa fa-chalkboard-user"></i> Physical classes</span></label>
                                <label class="choice"><input type="radio" name="mode" value="Online classes"><span><i class="fa fa-video"></i> Online classes</span></label>
                            </div>
                        </fieldset>

                        <div class="field-row">
                            <div class="field">
                                <label for="e-start">Preferred start month</label>
                                <input type="month" id="e-start" name="start">
                            </div>
                            <div class="field">
                                <label for="e-level">Your experience</label>
                                <select id="e-level" name="level" required>
                                    <option value="">Choose one</option>
                                    <option>Complete beginner</option>
                                    <option>I have tried some repairs</option>
                                    <option>I already work with computers</option>
                                </select>
                            </div>
                        </div>

                        <h3>A little more</h3>
                        <fieldset class="field">
                            <legend>Do you have a laptop or device to practise on?</legend>
                            <div class="choice-row">
                                <label class="choice"><input type="radio" name="device" value="Yes" required><span>Yes</span></label>
                                <label class="choice"><input type="radio" name="device" value="No"><span>No</span></label>
                            </div>
                        </fieldset>
                        <div class="field">
                            <label for="e-why">Why do you want to join? (optional)</label>
                            <textarea id="e-why" name="why" rows="3"></textarea>
                        </div>
                        <div class="field">
                            <label for="e-hear">How did you hear about us? (optional)</label>
                            <select id="e-hear" name="hear">
                                <option value="">Choose one</option>
                                <option>Friend or family</option>
                                <option>Social media</option>
                                <option>Search engine</option>
                                <option>Visited the shop</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <label class="consent">
                            <input type="checkbox" name="adult" required>
                            <span>I am 18 or older, or a parent or guardian is applying on my behalf.</span>
                        </label>
                        <label class="consent">
                            <input type="checkbox" name="consent" required>
                            <span>I agree that Insight Forge may contact me about this application using the details above.</span>
                        </label>

                        <div class="form-actions">
                            <button type="submit" class="btn-solid">Send on WhatsApp <i class="fa-brands fa-whatsapp"></i></button>
                            <button type="button" class="btn-outline" id="enroll-email">Send by email <i class="fa-regular fa-envelope"></i></button>
                        </div>
                        <p class="form-status" id="enroll-status" role="status"></p>
                        <p class="hint-text">Your application is sent on WhatsApp or email, and saved so we can follow up.</p>
                    </form>

                    <aside class="card-box aside-card">
                        <h3>Class times and fees</h3>

                        <?php if ($onlineRate): ?>
                            <div class="row">
                                <b>Online classes</b>
                                <span><?= e($onlineRate['days']) ?>, <?= e($onlineRate['time_slot']) ?></span><br>
                                <span>Fee: <?= price((float)$onlineRate['fee']) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($physicalRate): ?>
                            <div class="row">
                                <b>Physical classes</b>
                                <span><?= e($physicalRate['days']) ?>, <?= e($physicalRate['time_slot']) ?></span><br>
                                <span>Fee: <?= price((float)$physicalRate['fee']) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="row"><b>What happens next</b><span>We confirm your place, share the schedule and explain how to pay.</span></div>
                        <div class="row"><b>Questions?</b><span><a href="#" data-site-href="whatsapp">WhatsApp us</a> or call <a href="#" data-site-href="tel" data-site="phone">[phone]</a></span></div>
                        <p class="hint-text" style="margin-top:12px;"><a href="about.php#training">How our training works</a></p>
                    </aside>

                </div>
            </div>
        </section>

    </main>

    <script>siteFooter();</script>
    <script src="enroll.js"></script>
</body>
</html>