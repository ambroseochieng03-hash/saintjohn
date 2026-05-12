function toggleSidebar(){
    document.querySelector('.sidebar').classList.toggle('active');
}

document.addEventListener("DOMContentLoaded", function () {
    const input = document.querySelector('input[type="file"]');

    if (input) {
        input.addEventListener("change", function () {

            const file = this.files[0];
            const preview = document.getElementById("preview");

            if (!file) return;

            if (file.type.startsWith("image/")) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.innerHTML = `<img src="${e.target.result}" style="max-width:200px;border-radius:10px;">`;
                };

                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = "📄 File selected: " + file.name;
            }
        });
    }
});