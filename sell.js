/* Sell-a-device page: checks the form and sends the details by WhatsApp or email.
   Photos, proof of ownership and ID are sent afterwards in the same chat. */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("sale-form");
    if (!form) return;
    const status = document.getElementById("sale-status");

    const show = (text, bad) => { status.textContent = text; status.className = "form-status show" + (bad ? " bad" : ""); };
    const phoneOk = (v) => /^(\+?254|0)[71]\d{8}$/.test(String(v).replace(/[\s-]/g, ""));

    function buildMessage() {
        const d = new FormData(form);
        return [
            "Hello Insight Forge, I would like to sell a device.",
            "",
            "Name: " + d.get("name"),
            "Phone: " + d.get("phone"),
            "Email: " + d.get("email"),
            "",
            "Device: " + d.get("deviceType") + " - " + d.get("model"),
            "IMEI / serial: " + d.get("serial"),
            "Year bought: " + d.get("yearBought"),
            "Condition: " + d.get("condition"),
            "Faults: " + d.get("faultDescription"),
            "Lock status: " + d.get("lockStatus"),
            "Comes with: " + (d.getAll("acc").join(", ") || "nothing extra"),
            "Asking price: " + (d.get("askingPrice") || "-"),
            "Handover: " + d.get("handover"),
            "",
            "Proof of ownership: " + d.get("proofType"),
            "M-Pesa number for payment: " + d.get("payoutPhone"),
            "",
            "I confirm I am the lawful owner. I will send photos of the device, my proof of ownership and my ID in this chat."
        ].join("\n");
    }

    function valid() {
        if (!form.checkValidity()) { form.reportValidity(); return false; }
        if (!phoneOk(form.elements["phone"].value) || !phoneOk(form.elements["payoutPhone"].value)) {
            show("Please enter valid phone numbers, for example 0712 345 678.", true);
            return false;
        }
        return true;
    }

    // Send on WhatsApp
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        if (!valid()) return;
        window.open("https://wa.me/" + window.SITE.whatsapp + "?text=" + encodeURIComponent(buildMessage()), "_blank", "noopener");
        show("WhatsApp has opened with your request. Press Send, then send your device photos, proof of ownership and ID in the same chat.");
    });

    // Send by email
    document.getElementById("sale-email").addEventListener("click", () => {
        if (!valid()) return;
        location.href = "mailto:" + window.SITE.email +
            "?subject=" + encodeURIComponent("Device sale request: " + form.elements["model"].value) +
            "&body=" + encodeURIComponent(buildMessage());
        show("Your email app has opened. Press Send, and attach your device photos, proof of ownership and ID to the email.");
    });
});