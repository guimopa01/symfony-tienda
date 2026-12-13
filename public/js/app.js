//Immediately-Invoked Function Expression (IIFE)
(function () {
    // Este es el id de la ventana modal
    const infoProduct = $("#infoProduct");

    // Evento click en todos los enlaces del producto con clase `open-info-product`
    $("a.open-info-product").click(function (event) {
        // Nos prevenimos de que el enlace no recargue la página
        event.preventDefault();

        // Hemos añadido el atributo `data-id` para poder saber que producto pedir 
        const id = $(this).attr('data-id');
        // Esta es la ruta a la api
        const href = `/api/productos/${id}`;
        fetch(href)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // Cuando devuelve los datos, `data` tiene los datos en json y ya puedo
                // sustituir la plantilla con los datos correctos
                $(infoProduct).find("#productName").text(data.name);
                $(infoProduct).find("#productPrice").text(data.price);
                $(infoProduct).find("#productImage").attr("src", "/img/" + data.photo);

                // Mostrar la ventana
                //infoProduct.modal('show');
                bootstrap.Modal.getOrCreateInstance(infoProduct[0]).show();
            })
            .catch(error => {
                console.error('Error al cargar el producto:', error);
            });
    });
    // La ventana tiene un botón con la clase `closeInfoProduct` que haremos que esconda la modal
    $(".closeInfoProduct").click(function (e) {
        //infoProduct.modal('hide');
        bootstrap.Modal.getOrCreateInstance(infoProduct[0]).hide();
        // data-bs-dismiss="modal" En open y close de infoproduct y cart si no funciona el boton
    });

    const cartModal = $("#cart-modal");

    $("a.open-cart-product").click(function (event) {
        event.preventDefault();

        const id = $(this).attr("data-id");
        fetch("/cart/add", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8"
            },
            body: new URLSearchParams({ id })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                cartModal.find(".name").text(data.name);
                cartModal.find("img").attr("src", "/img/" + data.photo).attr("alt", data.name);
                cartModal.find("#quantity").val(data.quantity).data("id", data.id);
                $("#cart-total-items").text(data.totalItems);
                //cartModal.modal('show');
                bootstrap.Modal.getOrCreateInstance(cartModal[0]).show();
            })
            .catch(error => {
                console.error("Error al añadir el producto al carrito:", error);
            });
    });

    $(".closeCart").click(function (e) {
        //cartModal.modal("hide");
        bootstrap.Modal.getOrCreateInstance(cartModal[0]).hide();
    });

    cartModal.find(".update").click(function (event) {
        event.preventDefault();

        const input = cartModal.find("#quantity");
        const id = input.data("id");
        const cantidad = Number(input.val());

        if (!id || !Number.isInteger(cantidad) || cantidad < 1) {
            console.error("El ID o la cantidad no son válidos.");
            return;
        }

        fetch("/cart/products/update", {
            method: "PATCH",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ id: Number(id), cantidad })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                input.val(data.quantity);
                $("#cart-total-items").text(data.totalItems);
            })
            .catch(error => {
                console.error("Error al actualizar la cantidad:", error);
            });
    });

    $(".remove-from-cart").click(function (event) {
        event.preventDefault();

        const id = Number($(this).data("id"));

        if (!Number.isInteger(id) || id < 1) {
            console.error("El ID del producto no es válido.");
            return;
        }

        fetch("/cart/delete", {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ id })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                const item = $(`#item-${id}`);

                item.hide("slow", function () {
                    item.remove();

                    if ($(".cart-item").length === 0) {
                        $("#empty-cart").removeClass("d-none");
                    }
                });

                $("#cart-total").text(`Total ${data.totalCart} €`);
                $("#cart-total-items").text(data.totalItems);
            })
            .catch(error => {
                console.error("Error al eliminar el producto del carrito:", error);
            });
    });

})();
