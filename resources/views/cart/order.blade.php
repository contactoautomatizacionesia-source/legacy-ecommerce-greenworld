@extends('layouts.app')
@section('content')
    <div class="container-fluid mb-20 text-muted">
        <div class="row justify-content-center px-10">
            <div class="col-xl-7 mt-6">
                <div class="border-bottom mb-3 bg-white rounded shadow p-3">
                    <h6 class="mb-3 text-muted">{{ trans($locale . '.Order items') }}</h6>
                    <table class="w-100 border mb-3">
                        @foreach ($order['products'] as $key => $row)
                            <tr>
                                <td class="text-nowrap w-25">
                                    <img src="{{ $crm }}{{ explode(',', trim($row['image'] ?? ''))[0] }}"
                                        alt="{{ $row['image'] }}" class="img-fluid product-item"
                                        style="max-height: 150px !important;">
                                </td>
                                <td class="px-3">
                                    <table>
                                        <tr>
                                            <td>{{ $row['name'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ $row['sku'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>Cantidad: {{ $row['qty'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ Illuminate\Support\Number::currency($row['price'], in: $coin, locale: $locale) }}
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                    <table class="w-100">
                        @if ($order['discount_total'] > 0)
                            <tr>
                                <td>{{ trans($locale . '.Discounts') }}</td>
                                <td class="text-end">
                                    {{ Illuminate\Support\Number::currency($order['discount_total'] ?? 0, in: $coin, locale: $locale) }}
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td>{{ trans($locale . '.Shipping costs') }}</td>
                            <td class="text-end">
                                {{ Illuminate\Support\Number::currency($order['shipping_total'] ?? 0, in: $coin, locale: $locale) }}
                            </td>
                        </tr>
                        <tr>
                            @php
                                $total_n =
                                    floatval($order['total']) +
                                    floatval($order['shipping_total']) -
                                    floatval($order['discount_total']);
                            @endphp
                            <td>{{ trans($locale . '.Order total') }}</td>
                            <td class="text-end">
                                {{ Illuminate\Support\Number::currency($total_n ?? 0, in: $coin, locale: $locale) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="col-xl-5 mt-6">
                <div class="border-bottom mb-3 bg-white rounded shadow p-3">
                    <h6 class="text-muted">{{ trans($locale . '.Order details') }}</h6>
                    <table class="w-100">
                        <tr>
                            <td class="col-6">{{ trans($locale . '.Order number') }}</td>
                            <td class="col-6">{{ $order['id'] }}</td>
                        </tr>
                        <tr>
                            <td class="col-6">{{ trans($locale . '.Shipping method') }}</td>
                            <td class="col-6"> Envío a domicilio</td>
                        </tr>
                        <tr>
                            <td class="col-6">{{ trans($locale . '.Delivery forecast') }}:</td>
                            <td class="col-6">
                                @if (is_null($order['delivery_fore_cast']) || $order['delivery_fore_cast'] === '')
                                    {{ trans($locale . '.Not defined') }}
                                @else
                                    entre el
                                    @php
                                        setlocale(LC_TIME, 'es_ES.UTF-8', 'spanish');
                                    @endphp
                                    {{ strftime('%d %B %Y', strtotime($order['start_delivery_fore_cast'])) }} y el
                                    {{ strftime('%d %B %Y', strtotime($order['end_delivery_fore_cast'])) }}
                                @endif
                            </td>
                        </tr>
                    </table>
                    @if (
                        (isset($bank_counts['national_bank_1']) && isset($bank_counts['national_account_1'])) ||
                            (isset($bank_counts['national_bank_2']) && isset($bank_counts['national_account_2'])) ||
                            (isset($bank_counts['international_bank']) && isset($bank_counts['international_account'])))
                        <h6 class="mt-3 text-muted">{{ trans($locale . '.Data to make payment by transfer') }}</h6>
                        <table class="w-100">
                            @if (isset($bank_counts['national_bank_1']) && isset($bank_counts['national_account_1']))
                                <tr>
                                    <td colspan="2">
                                        <div class="form-text text-primary fs-xxs fw-bold">
                                            {{ trans($locale . '.Account number') }}</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="col-6">{{ $bank_counts['national_bank_1'] }}</td>
                                    <td class="col-6">{{ $bank_counts['national_account_1'] }}</td>
                                </tr>
                            @endif
                            @if (isset($bank_counts['national_bank_2']) && isset($bank_counts['national_account_2']))
                                <tr>
                                    <td colspan="2">
                                        <div class="form-text text-primary fs-xxs fw-bold">
                                            {{ trans($locale . '.Account number') }}</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="col-6">{{ $bank_counts['national_bank_2'] }}</td>
                                    <td class="col-6">{{ $bank_counts['national_account_2'] }}</td>
                                </tr>
                            @endif
                            @if (isset($bank_counts['international_bank']) && isset($bank_counts['international_account']))
                                <tr>
                                    <td colspan="2">
                                        <div class="form-text text-primary fs-xxs fw-bold">
                                            {{ trans($locale . '.International account number') }}</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="col-6">{{ $bank_counts['international_bank'] }}</td>
                                    <td class="col-6">{{ $bank_counts['international_account'] }}</td>
                                </tr>
                            @endif
                        </table>
                    @endif

                    <h6 class="mt-3 text-muted">{{ trans($locale . '.Your data') }}</h6>
                    <table class="w-100">
                        <tr>
                            <td>{{ $order['customer']['billing_first_name'] }}
                                {{ $order['customer']['billing_last_name'] }}</td>
                        </tr>
                        <tr>
                            <td>{{ $order['customer']['billing_email'] }}</td>
                        </tr>
                        <tr>
                            <td>{{ $order['customer']['billing_phone'] }}</td>
                        </tr>
                    </table>

                    <h6 class="mt-3 text-muted">{{ trans($locale . '.Billing Address') }}</h6>
                    <table class="w-100">
                        <tr>
                            <td>{{ $order['customer']['billing_first_name'] }}
                                {{ $order['customer']['billing_last_name'] }}</td>
                        </tr>
                        <tr>
                            <td>{{ $order['customer']['billing_email'] }}</td>
                        </tr>
                        <tr>
                            <td>{{ $order['customer']['billing_phone'] }}</td>
                        </tr>
                        <tr>
                            <td>{{ $order['customer']['billing_address_1'] }}</td>
                        </tr>
                        <tr>
                            <td>
                                {{ $order['customer']['billing_city'] }},
                                {{ $order['customer']['billing_state'] }}
                            </td>
                        </tr>
                        <tr>
                            <td>{{ $order['customer']['billing_postcode'] }}</td>
                        </tr>
                    </table>

                    <div class="mt-6">
                        <a href="/"
                            class="btn btn-primary-light btn-md">{{ trans($locale . '.Return to the store') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
