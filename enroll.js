/* Enrolment page: choose a course, check the form, save to DB and send via WhatsApp or email */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("enroll-form");
    if (!form) return;

    const course = form.elements["course"];
    const status = document.getElementById("enroll-status");

    // The "Apply for this course" buttons choose the course in the form
    document.querySelectorAll("[data-course]").forEach((btn) => {
        btn.addEventListener("click", () => { course.value = btn.dataset.course; });
    });
    const wanted = new URLSearchParams(location.search).get("course");
    if (wanted) course.value = wanted;

    // The month picker cannot choose a month in the past
    const start = form.elements["start"];
    if (start) {
        const now = new Date();
        start.min = now.getFullYear() + "-" + String(now.getMonth() + 1).padStart(2, "0");
    }

    function buildMessage() {
        const d = new FormData(form);
        return [
            "Hello Insight Forge, I would like to apply for a hardware course.",
            "",
            "Name: " + d.get("name"),
            "Email: " + d.get("email"),
            "Phone: " + d.get("phone"),
            "Town: " + d.get("town"),
            "",
            "Course: " + d.get("course"),
            "Class type: " + d.get("mode"),
            "Preferred start: " + (d.get("start") || "-"),
            "Experience: " + d.get("level"),
            "Has a device to practise on: " + d.get("device"),
            "Why I want to join: " + (d.get("why") || "-"),
            "Heard about us from: " + (d.get("hear") || "-")
        ].join("\n");
    }

    function saveToDb() {
        const d = new FormData(form);
        const payload = {
            name:   d.get("name"),
            email:  d.get("email"),
            phone:  d.get("phone"),
            town:   d.get("town"),
            course: d.get("course"),
            mode:   d.get("mode"),
            start:  d.get("start") || "",
            level:  d.get("level"),
            device: d.get("device"),
            why:    d.get("why") || "",
            hear:   d.get("hear") || ""
        };
        return fetch("api/enroll.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        }).catch(() => {});
    }

    function show(text) {
        status.textContent = text;
        status.classList.add("show");
    }

    // Send on WhatsApp
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        if (!form.checkValidity()) { form.reportValidity(); return; }

        saveToDb();

        const url = "https://wa.me/" + window.SITE.whatsapp + "?text=" + encodeURIComponent(buildMessage());
        window.open(url, "_blank", "noopener");
        show("WhatsApp has opened with your application. Press Send there to complete it.");
    });

    // Send by email
    document.getElementById("enroll-email").addEventListener("click", () => {
        if (!form.checkValidity()) { form.reportValidity(); return; }

        saveToDb();

        const subject = "Course application: " + form.elements["course"].value;
        location.href = "mailto:" + window.SITE.email +
            "?subject=" + encodeURIComponent(subject) +
            "&body=" + encodeURIComponent(buildMessage());
        show("Your email app has opened with your application. Press Send there to complete it.");
    });
});