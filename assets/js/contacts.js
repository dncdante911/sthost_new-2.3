document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contactForm");
    const status = document.getElementById("formStatus");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        status.textContent = "Відправка...";
        status.className = "form-status";

        let formData = new FormData(form);

        try {
            let res = await fetch("/pages/api/send-contact.php", {
                method: "POST",
                body: formData
            });
            let data = await res.json();

            if (data.success) {
                status.textContent = "✅ Повідомлення надіслано!";
                status.classList.add("success");
                form.reset();
            } else {
                status.textContent = "❌ Помилка: " + data.message;
                status.classList.add("error");
            }
        } catch {
            status.textContent = "❌ Помилка з'єднання";
            status.classList.add("error");
        }
    });

    // Завантаження статусу серверів
    document.querySelectorAll(".server-card").forEach(async card => {
        let location = card.dataset.location;
        let res = await fetch(`/pages/api/server-status.php?location=${location}`);
        let data = await res.json();
        let indicator = card.querySelector(".status-indicator");
        let text = card.querySelector(".status-text");

        if (data.status === "online") {
            indicator.classList.remove("offline");
            indicator.classList.add("online");
            text.textContent = "Онлайн";
        } else {
            indicator.classList.remove("online");
            indicator.classList.add("offline");
            text.textContent = "Офлайн";
        }
    });
});
