const tooltipTriggerList = document.querySelectorAll(
    '[data-bs-toggle="tooltip"]'
);
const tooltipList = [...tooltipTriggerList].map(
    (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
);

(() => {
    "use strict";

    const forms = document.querySelectorAll(".needs-validation");
    Array.from(forms).forEach((form) => {
        form.addEventListener(
            "submit",
            function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add("was-validated");
            },
            false
        );
    });
})();

let EUREuro = new Intl.NumberFormat("de-DE", {
    style: "currency",
    currency: "EUR",
});

jQuery(function($) {
    var trending = $("#RowTrending");
    var base_url = trending.attr("data-api");

    if (base_url !== undefined) {
        var url = base_url + "get_top_trending_products_html";
        getTopTrendingProductsCat("*", url);
    }
});

function TopTrendingProductsCat(filter, base_url) {
    var url = base_url + "get_top_trending_products_html";
    getTopTrendingProductsCat(filter, url);
}

function getTopTrendingProductsCat(filter = "*", url) {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var trending = $("#RowTrending");
    var appurl = trending.attr("data-url");
    var reviews = trending.attr("data-reviews");
    var available = trending.attr("data-available");
    var addtocart = trending.attr("data-addtocart");
    var shopnow = trending.attr("data-shopnow");
    var coin = trending.attr("data-coin");
    var locale = trending.attr("data-locale");
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    $.ajax({
        url: url,
        type: "POST",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: {
            _token: csrfToken,
            category_id: filter,
            appurl: appurl,
            reviews: reviews,
            available: available,
            addtocart: addtocart,
            coin: coin,
            locale: locale,
            shopnow: shopnow,
        },
        dataType: "TEXT",
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            var trending = $("#RowTrending");
            trending.empty();
            trending.height(450);
            trending.html(data);
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function quickview_js(base_url, product_id, coin, locale) {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var url = base_url + "get_product_data_html/" + product_id;
    var reviews = $('meta[name="lang-reviews"]').attr("content");
    var addtocart = $('meta[name="lang-addtocart"]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr("content");

    $.ajax({
        url: url,
        type: "POST",
        data: {
            _token: _token,
            reviews: reviews,
            addtocart: addtocart,
            coin: coin,
            locale: locale,
        },
        dataType: "text",
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (html) {
            $("#quickview_modal").empty();
            $("#quickview_modal").append(html);

            const quickviewModal = new bootstrap.Modal(
                document.getElementById("quickview_modal")
            );
            quickviewModal.show();
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function liveToast(body = "Welcome", title = "Verdeyvida.com") {
    const liveToast = document.getElementById("liveToast");
    const toast = bootstrap.Toast.getOrCreateInstance(liveToast);

    $(".toast-title").html(title);
    $(".toast-body").html(body);

    toast.show();
}

function quantity_js(
    key,
    name_label,
    operador,
    unit_price_label,
    price_label,
    product_id,
    min_amount
) {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    var quantity = $("." + name_label)
        .val()
        .toString()
        .trim();
    var unitPrice = $("." + unit_price_label)
        .val()
        .toString()
        .trim()
        .replace("€", "");
    var price = 0;

    if (quantity == undefined || quantity == "") {
        $("#dialog-modal .modal-body p").empty();
        $("#dialog-modal .modal-body p").append(
            "Introduzca una cantidad valida!"
        );
        dialogModal.show();

        return false;
    }

    if (operador === "+") quantity++;
    if (operador === "-")
        if (quantity === 0) quantity = 0;
        else quantity--;

    if (parseInt(quantity) == 0) {
        $("#dialog-modal .modal-body p").empty();
        $("#dialog-modal .modal-body p").append(
            "Introduzca una cantidad valida!"
        );
        dialogModal.show();

        $(".decrese-" + key).attr("disabled", true);
        $("." + name_label).val(1);

        return false;
    }

    if (parseInt(quantity) <= min_amount) {
        $(".decrese-" + key).attr("disabled", true);
        $("." + name_label).val(parseInt(min_amount));

        return false;
    }

    loadingModal.show();

    if (parseInt(quantity) > min_amount) {
        $(".decrese-" + key).removeAttr("disabled");
    }

    if (Number.isNaN(Number.parseFloat(quantity))) {
        quantity = 0;
        loadingModal.hide();
    } else {
        quantity = Number.parseFloat(quantity);

        if (cart_update(key, product_id, quantity)) {
            $("." + name_label).val(quantity);
            unitPrice = Number.parseFloat(unitPrice);
            price = quantity * unitPrice;
            $("." + price_label).val(EUREuro.format(price.toString()));

            shipping_costs();

            total_calcule();

            loadingModal.hide();
        } else {
            loadingModal.hide();
            liveToast("Error en la actualización de la cesta");
        }
    }
}

function quantity_details(name_label, operador) {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var quantity = $("." + name_label)
        .val()
        .toString()
        .trim();

    if (Number.isNaN(Number.parseFloat(quantity))) {
        quantity = 0;
    } else {
        loadingModal.show();

        quantity = Number.parseFloat(quantity);
        if (operador === "+") quantity++;
        if (operador === "-")
            if (quantity === 0) quantity = 0;
            else quantity--;

        $("." + name_label).val(quantity.toString());
        loadingModal.hide();
    }
}

function cart_update(key, product_id, quantity) {
    var response = false;
    let span_minimum_sale = $(".span_minimum_sale").text();
    let span_is_from = $(".span_is_from").text();
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    $.ajax({
        url: "/cart_update",
        type: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
        },
        data: JSON.stringify({
            product_id: product_id,
            quantity: quantity,
            span_minimum_sale: span_minimum_sale,
            span_is_from: span_is_from,
        }),
        dataType: "json",
        async: false,
        beforeSend: function () {},
        success: function (data) {
            console.log("update cart");

            if (data.update == 1) {
                response = true;
            }

            if (data.sales == 1) {
                $("#check_out").removeAttr("disabled");
            } else {
                $("#check_out").attr("disabled", true);
            }

            $("#notify").empty();
            $("#notify").append(data.html_category);
            $("#notify").append(data.html_brand);
        },
        complete: function () {},
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });

    return response;
}

function total_calcule() {
    var total_prices = document.getElementsByName("total_price[]");
    var unit_price = document.getElementsByName("unit_price[]");
    var total = 0;
    var sub_total = 0;
    var descuentos = 0;

    if ($("input:text[name=descuentos]").val() != undefined) {
        var descuentos = parseFloat(
            $("input:text[name=descuentos]")
                .val()
                .toString()
                .replace("€", "")
                .replace(",", ".")
                .trim()
        );
    }

    var portes_gratis = parseFloat(
        $("input:text[name=portesgratis]")
            .val()
            .toString()
            .replace("€", "")
            .replace(",", ".")
            .trim()
    );

    for (let i = 0; i < total_prices.length; i++) {
        var tprecio = parseFloat(
            total_prices[i].value
                .toString()
                .replace("€", "")
                .replace(",", ".")
                .trim()
        );
        var uprice = parseFloat(
            unit_price[i].value
                .toString()
                .replace("€", "")
                .replace(",", ".")
                .trim()
        );

        sub_total = sub_total + tprecio;
    }

    $("input:text[name=subtotal]").val(EUREuro.format(sub_total));

    total = sub_total - descuentos + portes_gratis;
    $("input:text[name=total]").val(EUREuro.format(total));
}

function favorite(product_id, variations_id) {
    var response = false;
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    $.ajax({
        url: "/favorite",
        type: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
        },
        data: {
            _token: csrfToken,
            product_id: product_id,
            variations_id: variations_id,
        },
        dataType: "json",
        async: false,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            if (data == 1) response = true;
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function valida() {
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    $("#dialog-modal .modal-body p").empty();

    if ($("input[name='full_name']").val() === "") {
        $("#dialog-modal .modal-body p").append("Introduzca nombre completo");
        dialogModal.show();
        return false;
    }
    if ($("input[name='email']").val() === "") {
        $("#dialog-modal .modal-body p").append("Introduzca email o correo");
        dialogModal.show();
        return false;
    }
    if ($("input[name='phone']").val() === "") {
        $("#dialog-modal .modal-body p").append("Introduzca teléfono");
        dialogModal.show();
        return false;
    }
}

function disabled_billing(value) {
    $("input[name='billing_first_name']").prop("disabled", value);
    $("input[name='billing_last_name']").prop("disabled", value);
    $("input[name='billing_phone']").prop("disabled", value);
    $("input[name='billing_address_1']").prop("disabled", value);
    $("input[name='billing_postcode']").prop("disabled", value);

    if (value) {
        $("#billing_country").attr("disabled", "disabled");
        $("#billing_state").attr("disabled", "disabled");
        $("#billing_city").attr("disabled", "disabled");
    } else {
        $("#billing_country").removeAttr("disabled");
        $("#billing_state").removeAttr("disabled");
        $("#billing_city").removeAttr("disabled");
    }

    $("input[name='billing_nif']").prop("disabled", value);
    $("input[name='billing_company']").prop("disabled", value);
}

disabled_billing(true);

$("#equal_addresses").on("change", function (event) {
    if (this.checked) {
        $(".list-billing").fadeOut(1000);
        disabled_billing(true);
    } else {
        $(".list-billing").fadeIn(1000);
        disabled_billing(false);
    }
});

$("#submitBilling").on("submit", function (event) {
    if (valida() === false) {
        event.stopPropagation();
        return false;
    }

    $("#cart-billing").submit();
});

function billing_address() {
    var response = null;
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    $.ajax({
        type: "POST",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        url: "/billing_address",
        data: { _token: _token },
        processData: false,
        contentType: false,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (html) {},
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });

    return response;
}

function billing_address_delete() {
    var response = null;
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    $.ajax({
        type: "POST",
        url: "/billing_address_delete",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: { _token: csrfToken },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (html) {},
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });

    return response;
}

$("input[name='full_name']").on("change", function (event) {
    $("input[name='shipping_full_name']").val($(this).val());
    $("input[name='billing_full_name']").val($(this).val());
});

$("#cart-shipping").on("submit", function (event) {
    if (valida() === false) {
        event.stopPropagation();
        return false;
    }

    $("input[name='billing_email']").val($("input[name='email']").val());
    $("input[name='billing_phone']").val($("input[name='phone']").val());
    $("input[name='equal_addresses']").val($("#equal_addresses").val());
});

function shipping_address() {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var formData = new FormData($("#cart-shipping")[0]);
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    formData.append(
        "billing_full_name",
        $('input[name="billing_full_name"]').val()
    );
    formData.append("billing_email", $('input[name="billing_email"]').val());
    formData.append("billing_phone", $('input[name="billing_phone"]').val());
    formData.append("_token", $('meta[name="csrf-token"]').attr("content"));

    $.ajax({
        type: "POST",
        url: "/shipping_address",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (html) {
            $("#list-shipping").empty();
            $("#list-shipping").append(html);
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function shipping_address_delete(key) {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    $.ajax({
        type: "POST",
        url: "/shipping_address_delete",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: { _token: _token, key: key },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (html) {
            $("#list-shipping").empty();
            $("#list-shipping").append(html);
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function cities_html(api, tag) {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));

    $.ajax({
        type: "GET",
        url: api + "get_cities_html/" + tag.value,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (html) {
            if (tag.name == "shipping_country") {
                var shipping_city = $(".shipping_city");
                shipping_city.empty();
                shipping_city.append("");
                shipping_city.append(html);
            }
            if (tag.name == "billing_country") {
                var billing_city = $(".billing_city");
                billing_city.empty();
                billing_city.append("");
                billing_city.append(html);
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function provinces_html(api, tag) {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));

    $.ajax({
        type: "GET",
        url: api + "get_provinces_html/" + tag.value,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (html) {
            if (tag.name == "shipping_country") {
                var shipping_state = $(".shipping_state");
                shipping_state.empty();
                shipping_state.append("");
                shipping_state.append(html);
            }
            if (tag.name == "billing_country") {
                var billing_state = $(".billing_state");
                billing_state.empty();
                billing_state.append("");
                billing_state.append(html);
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function delivery_forecast() {
    if (valida() === false) return false;

    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    $.ajax({
        url: "/delivery_forecast",
        type: "POST",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: { _token: _token },
        dataType: "JSON",
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            var delivery_forecast = $(".delivery_forecast p");
            if (data === null) {
                var dialogModal = new bootstrap.Modal(
                    document.getElementById("dialog-modal")
                );
                delivery_forecast.text("Sin dirección.");
                $("#dialog-modal .modal-body p").append(
                    "Debe introducir una dirrección de envio."
                );
                dialogModal.show();
            } else {
                delivery_forecast.text(data);
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

// function shipping_costs() {
//     var dialogModal = new bootstrap.Modal(
//         document.getElementById("dialog-modal")
//     );
//     var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
//     var _token = $('meta[name="csrf-token"]').attr("content");
//     var billing_state = $('input[name="billing_state"]').val();
//     var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

//     $.ajax({
//         type: "POST",
//         url: "/shipping_costs",
//         headers: {
//             "Content-Type": "application/json",
//             "X-CSRF-TOKEN": csrfToken,
//         },
//         data: { _token: csrfToken, billing_state: billing_state },
//         beforeSend: function () {
//             loadingModal.show();
//         },
//         success: function (data) {
//             var response = JSON.parse(data);
//             var shipping_costs = $(".gastosenvio");
//             var message = "";

//             shipping_costs.html(
//                 EUREuro.format(response.shipping_cost.toString())
//             );

//             if (!response.client)
//                 message = "Debe introducir los datos del cliente";
//             if (!response.shipping) {
//                 if (message != "") message += " y ";
//                 message += "Debe introducir los datos de la dirección de envío";
//             }
//             if (message != "") {
//                 $("#dialog-modal .modal-body p").empty();
//                 $("#dialog-modal .modal-body p").append(message);
//                 dialogModal.show();
//             }
//         },
//         complete: function () {
//             loadingModal.hide();
//         },
//         error: function (xhr, status) {
//             console.log(xhr + " " + status);
//         },
//     });
// }

function valida_process_order() {
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    $.ajax({
        type: "POST",
        url: "/valida_process_order",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: { _token: csrfToken },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            var resp = JSON.parse(data);

            if (resp.client && resp.shipping && resp.billing) {
                $("#formprocess").trigger("submit");
            } else {
                var message = "";

                if (!resp.client) {
                    message = "Debe cargar los datos del cliente";
                } else {
                    if (!resp.shipping) {
                        message = "Debe cargar la dirección de envio";
                    } else {
                        if (!resp.billing) {
                            message = "Debe cargar la dirección de facturación";
                        }
                    }
                }

                if (message != "") {
                    $("#dialog-modal .modal-body p").text(message);
                    dialogModal.show();
                }
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function details_add_cart(url, variations_id, product_id) {
    var href = url + "/cart_add/" + product_id + "/" + variations_id;
    $("#details_add_cart").attr("href", href);
}

function details_variation(url, variations_id, product_id) {
    var elements = $(".product_info");
    var href = url + "/cart_add/" + product_id + "/" + variations_id;

    elements.each(function () {
        if (parseInt(this.id) === variations_id) {
            $(this).removeAttr("hidden");
            $(this).css("display", "block");
        } else {
            $(this).css("display", "none");
        }
    });

    $("#details_add_cart").attr("href", href);
}

/**
 * Suscriber newletter
 */
$("#send-subscriber-form").on("submit", function (event) {
    event.preventDefault();
    event.stopPropagation();

    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    var formData = new FormData($("#send-subscriber-form")[0]);
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    $.ajax({
        type: "POST",
        url: "/send_subscriber",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (response) {
            var data = JSON.parse(response);
            var message = "";

            if (data.status === true)
                message = "¡Casi hemos terminado! <br/><br/>" + data.message + ".";
            else
                message = "¡A ocurrido un error! <br/><br/>" + data.message + ".";

            $("#dialog-modal .modal-body p").html(message);
            dialogModal.show();
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
});

function shipping_costs()
{
    var dialogModal = new bootstrap.Modal(document.getElementById("dialog-modal"));
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var _token = $('meta[name="csrf-token"]').attr("content");
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    let billing_country = $(".billing_country option:selected").val();
    let billing_state = $(".billing_state option:selected").val();

    if (billing_country===null || billing_country==="") {
        $("#dialog-modal .modal-body p").empty();
        $("#dialog-modal .modal-body p").append("Seleccione una país!");
        dialogModal.show();
        return false;
    }

    if (billing_state===null || billing_state==="") {
        $("#dialog-modal .modal-body p").empty();
        $("#dialog-modal .modal-body p").append("Seleccione la provincia!");
        dialogModal.show();
        return false;
    }

    $.ajax({
        type: "POST",
        url: "/shipping_costs",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: {
            billing_country: billing_country,
            billing_state: billing_state,
        },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            var response = JSON.parse(data);

            var shipping_costs = $(".gastosenvio");
            shipping_costs.val(
                EUREuro.format(response.shipping_cost.toString())
            );
            console.log(response);

            var subtotal = $(".subtotal");
            var descuentos = $(".descuentos");
            var total = $(".total");

            total_n =
                parseFloat(
                    subtotal.val() === null
                        ? 0
                        : subtotal
                              .val()
                              .toString()
                              .replace("€", "")
                              .replace(".", "")
                              .replace(",", ".")
                              .trim()
                ) +
                parseFloat(
                    shipping_costs.val() === null
                        ? 0
                        : shipping_costs
                              .val()
                              .toString()
                              .replace("€", "")
                              .replace(".", "")
                              .replace(",", ".")
                              .trim()
                ) -
                parseFloat(
                    descuentos.val() === undefined
                        ? 0
                        : descuentos
                              .val()
                              .toString()
                              .replace("€", "")
                              .replace(".", "")
                              .replace(",", ".")
                              .trim()
                );
            total.val(EUREuro.format(total_n.toFixed(2)));
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function user_confirmation() {
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    var dialogModalCartNew = new bootstrap.Modal(
        document.getElementById("dialog-modal-cart-new"),
        true
    );
    var dialogModalCartLogin = new bootstrap.Modal(
        document.getElementById("dialog-modal-cart-login"),
        true
    );
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var _token = $('meta[name="csrf-token"]').attr("content");
    const email = $("#email").val();

    if (email === undefined || email === "") {
        $("#dialog-modal .modal-body p").html(
            "Introduzca su diercción de email"
        );
        dialogModal.show();

        return false;
    }

    $.ajax({
        type: "POST",
        url: "/user_confirmation",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: {
            _token: csrfToken,
            email: email,
        },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            var message = "";
            var response = JSON.parse(data);

            if (!response.login) {
                if (response.user_store != null)
                    message += "Se encuentra registrado en la tienda";
                if (response.user_store == null)
                    message += "No se encuentra registrado en la tienda";
                if (response.customer != null)
                    message += ", asi como es cliente de mundoenverde";
                if (response.customer_shipping != null)
                    message += ", y posee dirección de envío.";

                if (response.customer != null) {
                    $('input[name="shipping_first_name"]').val(
                        response.customer.billing_first_name
                    );
                    $('input[name="shipping_last_name"]').val(
                        response.customer.billing_last_name
                    );
                    $('input[name="shipping_phone"]').val(
                        response.customer.billing_phone
                    );
                    $('input[name="shipping_address_1"]').val(
                        response.customer.billing_address_1
                    );
                    $('input[name="shipping_postcode"]').val(
                        response.customer.billing_postcode
                    );
                    $('input[name="shipping_country"]').val(
                        response.customer.billing_country
                    );
                    $('input[name="shipping_state"]').val(
                        response.customer.billing_state
                    );
                    $('input[name="shipping_city"]').val(
                        response.customer.billing_city
                    );
                    $('input[name="shipping_nif"]').val(
                        response.customer.billing_nif
                    );
                    $('input[name="shipping_company"]').val(
                        response.customer.billing_company
                    );
                }

                if (response.user_store != null) {
                    $("#dialog-modal-cart-new #message").html(message);
                    $("#dialog-modal-cart-login #email_signin").val(email);
                    dialogModalCartLogin.show();
                } else {
                    $("#dialog-modal-cart-new #message").html(message);
                    dialogModalCartNew.show();
                }
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function card_add_prod(
    min_amount,
    multiple,
    tag_quantity,
    msg_1,
    msg_2,
    variations_id
) {
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal"),
        true
    );
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var resp = true;

    loadingModal.show();

    quantity = parseFloat($("#" + tag_quantity.toString() + "").val());

    if (min_amount != "") {
        min_amount = parseFloat(min_amount);
        if (quantity < min_amount) {
            $("#dialog-modal .modal-body p").empty();
            $("#dialog-modal .modal-body p").append(
                "" + msg_1.toString() + ": " + min_amount.toString()
            );

            resp = false;

            loadingModal.hide();
            dialogModal.show();
        }
    }

    if (resp) {
        if (multiple != "") {
            multiple = parseFloat(multiple);
            let division = quantity % multiple;
            if (division != 0) {
                $("#dialog-modal .modal-body p").empty();
                $("#dialog-modal .modal-body p").append(
                    "" + msg_2.toString() + ": " + multiple.toString()
                );

                resp = false;

                loadingModal.hide();
                dialogModal.show();
            }
        }
    }

    if (resp) {
        // Remove onsubmit="return false;" if present, then submit the form
        $("#form_card_add_prod_" + variations_id)
            .removeAttr("onsubmit")
            .trigger("submit");
    }
}

/**
 * Validación simple con Bootstrap
 */
$("#create_account").on("click", function (event) {
    var form = document.getElementById('form-user-create');

    // Use Bootstrap native validation
    if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
        form.classList.add('was-validated');
        return;
    }

    // AJAX validation
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var dialogModal = new bootstrap.Modal(document.getElementById("dialog-modal"));
    var email = $('#form-user-create input[name="email"]').val();
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    $.ajax({
        type: "POST",
        url: "/user_confirmation",
        headers: { "X-CSRF-TOKEN": csrfToken },
        data: { _token: csrfToken, email: email },
        beforeSend: function () { loadingModal.show(); },
        success: function (response) {
            var data = JSON.parse(response);
            var exist = data.user_store != null;

            if (exist) {
                // Set modal background color
                $("#dialog-modal .modal-content");
                $("#dialog-modal .modal-body");

                var message = `
                              El email ${email} ya está en uso. Inicia sesión para acceder a tu cuenta o restablece la contraseña`;

                $("#dialog-modal .modal-body p").html(message);
                dialogModal.show();
            } else {
                $("#form-user-create").trigger("submit");
            }
        },
        complete: function () { loadingModal.hide(); },
        error: function (xhr, status) { console.log(xhr + " " + status); }
    });
});

function galery() {
    var galeryModal = new bootstrap.Modal(
        document.getElementById("galery-modal")
    );
    galeryModal.show();
}

function galery_image(url, name) {
    $("#box_main").attr("src", url);
    $("#variation_name").html(name);
}

/**
 * Notification stock.
 */
function notification_stock(sku, variations_id, id) {
    var notificationStockModal = new bootstrap.Modal(document.getElementById("notification-stock-modal"));
    $("#id").val(id);
    $("#sku").val(sku);
    $("#variations_id").val(variations_id);
    notificationStockModal.show();
}

/**
 * Send stock notification.
 */
$("#add-notification-stock-form").on("submit", function (event){
    event.preventDefault();
    event.stopPropagation();

    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var dialogModal = new bootstrap.Modal(document.getElementById("dialog-modal"));
    const send_notification_stock_form = document.querySelector("#add-notification-stock-form");
    const formData = new FormData(send_notification_stock_form);
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    $("#notification-stock-modal").modal("hide");
    $.ajax({
        type: "POST",
        url: "/add_notification_stock",
        headers: {"X-CSRF-TOKEN": csrfToken,},
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            var message = "";
            message += '<div class="mb-3 border-bottom">';
            message += '<p class="lead">'+$("#title_perfect").text()+'.</p>';
            message += "</div>";
            message += '<div class="mb-3 border-bottom">';
            message += '<p class="lead">'+data.message+'.</p>';
            message += "</div>";
            $("#dialog-modal .modal-body").html(message);
            dialogModal.show();
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
});

$("#update_password").on("click", function () {
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );

    if (
        $("#confirm_password").val().toString().trim() ==
        $("#password").val().toString().trim()
    ) {
        $("#formUpdatePassword").trigger("submit");
    } else {
        $("#dialog-modal .modal-body p").html(
            "Las contraseñas son diferentes!"
        );
        dialogModal.show();
    }
});

function login_check_out() {
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    $.ajax({
        type: "POST",
        url: "/login_checkout",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
            email: $('input[name="email_signin"]').val(),
            password: $('input[name="password_signin"]').val(),
        },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            if (data != null && data != "null") {
                debugger;

                var response = JSON.parse(data);

                if (response.customer != null) {
                    $('input[name="shipping_first_name"]').val(
                        response.customer.billing_first_name
                    );
                    $('input[name="shipping_last_name"]').val(
                        response.customer.billing_last_name
                    );
                    $('input[name="shipping_phone"]').val(
                        response.customer.billing_phone
                    );
                    $('input[name="shipping_address_1"]').val(
                        response.customer.billing_address_1
                    );
                    $('input[name="shipping_postcode"]').val(
                        response.customer.billing_postcode
                    );
                    $('input[name="shipping_country"]').val(
                        response.customer.billing_country
                    );
                    $('input[name="shipping_state"]').val(
                        response.customer.billing_state
                    );
                    $('input[name="shipping_city"]').val(
                        response.customer.billing_city
                    );
                    $('input[name="shipping_nif"]').val(
                        response.customer.billing_nif
                    );
                    $('input[name="shipping_company"]').val(
                        response.customer.billing_company
                    );
                }

                $("#closeDialogModalCartLogin").trigger("click");
            } else {
                $("#dialog-modal .modal-body").html(
                    "Usuario o contraseña incorrecta!"
                );
                dialogModal.show();
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
}

function total() {
    const product = parseFloat(
        $("#td_products").html().trim() != undefined
            ? $("#td_products")
                  .html()
                  .replace("€", "")
                  .replace(".", "")
                  .replace(",", ".")
                  .trim()
            : 0
    );
    const discounts = parseFloat(
        $("#td_discounts").html() != undefined
            ? $("#td_discounts")
                  .html()
                  .replace("€", "")
                  .replace(".", "")
                  .replace(",", ".")
                  .trim()
            : 0
    );
    const free_shipping = parseFloat(
        $("#td_free_shipping").html() != undefined
            ? $("#td_free_shipping")
                  .html()
                  .replace("€", "")
                  .replace(".", "")
                  .replace(",", ".")
                  .trim()
            : 0
    );
    const managementcosts = parseFloat(
        $("#td_managementcosts").html() != undefined
            ? $("#td_managementcosts")
                  .html()
                  .replace("€", "")
                  .replace(".", "")
                  .replace(",", ".")
                  .trim()
            : 0
    );

    return product - discounts + free_shipping + managementcosts;
}

function select_payment(payment) {
    // Tarjetas de credito y debito
    if (payment === 1) {
        if ($('input[name="payment"]').val() != payment)
            $('input[name="payment"]').val(payment);
        else $('input[name="payment"]').val("");
    }

    // Paypal
    if (payment === 2) {
        if ($('input[name="payment"]').val() != payment) {
            const paypal_comission = parseFloat(
                $('input[name="paypal_comission"]').val() != undefined
                    ? $('input[name="paypal_comission"]')
                          .val()
                          .toString()
                          .trim()
                    : 0
            );

            $('input[name="payment"]').val(payment);

            if (paypal_comission > 0) {
                $("#tr_managementcosts").removeClass("d-none");
                $("#td_managementcosts").html(
                    EUREuro.format(paypal_comission.toString())
                );
                // Selecciona el número en la etiqueta HTML y lo convierte a número flotante
                var total_n = parseFloat(
                    $("#total_n")
                        .html()
                        .replace("€", "")
                        .replace(".", "")
                        .replace(",", ".")
                        .trim()
                );
                console.log(total_n);
                total_n = total_n + paypal_comission;
                $("#total_n").html(EUREuro.format(total_n.toString()));
            }
        } else {
            $('input[name="payment"]').val("");
            $("#td_managementcosts").html(EUREuro.format("0"));
            $("#tr_managementcosts").addClass("d-none");
            $("#total_n").html(EUREuro.format(total().toString()));
        }
    }

    // Transferencia
    if (payment === 3) {
        if ($('input[name="payment"]').val() != payment)
            $('input[name="payment"]').val(payment);
        else $('input[name="payment"]').val("");
    }

    // Contrareembolso
    if (payment === 4) {
        if ($('input[name="payment"]').val() != payment) {
            const cashdelivery_comission = parseFloat(
                $('input[name="cashdelivery_comission"]').val() != undefined
                    ? $('input[name="cashdelivery_comission"]')
                          .val()
                          .toString()
                          .trim()
                    : 0
            );

            $('input[name="payment"]').val(payment);

            if (cashdelivery_comission > 0) {
                $("#tr_managementcosts").removeClass("d-none");
                $("#td_managementcosts").html(
                    EUREuro.format(cashdelivery_comission.toString())
                );
                var total_n = parseFloat(
                    $("#total_n")
                        .html()
                        .replace("€", "")
                        .replace(".", "")
                        .replace(",", ".")
                        .trim()
                );
                total_n = total_n + cashdelivery_comission;
                $("#total_n").html(EUREuro.format(total_n.toString()));
            }
        } else {
            $('input[name="payment"]').val("");
            $("#td_managementcosts").html(EUREuro.format("0"));
            $("#tr_managementcosts").addClass("d-none");
            $("#total_n").html(EUREuro.format(total().toString()));
        }
    }
}

//anterior
// $("#apply_voucher").on("click", function () {
//     var dialogModal = new bootstrap.Modal(
//         document.getElementById("dialog-modal")
//     );
//     var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
//     var code = $("#code_voucher").val().toString().trim();
//     var csrfToken = document
//         .querySelector('meta[name="csrf-token"]')
//         .getAttribute("content");

//     if (code === undefined || code === "") {
//         $("#dialog-modal .modal-body").html(
//             "Introduzca un código de cupon valido!"
//         );
//         dialogModal.show();
//         return false;
//     }

//     $.ajax({
//         type: "POST",
//         url: "/apply_voucher",
//         headers: {
//             "X-CSRF-TOKEN": csrfToken,
//         },
//         data: {
//             code: code,
//         },
//         beforeSend: function () {
//             loadingModal.show();
//         },
//         success: function (data) {
//             const response = JSON.parse(data);

//             if (response == null) {
//                 $("#dialog-modal .modal-body").html(
//                     "Cupon no valído o vencido. <br> Verificar!"
//                 );
//                 dialogModal.show();
//             } else {
//                 if (response.discount_type == "fixed_cart") {
//                     $('input[name="descuentos"]').val(response.amount);
//                 } else if (response.discount_type == "percent") {
//                     const subtotal = parseFloat(
//                         $('input[name="subtotal"]').val()
//                     );
//                     const amount = response.amount;
//                     var descuentos = subtotal * (amount / 100);

//                     $('input[name="descuentos"]').val(
//                         EUREuro.format(descuentos.toString())
//                     );
//                     $(".tr-discounts").removeClass("d-none");

//                     total_calcule();
//                 }
//             }
//         },
//         complete: function () {
//             loadingModal.hide();
//         },
//         error: function (xhr, status) {
//             console.log(xhr + " " + status);
//         },
//     });
// });

$("#apply_voucher").on("click", function () {
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var code = $("#code_voucher").val().toString().trim();
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    if (code === undefined || code === "") {
        $("#dialog-modal .modal-body").html(
            "Introduzca un código de cupon valido!"
        );
        dialogModal.show();
        return false;
    }

    $.ajax({
        type: "POST",
        url: "/applyCoupon",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: {
            code: code,
        },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            data = JSON.parse(data);
            console.log(data);

            // Si la respuesta tiene un mensaje, mostrarlo
            if (data.message && data.amount == undefined) {
                $("#dialog-modal .modal-body").html(data.message);
                dialogModal.show();
                return;
            }

            // Lógica anterior si no hay mensaje
            if (data.discount_type == "fixed_cart") {
                $('input[name="descuentos"]').val(data.amount);
            } else if (data.discount_type == "percent") {
                const subtotal = parseFloat($('input[name="subtotal"]').val());
                const amount = data.amount;
                var descuentos = subtotal * (amount / 100);

                $('input[name="descuentos"]').val(
                    EUREuro.format(descuentos.toString())
                );
                $(".tr-discounts").removeClass("d-none");

                total_calcule();
            }
            $("#dialog-modal .modal-body").html(data.message);
            dialogModal.show();
            return;
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            // Intenta mostrar el mensaje de error del backend
            let message = "Error desconocido.";
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.message) {
                    message = response.message;
                }
            } catch (e) {
                // Si no es JSON, deja el mensaje por defecto
            }
            $("#dialog-modal .modal-body").html(message);
            dialogModal.show();
        },
    });
});

/////
// Procesar pago TPV Virtual BBVA.
//
$("#pay_tpv_bbva").on("click", function () {
    const dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    const loadingModal = new bootstrap.Modal(
        document.getElementById("loading")
    );
    const amount = $("#amount").val();
    const coin = $("#coin").val();
    const order = $("#order").val();
    const locale = $("#locale").val();
    const payment = $("#payment_id").val();
    var csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    $.ajax({
        type: "POST",
        url: "/trigger_pet_tpv_bbva",
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
        data: {
            amount: amount.replace(/\./g, ""),
            coin: coin,
            order: order,
            languaje: locale,
            payment: payment,
        },
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (data) {
            const response = JSON.parse(data);
            var message = null;

            if (response == null) {
                message =
                    "Hubo un error, intentelo de nuevo o consulte con el administrador del sistema a travez del formulario de contacto!";
                $("#dialog-modal .modal-body").html(message);
                dialogModal.show();
            } else {
                if (
                    response.Ds_SignatureVersion === undefined ||
                    response.Ds_SignatureVersion === null ||
                    response.Ds_SignatureVersion === "" ||
                    response.Ds_MerchantParameters === undefined ||
                    response.Ds_MerchantParameters === null ||
                    response.Ds_MerchantParameters === "" ||
                    response.Ds_Signature === undefined ||
                    response.Ds_Signature === null ||
                    response.Ds_Signature === "" ||
                    response.url === undefined ||
                    response.url === null ||
                    response.url === ""
                ) {
                    message =
                        "Hubo un error, intentelo de nuevo o consulte con el administrador del sistema a travez del formulario de contacto!";
                    $("#dialog-modal .modal-body").html(message);
                    dialogModal.show();
                } else {
                    $('input[name="Ds_SignatureVersion"]').val(
                        response.Ds_SignatureVersion
                    );
                    $('input[name="Ds_MerchantParameters"]').val(
                        response.Ds_MerchantParameters
                    );
                    $('input[name="Ds_Signature"]').val(response.Ds_Signature);

                    $("#formTPVirtualBBVA").attr("action", response.url);
                    $("#formTPVirtualBBVA").submit();
                }
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
});

/**
 * Procesar cart
 */
//$('#  ').on('click', function()
function cart_proccess() {
    var dialogModal = new bootstrap.Modal(
        document.getElementById("dialog-modal")
    );
    const payment = $("#payment").val();

    if (payment === undefined || payment === "") {
        $("#dialog-modal .modal-body").html(
            "Elija la forma de pago para luego procesar el pedido!"
        );
        dialogModal.show();
        return false;
    }

    $("#formCartProcess").submit();
}

/**
 * Habilite content editable.
 */
function habilitar_content_editable() {
    const loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    loadingModal.show();

    $('#btnHabilitarContentEditable').removeClass('d-block');
    $('#btnHabilitarContentEditable').addClass('d-none');
    $('#btnDeshabilitarContentEditable').removeClass('d-none');
    $('#btnDeshabilitarContentEditable').addClass('d-block');

    $('#content_body').addClass('border border-success');
    $('#content_body').attr('contenteditable');

    var content_body = document.getElementById('content_body');
    var elems = content_body.querySelectorAll('div');
    for (const elem of elems){
        elem.contentEditable = true;
        elem.classList.add('border', 'border-success');
    }

    loadingModal.hide();
}

/**
 * Deshabilitar content editable.
 */
function deshabilitar_content_editable() {
    const loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    loadingModal.show();

    var content_body = document.getElementById('content_body');
    var elems = content_body.querySelectorAll('div');
    for (const elem of elems){
        elem.contentEditable = true;
        elem.classList.remove('border', 'border-success');
    }

    $('#content_body').removeAttr('contenteditable');
    $('#content_body').removeClass('border border-success border-2');

    $('#btnDeshabilitarContentEditable').removeClass('d-block');
    $('#btnDeshabilitarContentEditable').addClass('d-none');
    $('#btnHabilitarContentEditable').removeClass('d-none');
    $('#btnHabilitarContentEditable').addClass('d-block');

    loadingModal.hide();
}

$('#check_out').on('click', function(event){
    var dialogModal = new bootstrap.Modal(document.getElementById("dialog-modal"));
    var loadingModal = new bootstrap.Modal(document.getElementById("loading"));
    var shipping_state = $('select[name="billing_state"]').val();

    $.ajax({
        async: false,
        type: "GET",
        url: "/get_shipping_zone_location/"+shipping_state,
        beforeSend: function () {
            loadingModal.show();
        },
        success: function (response) {
            if(response==='false'){
                $("#dialog-modal .modal-body p").empty();
                $("#dialog-modal .modal-body p").append("Provincia no disponible para envío");
                dialogModal.show();
                return false;
            }else{
                $('#formCart').trigger('submit');
            }
        },
        complete: function () {
            loadingModal.hide();
        },
        error: function (xhr, status) {
            console.log(xhr + " " + status);
        },
    });
});

$('#send-subscriber').on('click', function(e){
    var dialogModal = new bootstrap.Modal(document.getElementById("dialog-modal"));
    $("#dialog-modal .modal-body p").empty();
    if($('#inp-name').val()==='') {
        $('#name').focus();
        $('#name').prop("required", true);
        $("#dialog-modal .modal-body p").append("Introduzca su nombre para suscribirse!");
        dialogModal.show();
        return false;
    }
    if($('#inp-email').val()==='') {
        $('#email').focus();
        $('#email').prop("required", true);
        $("#dialog-modal .modal-body p").append("Introduzca su correo para suscribirse!");
        dialogModal.show();
        return false;
    }
    if($('#inp-privacy-policy').is(':checked')===false) {
        $('#privacy_policy').focus();
        $('#privacy_policy').prop("required", true);
        $("#dialog-modal .modal-body p").append("Acepte las politicas de privacidad!");
        dialogModal.show();
        return false;
    }
    $('#send-subscriber-form').trigger('submit');
});
