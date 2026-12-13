document.addEventListener("DOMContentLoaded", () => {
    const filterButtons = Array.from(document.querySelectorAll(".filter-btn"));
    const portfolioItems = Array.from(document.querySelectorAll(".portfolio-col"));
    const projectButtons = Array.from(document.querySelectorAll(".portfolio-img"));
    const modalElement = document.getElementById("imgModal");
    const modalImage = document.getElementById("modalImage");
    const modalInfo = document.getElementById("modalInfo");
    const previousButton = document.getElementById("prevBtn");
    const nextButton = document.getElementById("nextBtn");

    let activeProjects = [];
    let currentIndex = 0;

    function updateModal() {
        const project = activeProjects[currentIndex];
        const projectImage = project.querySelector("img");

        modalImage.src = project.dataset.img;
        modalImage.alt = projectImage.alt;
        modalInfo.textContent = `${project.dataset.categoryLabel} · ${project.dataset.title} · ${currentIndex + 1} / ${activeProjects.length}`;
        previousButton.disabled = activeProjects.length < 2;
        nextButton.disabled = activeProjects.length < 2;
    }

    function showAdjacentProject(direction) {
        if (activeProjects.length < 2) {
            return;
        }

        currentIndex = (currentIndex + direction + activeProjects.length) % activeProjects.length;
        updateModal();
    }

    filterButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const filter = button.dataset.filter;

            filterButtons.forEach((filterButton) => {
                const isActive = filterButton === button;
                filterButton.classList.toggle("active", isActive);
                filterButton.setAttribute("aria-pressed", String(isActive));
            });

            portfolioItems.forEach((item) => {
                const isVisible = filter === "all" || item.dataset.category === filter;
                item.classList.toggle("d-none", !isVisible);
            });
        });
    });

    projectButtons.forEach((button) => {
        button.addEventListener("click", () => {
            activeProjects = projectButtons.filter((project) => project.dataset.cat === button.dataset.cat);
            currentIndex = activeProjects.indexOf(button);
            updateModal();
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        });
    });

    previousButton.addEventListener("click", () => showAdjacentProject(-1));
    nextButton.addEventListener("click", () => showAdjacentProject(1));

    document.addEventListener("keydown", (event) => {
        if (!modalElement.classList.contains("show")) {
            return;
        }

        if (event.key === "ArrowRight") {
            event.preventDefault();
            showAdjacentProject(1);
        } else if (event.key === "ArrowLeft") {
            event.preventDefault();
            showAdjacentProject(-1);
        }
    });
});
