import Dropzone from "dropzone";

// Only initialize Dropzone if a dropzone element exists on the page.
const dropzoneElement = document.querySelector('.dropzone');

if (dropzoneElement) {
    const dropzone = new Dropzone(dropzoneElement, {
        dictDefaultMessage: "Sube aquí tu imagen",
        acceptedFiles: ".png, .jpg, .jpeg, .gif",
        addRemoveLinks: true,
        dictRemoveFile: "Borrar archivo",
        maxFiles: 1,
        uploadMultiple: false,

        init: function () {
            const imagenInput = document.querySelector('[name="imagen"]');
            if (imagenInput && imagenInput.value && imagenInput.value.trim()) {
                const imagenPublicada = {};
                imagenPublicada.size = 1234;
                imagenPublicada.name = imagenInput.value;
                this.options.addedfile.call(this, imagenPublicada);
                this.options.thumbnail.call(this, imagenPublicada,
                    `/uploads/${imagenPublicada.name}`);
                imagenPublicada.previewElement.classList.add("dz-success");
                imagenPublicada.previewElement.classList.add("dz-complete");
            }
        }
    });

    dropzone.on("success", function (file, response) {
        const imagenInput = document.querySelector('[name="imagen"]');
        if (imagenInput) {
            imagenInput.value = response.imagen;
        }
    });

    dropzone.on("removedfile", function () {
        const imagenInput = document.querySelector('[name="imagen"]');
        if (imagenInput) {
            imagenInput.value = "";
        }
    });
}