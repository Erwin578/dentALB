document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".mobile-menu").forEach((menu) => {
        menu.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", () => {
                menu.removeAttribute("open");
            });
        });
    });

    document.querySelectorAll("form").forEach((form) => {
        form.addEventListener("submit", (event) => {
            const password = form.querySelector("#password");
            const confirmation = form.querySelector("#confirm_password");

            if (password && confirmation && password.value !== confirmation.value) {
                event.preventDefault();
                confirmation.setCustomValidity("Fjalëkalimet nuk përputhen.");
                confirmation.reportValidity();
                return;
            }

            if (confirmation) {
                confirmation.setCustomValidity("");
            }
        });
    });

    document.querySelectorAll('input[type="password"]').forEach((input) => {
        input.addEventListener("input", () => {
            const confirmation = input.form?.querySelector("#confirm_password");
            if (confirmation) {
                confirmation.setCustomValidity(
                    confirmation.value && input.value !== confirmation.value
                        ? "Fjalëkalimet nuk përputhen."
                        : ""
                );
            }
        });
    });

    document.querySelectorAll('input[type="date"]').forEach((input) => {
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, "0");
        const day = String(today.getDate()).padStart(2, "0");
        input.min = `${year}-${month}-${day}`;
    });

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener("click", (event) => {
            const target = document.querySelector(link.getAttribute("href"));
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    });
});
