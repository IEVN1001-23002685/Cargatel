document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll("button[data-url]");

    buttons.forEach((btn) => {
        btn.addEventListener("click", function () {
            const url = this.getAttribute("data-url");
            window.location.href = url;
        });
    });
});
