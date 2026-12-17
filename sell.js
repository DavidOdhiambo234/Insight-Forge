document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("sale-form");
    if (!form) return;

    const status = document.getElementById("sale-status");

    function buildMessage() {
        const d = new FormData(form);
        const accessories = d.getAll("acc").join(", ") || "None";
        return [
            "Hello Insight Forge, I would like to sell my device.",
            "",
            "--- About me ---",
            "Name: " + d.get("name"),
            "Phone: " + d.get("phone"),
            "Email: " + d.get("email"),
            "",
            "--- About the device ---",
            "Device type: " + d.get("deviceType"),
            "Brand and model: " + d.get("model"),
            "IMEI / Serial: " + d.get("serial"),
            "Year bought: " + d.get("yearBought"),
            "Condition: " + d.get("condition"),
            "Faults / description: " + d.get("faultDescription"),
            "Lock status: " + d.get("lockStatus"),
            "Accessories: " + accessories,
            "Asking price: " + (d.get("askingPrice") || "Not specified"),
            "Handover: " + d.get("handover"),
            "",
            "--- Proof & payout ---",
            "Proof of ownership: " + d.get("proofType"),
            "M-Pesa number: " + d.get("payoutPhone")
        ].join("\n");
    }

    function saveToDb() {
        const d = new FormData(form);
        const payload = {
            name:             d.get("name"),
            phone:            d.get("phone"),
            email:            d.get("email"),
            deviceType:       d.get("deviceType"),
            model:            d.get("model"),
            serial:           d.get("serial"),
            yearBought:       d.get("yearBought"),
            condition:        d.get("condition"),
            faultDescription: d.get("faultDescription"),
            lockStatus:       d.get("lockStatus"),
            accessories:      d.getAll("acc").join(", "),
            askingPrice:      d.get("askingPrice") || "",
            handover:         d.get("handover"),
            proofType:        d.get("proofType"),
            payoutPhone:      d.get("payoutPhone")
        };

        return fetch("api/sell.php", {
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

        const number = (window.SITE && window.SITE.whatsapp) || "254791567667";
        const url = "https://wa.me/" + number + "?text=" + encodeURIComponent(buildMessage());
        window.open(url, "_blank", "noopener");
        show("WhatsApp has opened with your sell request. Press Send there to complete it.");
    });

    // Send by email
    const emailBtn = document.getElementById("sale-email");
    if (emailBtn) {
        emailBtn.addEventListener("click", () => {
            if (!form.checkValidity()) { form.reportValidity(); return; }

            saveToDb();

            const subject = "Sell request: " + form.elements["deviceType"].value + " " + form.elements["model"].value;
            location.href = "mailto:" + window.SITE.email +
                "?subject=" + encodeURIComponent(subject) +
                "&body=" + encodeURIComponent(buildMessage());
            show("Your email app has opened with your sell request. Press Send there to complete it.");
        });
    }
});