-- ============================================================
-- INSIGHT FORGE — SEED DATA
-- Fills every content table with the current page copy.
-- Safe to re-run: TRUNCATEs each table first.
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM order_items;
DELETE FROM orders;
DELETE FROM product_images;
DELETE FROM products;
DELETE FROM trust_items;
DELETE FROM services;
DELETE FROM why_points;
DELETE FROM how_steps;
DELETE FROM faqs;
DELETE FROM team_members;
DELETE FROM faults;
DELETE FROM symptom_guide;
DELETE FROM lab_photos;
DELETE FROM lab_tools;
DELETE FROM training_modes;
DELETE FROM course_rates;
DELETE FROM compliance_points;
DELETE FROM client_care_steps;
DELETE FROM courses;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------- HOME: trust strip ----------
INSERT INTO trust_items (icon, title, subtitle, sort_order) VALUES
('fa fa-certificate',    'Apple certified',     'Mac, iOS and IT support technicians', 1),
('fa fa-stethoscope',    'Diagnosis first',     'Pay only for what is needed',         2),
('fa fa-microchip',      'Genuine spare parts', 'Laptops and parts in one place',      3),
('fa fa-graduation-cap', 'Beginner training',   'Step by step, at your pace',          4);

-- ---------- HOME: services ----------
INSERT INTO services (title, description, image, link_url, link_label, sort_order) VALUES
('Laptop Diagnosis', 'We find the real fault before any repair, so you only pay for what is needed.', 'images/laptop diagnosis.jpg', '', '', 1),
('BIOS Programming', 'BIOS fixes, resets and updates for laptops that will not start or are locked.',  'images/diagnosis 2.jpg',      '', '', 2),
('Upgrades & Spares','RAM, NVMe SSDs, cables and more, fitted for you or bought from our shop.',      'images/diagnosis 3.jpg',      '', '', 3),
('Basic Skills Training','Learn the computer skills you need, step by step, at your own pace.',        'images/diagnosis 4.jpg',      'enroll.html', 'Enrol now', 4);

-- ---------- HOME: why points ----------
INSERT INTO why_points (title, body, sort_order) VALUES
('Apple certified technicians', 'Our team holds Apple certifications for Mac, iOS and IT support.', 1),
('Diagnosis first', 'We find the real fault before repairing, so there are no surprise bills.', 2),
('Parts and laptops in one place', 'Order from our shop and pay after delivery, once you confirm the item is as described.', 3),
('Friendly training for beginners', 'Learn the basics step by step, at your own pace.', 4);

-- ---------- HOME: how it works ----------
INSERT INTO how_steps (step_no, title, body) VALUES
(1, 'Book', 'Tell us what is wrong using the form below.'),
(2, 'Diagnosis', 'We find the real fault before any repair.'),
(3, 'Approve', 'You agree to the price before we start.'),
(4, 'Repair', 'We fix it and hand it back working.');

-- ---------- HOME: FAQ ----------
INSERT INTO faqs (question, answer, sort_order) VALUES
('Do you repair Apple devices?', 'Yes. Our CEO is an Apple Certified Mac Technician, and our team has Apple certifications for iOS devices and IT support.', 1),
('What happens during diagnosis?', 'We find the real fault before any repair, so you only pay for what is needed.', 2),
('How does paying for shop orders work?', 'You order online and pay after delivery, once you agree that the product is as described.', 3),
('Can complete beginners join the training?', 'Yes. The basic skills training is step by step, at your own pace.', 4),
('Can you fit the RAM or SSD I buy from the shop?', 'Yes. Upgrades and spares can be fitted for you or bought from the shop on their own.', 5);

-- ---------- TEAM (home preview = first 3, team.html shows all) ----------
INSERT INTO team_members (name, role, bio, photo, rating, sort_order, show_on_home) VALUES
('David Odhiambo', 'CEO · Apple Certified Mac Technician',
 'Grounded on providing exceptional laptop repair services and tech training. Has all qualifications to repair Apple devices.',
 'images/michael-dam-mEZ3PoFGs_k-unsplash.jpg', 3, 1, 1),
('Victor Johnson', 'Apple Certified Support Technician',
 'Experienced in providing technical support and resolving issues related to Apple products.',
 'images/profile2.avif', 3, 2, 1),
('Margo Aziz', 'Apple Certified IT Professional (ACIT)',
 'Skilled in managing and maintaining Apple IT infrastructure, ensuring optimal performance and security.',
 'images/margo-evardson-1cA7gmiAhww-unsplash.jpg', 3, 3, 1),
('Someone Name', 'Web Developer', '', 'images/nigel-hoare-_jQ1Vxohi0A-unsplash.jpg', 3, 4, 0),
('Someone Name', 'Web Developer', '', 'images/profile2.avif', 3, 5, 0),
('Someone Name', 'Web Developer', '', 'images/profile2.avif', 3, 6, 0),
('Someone Name', 'Web Developer', '', 'images/profile2.avif', 3, 7, 0),
('Someone Name', 'Web Developer', '', 'images/profile2.avif', 3, 8, 0);

-- ---------- SHOP: products (home preview uses show_on_home = 1) ----------
INSERT INTO products (name, price, image, category, show_on_home, sort_order) VALUES
('Laptop',           2900.99, 'images/Laptop.jpg',                          'laptops', 1, 1),
('4GB RAM',          2500.00, 'images/—Pngtree—laptop ram_18122500.png',    'spares',  1, 2),
('NVMe SSD',         3500.00, 'images/—Pngtree—nvme ssd_20485576.png',      'spares',  1, 3),
('MacBook',         40000.00, 'images/MacBook.jpg',                         'laptops', 1, 4),
('Ethernet Cable',     50.00, 'images/Ethernet.jpg',                        'spares',  0, 5),
('Casual Black polo',  29.99, 'images/diagnosis 4.jpg',                     'sample',  0, 6),
('Beautiful scenery',  29.99, 'images/diagnosis 3.jpg',                     'sample',  0, 7),
('Casual Black polo 2',29.99, 'images/bios programing.jpg',                 'sample',  0, 8);

-- ---------- SERVICES: fault finder cards ----------
INSERT INTO faults (category, device_tag, icon, title, signs, what_we_do, sort_order) VALUES
-- Apple
('apple','MacBook','fa fa-droplet','Liquid damage','spilled drink, no power, sticky keys, random shutdowns.','open it safely, clean corrosion, test the board and replace failed parts.',1),
('apple','MacBook','fa fa-plug','Will not turn on or charge','no lights, no start-up chime, charger not recognised.','test the charger, port and battery first, then trace the fault on the logic board.',2),
('apple','MacBook','fa fa-battery-quarter','Battery problems','"Service Battery" message, fast drain, sudden shutdowns, bulging case.','check battery health and replace it. A swollen battery is a safety risk, so stop using it.',3),
('apple','MacBook','fa fa-display','Display faults','cracks, lines, flickering, a dark or dim screen.','find out whether it is the panel, cable or backlight, then replace the faulty part.',4),
('apple','MacBook','fa fa-keyboard','Keyboard and trackpad','stuck or double-typing keys, trackpad not clicking.','clean or replace the keyboard or trackpad assembly.',5),
('apple','MacBook','fa fa-fan','Overheating and loud fans','hot base, fans at full speed, slowdowns.','clean out dust, renew thermal paste where possible, test fans and sensors.',6),
('apple','Mac','fa fa-hard-drive','Slow, storage full or will not start up','spinning wheel, folder with a question mark, macOS will not install.','diagnose storage and software and reinstall macOS. Storage upgrades only where the model allows.',7),
('apple','iPhone','fa fa-mobile-screen','Cracked screen or touch problems','cracks, dead zones, ghost touches, no image.','replace the screen and test touch and display before you collect it.',8),
('apple','iPhone','fa fa-bolt','Battery and charging port','drains quickly, will not charge, cable feels loose.','replace the battery, or clean or replace the charging port.',9),
('apple','iPhone','fa fa-droplet','Water damage','moisture warning, no sound or camera, will not switch on.','power down, clean the board and test each component. Results depend on how long it stayed wet.',10),
('apple','iPhone & iPad','fa fa-camera','Camera, speaker or microphone','blurry or black camera, crackling sound, people cannot hear you.','find the failed part and replace it, then test calls, audio and photos.',11),
('apple','iPad','fa fa-tablet-screen-button','Screen or charging faults','cracked glass, unresponsive touch, will not charge.','replace the screen, battery or charging port after a full check.',12),
-- PC
('pc','Laptop','fa fa-power-off','Will not power on','dead, no lights, charger light off.','test the charger, DC jack, battery and board in order, so you only pay for the real fault.',1),
('pc','Laptop','fa fa-tv','No display or flickering','black screen with fan running, lines, flicker, dim picture.','test with an external screen to separate display faults from RAM or board faults.',2),
('pc','Laptop','fa fa-laptop','Broken screen or hinge','cracked panel, loose or snapped hinges, cracked casing.','replace the screen, hinges or casing parts and realign the lid.',3),
('pc','Laptop','fa fa-keyboard','Keyboard and touchpad','dead keys, typing by itself, touchpad not responding.','clean, repair or replace the keyboard or touchpad.',4),
('pc','Laptop','fa fa-battery-quarter','Battery and charging port','not charging, "plugged in, not charging", charger only works at an angle.','test the battery and replace it, or repair the charging jack.',5),
('pc','Laptop','fa fa-temperature-high','Overheating, shutdowns and fan noise','very hot, loud fan, switches off under load.','clean vents and fan, renew thermal paste and test temperatures after the repair.',6),
('pc','Laptop','fa fa-memory','Slow performance and upgrades','long start-up, freezing, low memory warnings.','upgrade RAM or move to an SSD, then reinstall and test the system.',7),
('pc','Laptop','fa fa-microchip','BIOS locked, corrupted or beeping','BIOS password, beep codes, stuck on the logo, will not boot.','BIOS reset, reprogramming and recovery, with proof of ownership for locked machines.',8),
('pc','Laptop','fa fa-droplet','Liquid spill','spilled drink, keys not working, sudden shutdown.','strip, clean and dry the board, then test each part. The sooner you bring it in, the better.',9),
('pc','Laptop','fa fa-screwdriver-wrench','Motherboard faults','no power or no display after the simple checks, short circuits.','component-level diagnosis and repair under magnification where the board can be saved.',10),
('pc','Desktop','fa fa-desktop','Will not start, beeps or restarts','no boot, repeated beeps, restarts by itself.','test the power supply, RAM, board and drives one by one.',11),
('pc','Desktop','fa fa-image','Graphics faults','coloured dots or lines, no signal, crashes in games or design software.','test the graphics card, cable and cooling, then repair or replace.',12),
('pc','Any device','fa fa-hard-drive','Hard drive not detected or clicking','clicking noise, drive missing, files will not open.','assess the drive and try to recover your files. Recovery cannot be guaranteed.',13),
('pc','Any device','fa fa-wifi','Wi-Fi or network not working','no Wi-Fi networks, weak signal, LAN port dead.','test the wireless card, antenna, port and cable, and replace what has failed.',14);

-- ---------- SERVICES: symptom guide ----------
INSERT INTO symptom_guide (symptom, possible_cause, what_to_do, sort_order) VALUES
('Will not charge or power on','Charger, charging port, battery or board','Try another charger and socket. Do not force the cable. Book a diagnosis.',1),
('Black screen, but fan or lights on','Display, RAM or board','Do not keep pressing the power button. Bring it in.',2),
('Beeping at start-up','RAM, BIOS or board (beep codes differ by maker)','Note the pattern of beeps and tell us.',3),
('Hot, loud and shutting down','Dust, dry thermal paste or a failing fan','Avoid heavy use and keep the vents clear.',4),
('Liquid spilled','Corrosion starts within hours','Switch off at once, unplug, do not charge, and bring it in quickly.',5),
('Clicking noise or drive not detected','Failing hard drive','Switch it off. Extra use can make recovery harder.',6),
('Swollen battery or bulging trackpad','Battery failure, a safety risk','Stop using and charging it. Do not press or puncture it.',7);

-- ---------- ABOUT: lab photos ----------
INSERT INTO lab_photos (image, caption, icon, sort_order) VALUES
('images/lab-bench.jpg','Repair benches','fa fa-screwdriver-wrench',1),
('images/lab-microscope.jpg','Microscope workstation','fa fa-microscope',2),
('images/lab-apple.jpg','Apple device area','fa-brands fa-apple',3),
('images/lab-classroom.jpg','Training room','fa fa-chalkboard-user',4),
('images/lab-parts.jpg','Spare parts store','fa fa-memory',5),
('images/lab-testing.jpg','Final testing area','fa fa-clipboard-check',6);

-- ---------- ABOUT: tools ----------
INSERT INTO lab_tools (icon, title, body, sort_order) VALUES
('fa fa-microscope','Digital microscope','Shows tiny components and cracked solder joints on boards for precise repair.',1),
('fa fa-fire','Hot-air rework and soldering stations','Temperature-controlled tools to replace chips and connectors safely.',2),
('fa fa-bolt','Bench power supply','Powers a board in a controlled way and shows how much current it draws, which helps trace short circuits.',3),
('fa fa-wave-square','Multimeter and test equipment','Measures voltage, resistance and continuity to find exactly where a circuit fails.',4),
('fa fa-microchip','BIOS programmer','Reads, backs up and rewrites BIOS chips to recover machines that will not start.',5),
('fa fa-droplet','Ultrasonic cleaner','Removes corrosion and residue from boards after liquid damage.',6),
('fa fa-battery-half','Battery and charger testers','Check battery health and charger output before any part is replaced.',7),
('fa fa-hard-drive','Data backup and recovery tools','Copy your files safely before repair, and help recover them from failing drives.',8);

-- ---------- ABOUT: training modes ----------
INSERT INTO training_modes (icon, title, body, sort_order) VALUES
('fa fa-chalkboard-user','Physical classes','Learn in our lab with your own bench space, tools and a trainer next to you. Best for hands-on repair skills.',1),
('fa fa-video','Online classes','Live lessons with a trainer, demonstrations on camera and practice tasks you can do at home. Best for theory, fault finding and basic skills.',2),
('fa fa-users','Small groups','Small classes mean every learner gets time with the trainer and time on the bench.',3);

-- ---------- ABOUT: class times & fees ----------
INSERT INTO course_rates (mode, icon, duration, days, time_slot, fee, sort_order) VALUES
('online',  'fa fa-video',            '3 months', 'Monday-Friday', '4:00 am - 7:00 am',  5000.00, 1),
('physical','fa fa-chalkboard-user',  '3 months', 'Monday-Friday', '8:00 am - 12:00 pm', 25000.00, 2);

-- ---------- ABOUT: compliance ----------
INSERT INTO compliance_points (icon, title, body, sort_order) VALUES
('fa fa-user-shield','Your data stays private','We do not look through your files. We ask for a passcode only when a test needs it, and we handle personal information in line with applicable data protection law.',1),
('fa fa-file-signature','Written job cards and consent','Every device is logged with its condition and serial number. Nothing is repaired without your approval of the cause and the price.',2),
('fa fa-box-open','Honest about parts','We tell you whether a part is genuine or compatible, and what that means for your device.',3),
('fa fa-helmet-safety','Workshop and battery safety','Static-safe benches, safe handling of swollen batteries and tidy, ventilated work areas protect people and devices.',4),
('fa fa-recycle','Responsible e-waste','Old parts and dead batteries are kept apart from general waste for proper disposal.',5),
('fa-brands fa-apple','Independent provider','Insight Forge is an independent repair provider. Apple, Mac, iPhone and iPad are trademarks of Apple Inc.',6);

-- ---------- ABOUT: client-care timeline ----------
INSERT INTO client_care_steps (step_no, title, body) VALUES
(1,'Welcome and check-in','We listen to the problem, record the device''s condition and give you a job card.'),
(2,'Diagnosis','We find the real cause of the fault before touching anything permanent.'),
(3,'Clear quote','We explain the fault in plain words, with the price and the options, and wait for your approval.'),
(4,'Repair and updates','We repair carefully and keep you updated by call or WhatsApp if anything changes.'),
(5,'Full testing','We test the whole device before telling you it is ready.'),
(6,'Collection and aftercare','We show you the result, explain what was done and stay available if you have questions.');

-- ---------- ENROL: courses (edit these to match your real offerings) ----------
INSERT INTO courses (title, description, icon, sort_order) VALUES
('Basic Computer Skills','Learn how to use a computer: typing, files, internet and email, at your own pace.','fa fa-laptop',1),
('Laptop Repair Basics','Open, diagnose and repair laptops: screens, batteries, keyboards, storage and basic board work.','fa fa-screwdriver-wrench',2),
('Phone Repair Basics','Understand iPhone and Android repairs: screens, batteries, charging ports and water damage.','fa fa-mobile-screen',3),
('Advanced Board Repair','Micro-soldering, BIOS work and component-level repair under magnification.','fa fa-microchip',4);