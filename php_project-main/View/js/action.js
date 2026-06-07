(function () {

    const TRANSITION_TIME = 800;

    function handleNavigation(e) {
        e.preventDefault();

        const target = this.dataset.href || this.href;
        if (!target) return;

        // Show loader
        const loader = document.getElementById('page-loader');
        if (loader) loader.classList.add('active');

        // Fade page
        document.body.classList.add('fade-out');

        // Redirect after delay
        setTimeout(() => {
            window.location.href = target;
        }, TRANSITION_TIME);
    }

    document.addEventListener("DOMContentLoaded", () => {

        // Hide loader on page load
        const loader = document.getElementById("page-loader");
        if (loader) {
            setTimeout(() => {
                loader.classList.add("hidden");
            }, 600);
        }

        // Attach navigation handler
        document.querySelectorAll(".nav-link-btn").forEach(btn => {
            btn.addEventListener("click", handleNavigation);
        });

    });

})();

