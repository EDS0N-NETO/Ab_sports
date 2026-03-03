
document.addEventListener("DOMContentLoaded", function () {
    const removeButtons = document.querySelectorAll(".btn-remove");

    removeButtons.forEach(button => {
        button.addEventListener("click", function (e) {
            if (!confirm("Tens a certeza que queres remover este item?")) {
                e.preventDefault();
            }
        });
    });
});
