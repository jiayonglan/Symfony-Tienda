// Immediately-Invoked Function Expression (IIFE)
(function () {
    // Actualiza el total de productos de la barra de navegación
    function updateTotalItems(total) {
        $("#totalItems").text(`(${total})`);
    }

    // ---------- Ventana "ver producto" ----------
    const infoProduct = $("#infoProduct");

    $(document).on("click", "a.open-info-product", function (event) {
        event.preventDefault();

        const id = $(this).attr("data-id");

        fetch(`/api/productos/${id}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                infoProduct.find("#productName").text(data.name);
                infoProduct.find("#productPrice").text(data.price);
                infoProduct.find("#productImage").attr("src", "/img/" + data.photo);
                infoProduct.modal("show");
            })
            .catch(error => {
                console.error("Error al cargar el producto:", error);
            });
    });

    $(".closeInfoProduct").click(function () {
        infoProduct.modal("hide");
    });

    // ---------- Ventana del carro ----------
    const cartModal = $("#cart-modal");

    // Añadir al carro
    $(document).on("click", "a.open-cart-product", function (event) {
        event.preventDefault();

        const id = $(this).attr("data-id");

        fetch("/cart/add", {
            method: "POST",
            body: new URLSearchParams({ id: id })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                cartModal.attr("data-id", data.id);
                cartModal.find("img").attr("src", "/img/" + data.photo);
                cartModal.find(".name").text(data.name);
                cartModal.find("#quantity").val(data.quantity);

                updateTotalItems(data.totalItems);

                cartModal.modal("show");
            })
            .catch(error => {
                console.error("Error al añadir al carro:", error);
            });
    });

    // Actualizar la cantidad (botón Update de la ventana)
    $(document).on("click", "#cart-modal .update", function (event) {
        event.preventDefault();

        const id = cartModal.attr("data-id");
        const quantity = cartModal.find("#quantity").val();

        fetch("/cart/update", {
            method: "PATCH",
            body: new URLSearchParams({ id: id, quantity: quantity })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // Mostramos la cantidad real guardada
                cartModal.find("#quantity").val(data.quantity);
                updateTotalItems(data.totalItems);
            })
            .catch(error => {
                console.error("Error al actualizar el carro:", error);
            });
    });

    $(".closeCart").click(function () {
        cartModal.modal("hide");
    });

    // ---------- Página del carro: eliminar producto ----------
    $(document).on("click", "a.remove-item", function (event) {
        // El enlace no debe recargar la página
        event.preventDefault();

        const id = $(this).attr("data-id");

        fetch("/cart/delete", {
            method: "DELETE",
            body: new URLSearchParams({ id: id })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // Quitamos el producto con efecto
                $(`#item-${id}`).hide("slow", function () {
                    $(this).remove();
                });

                // Total del carro con el mismo formato que en Twig (1.234,50)
                const total = Number(data.totalCart).toLocaleString("de-DE", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                $("#totalCart").text(`Total ${total} €`);

                updateTotalItems(data.totalItems);
            })
            .catch(error => {
                console.error("Error al eliminar del carro:", error);
            });
    });
})();