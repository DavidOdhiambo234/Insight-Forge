/* Services page: filter the fault cards by device type and search them */
document.addEventListener("DOMContentLoaded", () => {
    const cards = Array.from(document.querySelectorAll(".fault-card"));
    const buttons = Array.from(document.querySelectorAll(".filter-btn"));
    const search = document.getElementById("fault-search");
    const empty = document.getElementById("fault-empty");
    const count = document.getElementById("fault-count");
    if (!cards.length) return;

    let category = "all";

    function apply() {
        const query = (search.value || "").trim().toLowerCase();
        let shown = 0;

        cards.forEach((card) => {
            const matchType = category === "all" || card.dataset.cat === category;
            const matchText = !query || card.textContent.toLowerCase().includes(query);
            const show = matchType && matchText;
            card.hidden = !show;
            if (show) shown++;
        });

        empty.classList.toggle("show", shown === 0);
        count.textContent = shown === 0
            ? ""
            : "Showing " + shown + " of " + cards.length + " common faults";
    }

    buttons.forEach((btn) => {
        btn.addEventListener("click", () => {
            category = btn.dataset.filter;
            buttons.forEach((b) => b.classList.toggle("active", b === btn));
            apply();
        });
    });

    search.addEventListener("input", apply);

    // Optional deep link: services.html?type=apple or ?type=pc
    const type = new URLSearchParams(location.search).get("type");
    if (type === "apple" || type === "pc") {
        const target = buttons.find((b) => b.dataset.filter === type);
        if (target) target.click();
    }

    apply();
});