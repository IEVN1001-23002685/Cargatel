document.addEventListener("DOMContentLoaded", () => {
    const toggleButton = document.querySelector(".toggle");
    const navbarLinks = document.querySelector(".navbar-links");

    toggleButton.addEventListener("click", () => {
        navbarLinks.classList.toggle("active");
    });
});
