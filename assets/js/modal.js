document.addEventListener("DOMContentLoaded", function () {
    // Get all modal buttons
    const modalBtns = document.querySelectorAll(".modal-btn");

    // Attach click event listeners to modal buttons
    modalBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            const modalId = btn.dataset.modalId;
            openModal(modalId);
        });
    });

    // Function to open the modal
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        const overlay = modal.querySelector(".modal-overlay");
        const closeBtns = modal.querySelectorAll(".close-btn");

        // Attach click event listeners to close the modal
        overlay.addEventListener("click", closeModal);
        closeBtns.forEach((btn) => {
            btn.addEventListener("click", closeModal);
        })

        function closeModal() {
            const modal = document.getElementById(modalId);
            const overlay = modal.querySelector(".modal-overlay");

            modal.classList.remove("open");
            overlay.classList.remove("open");
            if (modal.classList.contains("bottom-to-top")) {
                document.body.style.overflow = "auto";
                document.body.style.paddingInlineStart = "0";
            }
        }


        // Open the modal
        modal.classList.add("open");
        overlay.classList.add("open");
        if (modal.classList.contains("bottom-to-top")) {
            document.body.style.overflow = "hidden";
            document.body.style.paddingInlineStart = "6px";
        }
    }
});

// Function to close the modal
function closeDialog(modalId) {
    const modal = document.getElementById(modalId);
    const overlay = modal.querySelector(".modal-overlay");

    modal.classList.remove("open");
    overlay.classList.remove("open");
    if (modal.classList.contains("bottom-to-top")) {
        document.body.style.overflow = "auto";
        document.body.style.paddingInlineStart = "0";
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const overlay = modal.querySelector(".modal-overlay");
    modal.classList.remove("open");
    overlay.classList.remove("open");
    if (modal.classList.contains("bottom-to-top")) {
        document.body.style.overflow = "auto";
        document.body.style.paddingInlineStart = "0";
    }
    let event = new CustomEvent("modalClosed", {
        detail: { modalId: modalId },
    });
    document.dispatchEvent(event);
}
