let imgModalReturnFocus = null;

function openImgModal(src, alt, trigger) {
    const modal = document.getElementById("materialSampleModal");
    const modalImg = document.getElementById("imgModalContent");

    modalImg.src = src;
    modalImg.alt = alt;
    imgModalReturnFocus = trigger;
    modal.style.display = "flex";
    modal.setAttribute("aria-hidden", "false");
    document.body.classList.add("image-modal-open");
    modal.querySelector(".img-modal-close").focus();
}

function closeImgModal() {
    const modal = document.getElementById("materialSampleModal");
    const modalImg = document.getElementById("imgModalContent");
    modal.style.display = "none";
    modal.setAttribute("aria-hidden", "true");
    modalImg.removeAttribute("src");
    modalImg.alt = "";
    document.body.classList.remove("image-modal-open");

    if (imgModalReturnFocus && document.contains(imgModalReturnFocus)) {
        imgModalReturnFocus.focus();
    }

    imgModalReturnFocus = null;
}

document.addEventListener("DOMContentLoaded", function () {
    const serviceMenu = document.querySelector(".service-menu");
    const activeService = serviceMenu && serviceMenu.querySelector(".active-service");

    if (serviceMenu && activeService && window.matchMedia("(max-width: 767.98px)").matches) {
        const sidePadding = Math.max(0, (serviceMenu.clientWidth - activeService.offsetWidth) / 2);
        serviceMenu.style.paddingLeft = `${sidePadding}px`;
        serviceMenu.style.paddingRight = `${sidePadding}px`;

        const menuBounds = serviceMenu.getBoundingClientRect();
        const activeBounds = activeService.getBoundingClientRect();
        serviceMenu.scrollLeft += activeBounds.left - menuBounds.left - (menuBounds.width - activeBounds.width) / 2;
    }

    const imageModal = document.getElementById("materialSampleModal");
    if (imageModal) {
        const closeButton = imageModal.querySelector(".img-modal-close");

        document.querySelectorAll(".swatch-preview").forEach((button) => {
            button.addEventListener("click", () => {
                const image = button.querySelector("img");
                openImgModal(image.src, image.alt, button);
            });
        });

        closeButton.addEventListener("click", closeImgModal);
        imageModal.addEventListener("click", (event) => {
            if (event.target === imageModal) {
                closeImgModal();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (imageModal.getAttribute("aria-hidden") === "true") {
                return;
            }

            if (event.key === "Escape") {
                closeImgModal();
            } else if (event.key === "Tab") {
                event.preventDefault();
                closeButton.focus();
            }
        });
    }

    const carouselElement = document.getElementById("carouselTema");
    const playbackToggle = document.getElementById("carouselPlaybackToggle");
    if (carouselElement && playbackToggle) {
        const carousel = bootstrap.Carousel.getOrCreateInstance(carouselElement);
        let isPaused = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        function updatePlaybackControl() {
            playbackToggle.setAttribute("aria-label", isPaused ? "Riprendi la presentazione" : "Metti in pausa la presentazione");
            playbackToggle.querySelector("i").className = isPaused ? "bi bi-play-fill" : "bi bi-pause-fill";
        }

        if (isPaused) {
            carousel.pause();
        }

        updatePlaybackControl();
        playbackToggle.addEventListener("click", () => {
            isPaused = !isPaused;
            if (isPaused) {
                carousel.pause();
            } else {
                carousel.cycle();
            }
            updatePlaybackControl();
        });
    }
});

// Validazione form contatti
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById('contattiForm');
    if (!form) {
        return;
    }

    const fields = [
        document.getElementById('nome'),
        document.getElementById('email'),
        document.getElementById('telefono'),
        document.getElementById('messaggio'),
    ];

    function validateField(field) {
        const value = field.value.trim();
        let valid = false;

        if (field.id === 'nome') {
            valid = value.length >= 2 && value.length <= 100;
        } else if (field.id === 'email') {
            valid = value.length <= 254 && field.checkValidity();
        } else if (field.id === 'telefono') {
            const digits = value.replace(/[^0-9]/g, '');
            valid = /^\+?[0-9\s().-]{6,29}$/.test(value) && digits.length >= 7 && digits.length <= 15;
        } else if (field.id === 'messaggio') {
            valid = value.length >= 10 && value.length <= 3000;
        }

        field.classList.toggle("is-invalid", !valid);
        field.classList.toggle("is-valid", valid);
        field.setAttribute("aria-invalid", String(!valid));
        return valid;
    }

    fields.forEach((field) => {
        field.addEventListener("blur", () => {
            field.dataset.touched = "true";
            validateField(field);
        });

        field.addEventListener("input", () => {
            if (field.dataset.touched === "true") {
                validateField(field);
            }
        });
    });

    form.addEventListener("submit", function (event) {
        const invalidFields = fields.filter((field) => !validateField(field));
        if (invalidFields.length > 0) {
            event.preventDefault();
            invalidFields[0].focus();
        }
    });

});

