document.addEventListener("DOMContentLoaded", function () {

    const templateButtons = document.querySelectorAll(
        ".load-template-btn"
    );

    templateButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const templateId = this.dataset.templateId;

            if (!templateId) {
                return;
            }

            window.location.href =
                "/editor?template=" +
                encodeURIComponent(templateId);

        });

    });

});