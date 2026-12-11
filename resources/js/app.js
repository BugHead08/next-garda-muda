import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');

    anchorLinks.forEach((link) => {
        link.addEventListener("click", (e) => {
            const targetId = link.getAttribute("href");

            if (!targetId || targetId === "#") return;

            const targetEl = document.querySelector(targetId);

            if (targetEl) {
                e.preventDefault();

                targetEl.scrollIntoView({
                    behavior: "smooth",
                });
            }
        });
    });

    const pendaftaranForm = document.querySelector(
        'form[action*="proses-daftar"], form.js-pendaftaran-form'
    );

    if (pendaftaranForm) {
        const waInput = pendaftaranForm.querySelector(
            'input[name="no_whatsapp"]'
        );

        const submitBtn = pendaftaranForm.querySelector(
            'button[type="submit"]'
        );

        if (waInput) {
            waInput.addEventListener("input", () => {
                waInput.value = waInput.value.replace(/[^\d]/g, "");
            });
        }

        pendaftaranForm.addEventListener("submit", (e) => {
            if (waInput) {
                const nomor = waInput.value.trim();

                const isValidWa = /^(08|62)\d{8,13}$/.test(nomor);

                if (!isValidWa) {
                    e.preventDefault();

                    alert(
                        "Masukkan nomor WhatsApp yang valid (contoh: 081234567890)."
                    );

                    waInput.focus();
                    return;
                }
            }

            if (submitBtn) {
                submitBtn.disabled = true;

                submitBtn.dataset.originalText = submitBtn.innerHTML;

                submitBtn.innerHTML =
                    '<i class="bi bi-hourglass-split"></i> Mengirim...';
            }
        });
    }
});