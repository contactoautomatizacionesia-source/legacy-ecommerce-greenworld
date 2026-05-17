@php
    $total_n =
        (isset($cart->subtotal) ? $cart->subtotal : 0) -
        (isset($cart->descuentos) ? $cart->descuentos : 0) +
        (isset($cart->gastosenvio) ? $cart->gastosenvio : 0);
    $options = json_decode($type_payment['options']);

    $comission_cost = 0;
    $paypal_id_user = $options->paypal_id_user;
    if (isset($options->paypal_comission) && $options->paypal_comission != '' && $options->paypal_comission != '0') {
        $paypal_comission = floatval($options->paypal_comission);
        $comission_cost = floatval($total_n) * ($paypal_comission / 100);
        $total_n = $total_n + $comission_cost;
    }

    $mode = 'sandbox';
    if ($options->paypal_test == 1) {
        $mode = 'sandbox';
    }
    if ($options->paypal_deadlines == 1) {
        $mode = 'live';
    }
@endphp
<div class="accordion-item mt-0">
    <h2 class="accordion-header">
        <button onclick="select_payment(2)" class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#flush-collapse{{ $type_payment['id'] }}" aria-expanded="false"
            aria-controls="flush-collapse{{ $type_payment['id'] }}">
            <table class="w-100 me-4">
                <tr>
                    <td class="text-end">
                        <img src="{{ env('APP_URL') }}/assets/img/pays/paypal.png" alt="paypal" class="img-fluid"
                            style="height: 45px; width: 80px;">
                    </td>
                </tr>
                <tr>
                    <td class="text-end lead"><strong>Paypal</strong></td>
                </tr>
                <tr class="{{ $comission_cost == 0 ? 'd-none' : '' }}">
                    <td class="text-end">{{ trans($locale . '.Management costs') }}:
                        {{ Illuminate\Support\Number::currency($comission_cost, in: $coin, locale: $locale) }}
                        {{ isset($paypal_comission) ? '(' . $paypal_comission . '%)' : '' }}</td>
                </tr>
                <tr>
                    <td class="text-end"><strong>{{ trans($locale . '.Total Price') }}:
                            {{ Illuminate\Support\Number::currency($total_n, in: $coin, locale: $locale) }}</strong></td>
                </tr>
            </table>
        </button>
    </h2>
    <div id="flush-collapse{{ $type_payment['id'] }}" class="accordion-collapse collapse"
        data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">
            <input type="hidden" name="paypal_comission" value="{{ $comission_cost }}">
            <input type="hidden" name="type_payment_id" value="{{ $type_payment['id'] }}">
            <input type="hidden" name="order_id">
            <input type="hidden" name="status">
            <div id="paypal-button-container"></div>
            <p id="result-message"></p>
        </div>
    </div>
</div>
<script
    src="https://www.paypal.com/sdk/js?client-id={{ $paypal_id_user }}&currency={{ $coin }}&components=buttons&enable-funding=paypal,venmo,paylater,card"
    data-sdk-integration-source="developer-studio"></script>
<script>
    window.paypal.Buttons({
        style: {
            shape: "rect",
            layout: "vertical",
            color: "gold",
            label: "paypal",
        },
        message: {
            amount: {{ $total_n }},
        },
        async createOrder() {
            try {
                const response = await fetch("{{ $api }}paypal/orders", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },

                    // use the "body" param to optionally pass additional order information
                    // like product ids and quantities
                    body: JSON.stringify({
                        cart: [{
                            id: "1",
                            decription: "Compras Verdeyvida.com",
                        }],
                        coin: "{{ $coin }}",
                        total: {{ $total_n }},
                    }),
                });

                const orderData = await response.json();

                if (orderData.id) {
                    $('input[name="order_id"]').val(orderData.id);

                    return orderData.id;
                }

                const errorDetail = orderData?.details?.[0];
                const errorMessage = errorDetail ?
                    `${errorDetail.issue} ${errorDetail.description} (${orderData.debug_id})` :
                    JSON.stringify(orderData);

                throw new Error(errorMessage);
            } catch (error) {
                console.error(error);
                resultMessage(`Could not initiate PayPal Checkout...<br><br>${error}`);
            }
        },

        async onApprove(data, actions) {
            try {
                const response = await fetch("{{ $api }}paypal/capture", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        orderID: data.orderID,
                    }),
                });

                const orderData = await response.json();

                // Three cases to handle:
                //   (1) Recoverable INSTRUMENT_DECLINED -> call actions.restart()
                //   (2) Other non-recoverable errors -> Show a failure message
                //   (3) Successful transaction -> Show confirmation or thank you message

                const errorDetail = orderData?.details?.[0];

                if (errorDetail?.issue === "INSTRUMENT_DECLINED") {
                    // (1) Recoverable INSTRUMENT_DECLINED -> call actions.restart()
                    // recoverable state, per
                    // https://developer.paypal.com/docs/checkout/standard/customize/handle-funding-failures/

                    return actions.restart();
                } else if (errorDetail) {
                    // (2) Other non-recoverable errors -> Show a failure message
                    throw new Error(`${errorDetail.description} (${orderData.debug_id})`);
                } else if (!orderData.purchase_units) {
                    throw new Error(JSON.stringify(orderData));
                } else {
                    // (3) Successful transaction -> Show confirmation or thank you message
                    // Or go to another URL:  actions.redirect('thank_you.html');

                    const transaction = orderData?.purchase_units?.[0]?.payments?.captures?.[0] || orderData
                        ?.purchase_units?.[0]?.payments?.authorizations?.[0];

                    $('input[name="status"]').val(transaction.status);

                    resultMessage(
                        `Transaction ${transaction.status}: ${transaction.id}<br><br>See console for all available details`
                        );
                    console.log("Capture result", orderData, JSON.stringify(orderData, null, 2));
                }

            } catch (error) {
                console.error(error);
                resultMessage(`Sorry, your transaction could not be processed...<br><br>${error}`);
            }
        },
    }).render('#paypal-button-container');
</script>
