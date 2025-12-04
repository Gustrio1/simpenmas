const input = document.getElementById("dropzone-file");
const previewImage = document.getElementById("preview-image");
const previewContainer = document.getElementById("preview-container");

input.addEventListener("change", (event) => {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src = e.target.result;
            previewImage.classList.remove("hidden");
            previewContainer.classList.add("hidden");
        };
        reader.readAsDataURL(file);
    }
});
