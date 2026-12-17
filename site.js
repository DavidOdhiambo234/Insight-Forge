/* =========================================================
   SHARED JS: include in the <head> of EVERY page:
       <script src="site.js"></script>
   Then, where the header and footer should appear, add:
       <script>siteHeader();</script>      (shop page: siteHeader({cart:true}))
       <script>siteFooter();</script>
   Edit the header, footer or your details ONCE, here,
   and every page updates.
   ========================================================= */

/* ---------- 1. YOUR DETAILS: edit these ---------- */
window.SITE = {
    phone: "+254 791567667",          // shown on the page
    phoneLink: "+254791567667",       // for tap-to-call (no spaces)
    whatsapp: "254791567667",         // digits only, with country code, no +
    email: "info@yourdomain.com",
    hours: "[8:00am-8:00pm]",
    address: "[Kajiado, Ongata Rongai next to Maasai lodge]",
    facebook: "https://www.facebook.com/",

    // Training classes (shown on the About and Enrol pages)
    onlineDays: "[Monday-Friday]",
    onlineTime: "[4:00 am-7:00am]",
    onlineFee: "[ksh 5000]",
    physicalDays: "[Monday-Friday]",
    physicalTime: "[8:00 am-12:00 pm]",
    physicalFee: "[ksh 25000]"
};

// Tell CSS that JavaScript is running (reveal animations depend on this)
document.documentElement.classList.add("js");

/* ---------- 2. Header and footer (one copy for the whole site) ---------- */
(function () {
    const S = window.SITE;

    // Which page are we on? ("index", "about", "shop" ...)
    function currentPage() {
        const file = location.pathname.split("/").pop().replace(/\.(html|php)$/, "");
        return file || "index";
    }

    // Put the HTML exactly where the calling <script> tag sits
    function insertHere(html) {
        const me = document.currentScript;
        if (me && me.parentNode) me.insertAdjacentHTML("beforebegin", html);
        else document.body.insertAdjacentHTML("afterbegin", html);
    }

    const NAV = [
        ["index.php", "Home", "fa fa-home"],
        ["about.php", "About"],
        ["services.php", "Services"],
        ["shop.php", "Shop"],
        ["team.php", "Team"]
    ];

    window.siteHeader = function (opts) {
        opts = opts || {};
        const page = currentPage();

        const link = (item) => {
            const href = item[0], label = item[1], icon = item[2];
            const active = href.replace(/\.(html|php)$/, "") === page;
            return '<li' + (active ? ' class="active"' : '') + '>' +
                '<a href="' + href + '"' + (active ? ' aria-current="page"' : '') + '>' +
                (icon ? '<i class="' + icon + '"></i> ' : '') + label + '</a></li>';
        };

        const items = NAV.slice(0, 5).map(link).join("");   // Home .. Team
        const cart = opts.cart
            ? '<li><a href="#" id="cart-icon" aria-label="Open cart">' +
              '<i class="ri-shopping-bag-line"></i><span class="cart-item-count"></span></a></li>'
            : "";

        insertHere(
            '<a class="skip-link" href="#main">Skip to content</a>' +
            '<header><div class="main">' +
            '<a href="index.php" class="mobile-brand">INSIGHT <span>FORGE</span></a>' +
            '<button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false"><i class="fa fa-bars"></i></button>' +
            '<nav><ul class="menu">' +
            items +
            '<li><a href="shop.php#spares">Laptop spares</a></li>' +
            '<li class="has-sub"><a href="#"><i class="fa fa-caret-down"></i> More contents</a>' +
            '<div class="sub-menu"><ul>' +
            '<li><a href="enroll.php">Enrol in a course</a></li>' +
            '<li><a href="sell.php">Sell your device</a></li>' +
            '<li><a href="index.php#faq">FAQ</a></li>' +
            '<li><a href="index.php#contact">Contact</a></li>' +
            '</ul></div></li>' +
            cart +
            '<li class="nav-cta"><a href="login.php">Login / Sign up</a></li>' +
            '</ul></nav></div></header>'
        );
    };

    window.siteFooter = function () {
        insertHere(
            '<footer class="site-footer"><div class="footer-grid">' +

            '<div class="footer-brand"><a href="index.php" class="brand">INSIGHT <span>FORGE</span></a>' +
            '<p>Laptop repair, spare parts and tech training. We fix the hard problems and teach you to handle the easy ones.</p></div>' +

            '<div><h4>Navigation</h4><ul>' +
            '<li><a href="about.php">About</a></li>' +
            '<li><a href="services.php">Services</a></li>' +
            '<li><a href="shop.php">Shop</a></li>' +
            '<li><a href="team.php">Team</a></li>' +
            '<li><a href="shop.php#spares">Laptop spares</a></li>' +
            '<li><a href="enroll.php">Enrol in a course</a></li>' +
            '<li><a href="index.php#faq">FAQ</a></li>' +
            '<li><a href="index.php#contact">Contact</a></li></ul></div>' +

            '<div><h4>Legal</h4><ul>' +
            '<li><a href="#">Privacy Policy</a></li>' +
            '<li><a href="#">Terms &amp; Conditions</a></li>' +
            '<li><a href="#">Disclaimer</a></li></ul></div>' +

            '<div><h4>Connect</h4><div class="social">' +
            '<a href="https://wa.me/' + S.whatsapp + '" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>' +
            '<a href="' + S.facebook + '" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>' +
            '<a href="tel:' + S.phoneLink + '" aria-label="Call us"><i class="fa fa-phone"></i></a>' +
            '<a href="mailto:' + S.email + '" aria-label="Email"><i class="fa-regular fa-envelope"></i></a></div>' +
            '<ul class="contact-list">' +
            '<li><i class="fa fa-phone"></i> <a href="tel:' + S.phoneLink + '">' + S.phone + '</a></li>' +
            '<li><i class="fa-regular fa-envelope"></i> <a href="mailto:' + S.email + '">' + S.email + '</a></li>' +
            '<li><i class="fa fa-clock"></i> ' + S.hours + '</li>' +
            '<li><i class="fa fa-location-dot"></i> ' + S.address + '</li></ul></div>' +

            '</div><div class="footer-bottom"><div class="inner">' +
            '<p>&copy; <span id="year">' + new Date().getFullYear() + '</span> Insight Forge. All rights reserved.</p>' +
            '<a href="#">Back to top <i class="fa fa-arrow-up"></i></a>' +
            '<p class="legal-note">Insight Forge is an independent repair provider. Apple, Mac, iPhone and iPad are trademarks of Apple Inc.</p>' +
            '</div></div></footer>'
        );
    };
})();

/* ---------- 3. Behaviour that runs once the page has loaded ---------- */
document.addEventListener("DOMContentLoaded", () => {

    /* ----- Mobile menu ----- */
    const toggle = document.querySelector(".nav-toggle");
    const menu = document.querySelector(".menu");

    if (toggle && menu) {
        const setOpen = (open) => {
            menu.classList.toggle("open", open);
            toggle.setAttribute("aria-expanded", String(open));
            const icon = toggle.querySelector("i");
            if (icon) icon.className = open ? "fa fa-xmark" : "fa fa-bars";
        };

        toggle.addEventListener("click", () => {
            setOpen(!menu.classList.contains("open"));
        });

        // Close the menu after choosing a normal link
        menu.querySelectorAll("a").forEach((link) => {
            if (!link.parentElement.classList.contains("has-sub") && link.id !== "cart-icon") {
                link.addEventListener("click", () => setOpen(false));
            }
        });

        // Back to desktop size: reset the menu
        window.matchMedia("(min-width: 801px)").addEventListener("change", (e) => {
            if (e.matches) setOpen(false);
        });
    }

    /* ----- "More contents" dropdown on touch screens ----- */
    const mobileQuery = window.matchMedia("(max-width: 800px)");
    document.querySelectorAll(".has-sub > a").forEach((link) => {
        link.addEventListener("click", (e) => {
            if (mobileQuery.matches) {
                e.preventDefault();
                link.parentElement.classList.toggle("open");
            }
        });
    });

    /* ----- Fill in your details wherever a page asks for them -----
       <span data-site="phone"></span>        shows SITE.phone
       <a data-site-href="tel|whatsapp|mail|facebook"></a>   sets the link */
    document.querySelectorAll("[data-site]").forEach((el) => {
        const key = el.dataset.site;
        if (window.SITE[key] !== undefined) el.textContent = window.SITE[key];
    });
    document.querySelectorAll("[data-site-href]").forEach((el) => {
        const links = {
            tel: "tel:" + window.SITE.phoneLink,
            whatsapp: "https://wa.me/" + window.SITE.whatsapp,
            mail: "mailto:" + window.SITE.email,
            facebook: window.SITE.facebook
        };
        const url = links[el.dataset.siteHref];
        if (url) el.href = url;
    });

    /* ----- Reveal elements as they scroll into view ----- */
    const items = document.querySelectorAll("[data-reveal]");
    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("in-view");
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15 }
        );
        items.forEach((el) => observer.observe(el));
    } else {
        items.forEach((el) => el.classList.add("in-view"));
    }

    /* ----- Booking form: saves to DB and opens WhatsApp ----- */
    const bookingForm = document.getElementById("booking-form");
    if (bookingForm) {
        bookingForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const set = bookingForm.dataset.whatsapp;
            const number = (!set || set === "auto") ? window.SITE.whatsapp : set;
            const data = new FormData(bookingForm);

            // 1. Save booking to database in the background
            fetch("api/book.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    name:    data.get("name"),
                    phone:   data.get("phone"),
                    service: data.get("service"),
                    message: data.get("message")
                })
            }).catch(() => {});

            // 2. Open WhatsApp
            const text =
                "Hello Insight Forge, I would like to book a service.\n" +
                "Name: " + data.get("name") + "\n" +
                "Phone: " + data.get("phone") + "\n" +
                "Service: " + data.get("service") + "\n" +
                "Details: " + (data.get("message") || "-");
            window.open(
                "https://wa.me/" + number + "?text=" + encodeURIComponent(text),
                "_blank",
                "noopener"
            );
            bookingForm.reset();
        });
    }

});