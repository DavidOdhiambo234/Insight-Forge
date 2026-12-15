/* =========================================================
   SHARED JS: include on every page with
   <script src="site.js"></script>   (inside <head>)
   ========================================================= */

// Tell CSS that JavaScript is running (reveal animations depend on this)
document.documentElement.classList.add("js");

document.addEventListener("DOMContentLoaded", () => {

    /* ---------- 1. Mobile menu ---------- */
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
            if (!link.parentElement.classList.contains("has-sub")) {
                link.addEventListener("click", () => setOpen(false));
            }
        });

        // Back to desktop size: reset the menu
        window.matchMedia("(min-width: 801px)").addEventListener("change", (e) => {
            if (e.matches) setOpen(false);
        });
    }

    /* ---------- 2. "More contents" dropdown on touch screens ---------- */
    const mobileQuery = window.matchMedia("(max-width: 800px)");
    document.querySelectorAll(".has-sub > a").forEach((link) => {
        link.addEventListener("click", (e) => {
            if (mobileQuery.matches) {
                e.preventDefault();
                link.parentElement.classList.toggle("open");
            }
        });
    });

    /* ---------- 3. Reveal elements as they scroll into view ---------- */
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

    /* ---------- 4. Booking form: opens WhatsApp with the details filled in ---------- */
    const bookingForm = document.getElementById("booking-form");
    if (bookingForm) {
        bookingForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const number = bookingForm.dataset.whatsapp;   // set in index.html
            const data = new FormData(bookingForm);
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

    /* ---------- 5. Footer year updates itself ---------- */
    const year = document.getElementById("year");
    if (year) year.textContent = new Date().getFullYear();
});