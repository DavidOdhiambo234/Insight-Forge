<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Insight Forge</title>
    <meta name="description" content="Inside the Insight Forge repair lab: our tools, how we train, class times and fees, compliance and how we look after our clients.">
    <meta name="theme-color" content="#e35f26">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="pages.css">
    <script src="site.js"></script>
</head>
<body>

    <script>siteHeader();</script>

    <!-- =========================================================
         EDIT BEFORE PUBLISHING
         The lab, tools, training, compliance and client-care text on
         this page describes typical good practice. Delete or change
         anything that does not match what Insight Forge really has
         and does. Class days, times and fees are set in site.js.
         ========================================================= -->

    <main id="main">

        <!-- ============ PAGE BANNER ============ -->
        <section class="page-hero">
            <h1>About Insight Forge</h1>
            <p>A repair lab and training centre built around honest diagnosis, skilled hands and teaching others to do the same.</p>
            <div class="hero-actions">
                <a href="services.html" class="btn primary">OUR SERVICES</a>
                <a href="enroll.html" class="btn">ENROL IN A COURSE</a>
            </div>
        </section>

        <!-- ============ WHO WE ARE ============ -->
        <section class="block" id="who">
            <div class="wrap split">
                <div data-reveal>
                    <h2 style="font-size:34px;margin-bottom:16px;">Repair, parts and training under one roof</h2>
                    <p>Insight Forge repairs laptops, desktops and Apple devices, sells genuine spare parts and teaches people the skills to work with hardware themselves.</p>
                    <p>Our team is led by an Apple Certified Mac Technician. We start with a diagnosis, explain the fault in plain words and only repair after you approve.</p>
                </div>
                <div class="grid" style="grid-template-columns:1fr;" data-reveal>
                    <div class="card-box">
                        <span class="icon-circle"><i class="fa fa-magnifying-glass"></i></span>
                        <h3>Honest diagnosis</h3>
                        <p>We find the real fault first, so you never pay for repairs you do not need.</p>
                    </div>
                    <div class="card-box">
                        <span class="icon-circle"><i class="fa fa-graduation-cap"></i></span>
                        <h3>We teach what we do</h3>
                        <p>Our trainers are working technicians who teach with real faults on the bench.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ THE LAB ============ -->
        <section class="block alt" id="lab">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>Inside our repair lab</h2>
                    <p>A clean, organised workspace set up for careful electronics repair and for teaching.</p>
                </div>

                <!-- To show real photos, save them in the images folder with these names.
                     Until a photo exists, the tile shows a neutral placeholder. -->
                <div class="lab-grid">
                    <figure class="lab-photo" data-reveal>
                        <img src="images/lab-bench.jpg" alt="Repair bench" loading="lazy" onerror="this.remove()">
                        <i class="fa fa-screwdriver-wrench"></i>
                        <figcaption>Repair benches</figcaption>
                    </figure>
                    <figure class="lab-photo" data-reveal>
                        <img src="images/lab-microscope.jpg" alt="Microscope workstation" loading="lazy" onerror="this.remove()">
                        <i class="fa fa-microscope"></i>
                        <figcaption>Microscope workstation</figcaption>
                    </figure>
                    <figure class="lab-photo" data-reveal>
                        <img src="images/lab-apple.jpg" alt="Apple device repair area" loading="lazy" onerror="this.remove()">
                        <i class="fa-brands fa-apple"></i>
                        <figcaption>Apple device area</figcaption>
                    </figure>
                    <figure class="lab-photo" data-reveal>
                        <img src="images/lab-classroom.jpg" alt="Training room" loading="lazy" onerror="this.remove()">
                        <i class="fa fa-chalkboard-user"></i>
                        <figcaption>Training room</figcaption>
                    </figure>
                    <figure class="lab-photo" data-reveal>
                        <img src="images/lab-parts.jpg" alt="Spare parts store" loading="lazy" onerror="this.remove()">
                        <i class="fa fa-memory"></i>
                        <figcaption>Spare parts store</figcaption>
                    </figure>
                    <figure class="lab-photo" data-reveal>
                        <img src="images/lab-testing.jpg" alt="Testing area" loading="lazy" onerror="this.remove()">
                        <i class="fa fa-clipboard-check"></i>
                        <figcaption>Final testing area</figcaption>
                    </figure>
                </div>

                <div class="grid" style="margin-top:40px;">
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-bolt"></i></span>
                        <h3>Static-safe workspace</h3>
                        <p>Anti-static mats and wrist straps protect sensitive chips from electrostatic damage.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-lightbulb"></i></span>
                        <h3>Bright, organised benches</h3>
                        <p>Good lighting, labelled trays and one job per bench keep screws and parts from getting mixed up.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-lock"></i></span>
                        <h3>Secure storage</h3>
                        <p>Client devices are logged and kept in a secure area while they wait for repair or collection.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ TOOLS ============ -->
        <section class="block" id="tools">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>The modern tools we use</h2>
                    <p>The right equipment finds faults faster and repairs them without damaging the rest of the device.</p>
                </div>
                <div class="grid">
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-microscope"></i></span>
                        <h3>Digital microscope</h3>
                        <p>Shows tiny components and cracked solder joints on boards for precise repair.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-fire"></i></span>
                        <h3>Hot-air rework and soldering stations</h3>
                        <p>Temperature-controlled tools to replace chips and connectors safely.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-bolt"></i></span>
                        <h3>Bench power supply</h3>
                        <p>Powers a board in a controlled way and shows how much current it draws, which helps trace short circuits.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-wave-square"></i></span>
                        <h3>Multimeter and test equipment</h3>
                        <p>Measures voltage, resistance and continuity to find exactly where a circuit fails.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-microchip"></i></span>
                        <h3>BIOS programmer</h3>
                        <p>Reads, backs up and rewrites BIOS chips to recover machines that will not start.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-droplet"></i></span>
                        <h3>Ultrasonic cleaner</h3>
                        <p>Removes corrosion and residue from boards after liquid damage.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-battery-half"></i></span>
                        <h3>Battery and charger testers</h3>
                        <p>Check battery health and charger output before any part is replaced.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-hard-drive"></i></span>
                        <h3>Data backup and recovery tools</h3>
                        <p>Copy your files safely before repair, and help recover them from failing drives.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ HOW WE TRAIN ============ -->
        <section class="block alt" id="training">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>How we conduct our training</h2>
                    <p>Short explanations, then a lot of practice on real hardware.</p>
                </div>
                <ol class="steps">
                    <li data-reveal><span class="step-num">1</span><h3>Learn</h3><p>A clear explanation of how each part works and why it fails.</p></li>
                    <li data-reveal><span class="step-num">2</span><h3>Watch</h3><p>The trainer repairs a real fault while you follow every step.</p></li>
                    <li data-reveal><span class="step-num">3</span><h3>Practise</h3><p>You repeat the repair yourself with guidance and the right tools.</p></li>
                    <li data-reveal><span class="step-num">4</span><h3>Check progress</h3><p>Short practical checks show what you have mastered and what needs more work.</p></li>
                </ol>

                <div class="grid" style="margin-top:45px;">
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-chalkboard-user"></i></span>
                        <h3>Physical classes</h3>
                        <p>Learn in our lab with your own bench space, tools and a trainer next to you. Best for hands-on repair skills.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-video"></i></span>
                        <h3>Online classes</h3>
                        <p>Live lessons with a trainer, demonstrations on camera and practice tasks you can do at home. Best for theory, fault finding and basic skills.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-users"></i></span>
                        <h3>Small groups</h3>
                        <p>Small classes mean every learner gets time with the trainer and time on the bench.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ CLASS TIMES AND FEES ============ -->
        <section class="block" id="fees">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>Class times and fees</h2>
                    <p>Choose the way of learning that suits you. Confirm the current times and fees when you apply.</p>
                </div>
                <div class="rate-grid">
                    <article class="rate-card" data-reveal>
                        <div class="rate-head"><i class="fa fa-video"></i> Online classes Duration 3 months</div>
                        <dl>
                            <div class="row"><dt>Days</dt><dd data-site="onlineDays">[Monday-Friday]</dd></div>
                            <div class="row"><dt>Time</dt><dd data-site="onlineTime">[4:00 am-7:00am]</dd></div>
                            <div class="row"><dt>Fee</dt><dd data-site="onlineFee">[ksh 5000]</dd></div>
                        </dl>
                    </article>
                    <article class="rate-card" data-reveal>
                        <div class="rate-head"><i class="fa fa-chalkboard-user"></i> Physical classes duration 3 months</div>
                        <dl>
                            <div class="row"><dt>Days</dt><dd data-site="physicalDays">[Monday-Friday]</dd></div>
                            <div class="row"><dt>Time</dt><dd data-site="physicalTime">[8:00 am-12:00 pm]</dd></div>
                            <div class="row"><dt>Fee</dt><dd data-site="physicalFee">[ksh 25000]</dd></div>
                        </dl>
                    </article>
                </div>
                <div class="section-cta">
                    <a href="enroll.html#apply" class="btn-solid">Apply for a course <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- ============ COMPLIANCE ============ -->
        <section class="block alt" id="compliance">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>Compliance and responsible practice</h2>
                    <p>The rules we work by, to protect you, your data and our team.</p>
                </div>
                <div class="grid">
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-user-shield"></i></span>
                        <h3>Your data stays private</h3>
                        <p>We do not look through your files. We ask for a passcode only when a test needs it, and we handle personal information in line with applicable data protection law.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-file-signature"></i></span>
                        <h3>Written job cards and consent</h3>
                        <p>Every device is logged with its condition and serial number. Nothing is repaired without your approval of the cause and the price.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-box-open"></i></span>
                        <h3>Honest about parts</h3>
                        <p>We tell you whether a part is genuine or compatible, and what that means for your device.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-helmet-safety"></i></span>
                        <h3>Workshop and battery safety</h3>
                        <p>Static-safe benches, safe handling of swollen batteries and tidy, ventilated work areas protect people and devices.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa fa-recycle"></i></span>
                        <h3>Responsible e-waste</h3>
                        <p>Old parts and dead batteries are kept apart from general waste for proper disposal.</p>
                    </div>
                    <div class="card-box" data-reveal>
                        <span class="icon-circle"><i class="fa-brands fa-apple"></i></span>
                        <h3>Independent provider</h3>
                        <p>Insight Forge is an independent repair provider. Apple, Mac, iPhone and iPad are trademarks of Apple Inc.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ CLIENT CARE ============ -->
        <section class="block" id="client-care">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <h2>How we handle our clients</h2>
                    <p>From the moment you walk in to the day you collect your device.</p>
                </div>
                <ol class="timeline">
                    <li data-reveal><span class="step-num">1</span><h3>Welcome and check-in</h3><p>We listen to the problem, record the device's condition and give you a job card.</p></li>
                    <li data-reveal><span class="step-num">2</span><h3>Diagnosis</h3><p>We find the real cause of the fault before touching anything permanent.</p></li>
                    <li data-reveal><span class="step-num">3</span><h3>Clear quote</h3><p>We explain the fault in plain words, with the price and the options, and wait for your approval.</p></li>
                    <li data-reveal><span class="step-num">4</span><h3>Repair and updates</h3><p>We repair carefully and keep you updated by call or WhatsApp if anything changes.</p></li>
                    <li data-reveal><span class="step-num">5</span><h3>Full testing</h3><p>We test the whole device before telling you it is ready.</p></li>
                    <li data-reveal><span class="step-num">6</span><h3>Collection and aftercare</h3><p>We show you the result, explain what was done and stay available if you have questions.</p></li>
                </ol>
            </div>
        </section>

        <!-- ============ CALL TO ACTION ============ -->
        <section class="block cta-band">
            <div class="wrap">
                <h2>Ready to fix it, or learn how?</h2>
                <p>Book a repair or apply for one of our hardware courses.</p>
                <div class="hero-actions">
                    <a href="index.html#book" class="btn-solid">Book a service</a>
                    <a href="enroll.html" class="btn-outline">Enrol in a course</a>
                </div>
            </div>
        </section>

    </main>

    <script>siteFooter();</script>
</body>
</html>