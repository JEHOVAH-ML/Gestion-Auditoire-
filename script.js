document.addEventListener("DOMContentLoaded", function () {
    const blocks = document.querySelectorAll(".stat-card, .quick-actions, .card, .message");

    blocks.forEach((block, index) => {
        block.style.opacity = "0";
        block.style.transform = "translateY(18px)";

        setTimeout(() => {
            block.style.transition = "0.55s ease";
            block.style.opacity = "1";
            block.style.transform = "translateY(0)";
        }, index * 90);
    });
});
