/**
 * NETASSET — Dashboard
 * Page-specific JavaScript
 */

document.addEventListener("DOMContentLoaded", () => {
    initDashboard();
});

function initDashboard() {
    initDashboardCards();
}

/**
 * Dashboard card interactions
 */
function initDashboardCards() {
    const cards = document.querySelectorAll(
        ".dashboard-category-card, .dashboard-master-card",
    );

    cards.forEach((card) => {
        card.addEventListener("mouseenter", () => {
            card.classList.add("is-hovered");
        });

        card.addEventListener("mouseleave", () => {
            card.classList.remove("is-hovered");
        });
    });
}
