document.addEventListener("DOMContentLoaded", () => {
    // Cek apakah step dikirim dari Blade
    if (
        typeof window.currentStep === "undefined" ||
        window.currentStep === null
    ) {
        console.warn("currentStep tidak ditemukan");
        return;
    }

    const step = window.currentStep;

    // ID form harus mengikuti pola: form-step-1, form-step-2, dst
    const formId = `form-step-${step}`;
    const form = document.getElementById(formId);

    if (!form) {
        console.error("Form tidak ditemukan untuk:", formId);
        return;
    }

    // Ambil semua input yang wajib
    const requiredFields = form.querySelectorAll(
        "input[required], textarea[required], select[required]"
    );

    // Target lingkaran dan teks persen
    const circle = document.querySelector(`#stepCircle${step}`);
    const percentText = circle ? circle.querySelector(".progress-text") : null;

    function updateProgress() {
        let filled = 0;

        requiredFields.forEach((field) => {
            if (field.value.trim() !== "") filled++;
        });

        const total = requiredFields.length;
        const percent = total > 0 ? Math.round((filled / total) * 100) : 0;

        // Update text persen
        if (percentText) {
            percentText.textContent = percent + "%";
        }

        // Update warna lingkaran berdasarkan progress
        if (circle) {
            if (percent === 100) {
                circle.classList.remove("bg-gray-200", "text-gray-600");
                circle.classList.add("bg-green-500", "text-dark");
            } else {
                circle.classList.remove("bg-green-500", "text-white");
                circle.classList.add("bg-gray-200", "text-gray-600");
            }
        }
    }

    // Jalankan realtime saat input berubah
    requiredFields.forEach((field) => {
        field.addEventListener("input", updateProgress);
    });

    // Hitung ulang saat halaman dibuka
    updateProgress();
});
