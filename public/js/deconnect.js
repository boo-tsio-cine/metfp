document.addEventListener("DOMContentLoaded", () => {
    const deconnectButton = document.querySelector(".deconnecte"); // Bouton pour afficher la fenêtre
    const section = document.querySelector(".deconnexion"); // Section de déconnexion
    const overlay = document.querySelector(".overlay"); // Overlay
    const cancelButton = document.querySelector(".btn-cancel"); // Bouton "Annuler"

    // Afficher la section et l'overlay au clic sur le bouton "deconnecte"
    deconnectButton.addEventListener("click", () => {
        section.classList.add("active");
        overlay.classList.add("active");
    });

    // Fermer la fenêtre de confirmation au clic sur "Annuler"
    cancelButton.addEventListener("click", () => {
        section.classList.remove("active");
        overlay.classList.remove("active");
    });

    // Fermer la fenêtre si on clique sur l'overlay
    overlay.addEventListener("click", () => {
        section.classList.remove("active");
        overlay.classList.remove("active");
    });
});