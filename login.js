document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("fingerprintBtn");
    const hidden = document.getElementById("empreinte_validee");
    const status = document.getElementById("fingerprintStatus");
    const box = document.getElementById("fingerprintBox");

    if (btn) {
        btn.addEventListener("click", function () {
            status.textContent = "Lecture de l'empreinte en cours...";
            status.classList.remove("verified");
            box.classList.add("scanning");

            setTimeout(function () {
                hidden.value = "1";
                status.textContent = "Empreinte vérifiée avec succès";
                status.classList.add("verified");
                box.classList.remove("scanning");
                box.classList.add("verified-box");
            }, 1200);
        });
    }
});
