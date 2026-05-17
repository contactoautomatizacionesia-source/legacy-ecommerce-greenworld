@extends('layouts.app')
@section('content')
    <div class="container-fluid mb-20">
        <div class="row justify-content-center">
            <div class="col-md-12 p-0 text-sm text-muted">
                @include('components.viewHeader')

                <div class="checkout-section">
                    <div class="container-fluid">
                        <form id="cart-next_step" method="post" action="{{ route('cart.next_step') }}" class="needs-validation"
                            novalidate>
                            @csrf
                            <div class="row g-4">
                                <div class="col-xl-7">
                                    <div class="checkout-steps rounded bg-white shadow mb-3 p-6">
                                        <div class="d-flex border-bottom mb-6 px-3 pt-3">
                                            <h6 class="text-primary">{{ trans($locale . '.User data') }}</h6>
                                        </div>
                                        <div class="row g-4">
                                            <div class="col-sm-12 col-lg-9">
                                                <div class="label-input-field mt-0">
                                                    <label>{{ trans($locale . '.Email') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input id="email" name="email" type="email" class="form-control"
                                                        onchange="user_confirmation()"
                                                        value="{{ $cart->client->billing_email ?? '' }}"
                                                        placeholder="{{ trans($locale . '.Email') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 col-lg-3 text-center">
                                                <button class="btn btn-secondary" type="button"
                                                    onclick="user_confirmation()" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" data-bs-title="{{ trans($locale . '.Confirm') }}">
                                                    {{ trans($locale . '.Confirm') }}
                                                    <i class='fas fa-user-check'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="checkout-steps rounded bg-white shadow p-6">
                                        <div id="list-shipping" class="row g-4">
                                            <div class="d-flex border-bottom">
                                                <h6 class="text-primary">{{ trans($locale . '.Shipment Address') }}</h6>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.First Name') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="shipping_first_name" type="text"
                                                        value="{{ $cart->shipping->shipping_first_name ?? '' }}"
                                                        value="{{ $cart->account->firts_name ?? '' }}" class="form-control"
                                                        placeholder="{{ trans($locale . '.First Name') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.Last Name') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="shipping_last_name" type="text"
                                                        value="{{ $cart->shipping->shipping_last_name ?? '' }}"
                                                        value="{{ $cart->account->last_name ?? '' }}" class="form-control"
                                                        placeholder="{{ trans($locale . '.Last Name') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.Mobile') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="shipping_phone" type="tel"
                                                        value="{{ $cart->shipping->shipping_phone ?? '' }}"
                                                        class="form-control" placeholder="{{ trans($locale . '.Mobile') }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.Street Address') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="shipping_address_1" type="text"
                                                        value="{{ $cart->shipping->shipping_address_1 ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.Street Address') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.Zip Code') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="shipping_postcode" type="text"
                                                        value="{{ $cart->shipping->shipping_postcode ?? '' }}"
                                                        class="form-control" placeholder="{{ trans($locale . '.Zip Code') }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.country') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <select name="shipping_country"
                                                        onchange="provinces_html('{{ $api }}', this)"
                                                        class="form-select shipping_country border"
                                                        aria-label="{{ trans($locale . '.Country') }}" required>
                                                        @if (isset($cart->shipping->shipping_country))
                                                            @foreach ($countries as $row)
                                                                @if ($row['code'] === $cart->shipping->shipping_country)
                                                                    <option selected value="{{ $row['code'] }}">
                                                                        {{ $row['name'] }}</option>
                                                                @else
                                                                    <option value="{{ $row['code'] }}">
                                                                        {{ $row['name'] }}</option>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <option selected></option>
                                                            @foreach ($countries as $row)
                                                                <option value="{{ $row['code'] }}">{{ $row['name'] }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.Province') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <select name="shipping_state" class="form-select shipping_state border"
                                                        aria-label="{{ trans($locale . '.Province') }}" required>
                                                        @if (isset($cart->shipping->shipping_state))
                                                            @foreach ($provinces as $row)
                                                                @if ($row->id === $cart->shipping->shipping_state)
                                                                    <option selected value="{{ $row->id }}">
                                                                        {{ $row->name }}</option>
                                                                @else
                                                                    <option value="{{ $row->id }}">
                                                                        {{ $row->name }}</option>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <option selected></option>
                                                            @foreach ($provinces as $row)
                                                                <option value="{{ $row->id }}">{{ $row->name }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.population') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="shipping_city" type="text"
                                                        value="{{ $cart->shipping->shipping_city ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.population') }}" required>

                                                    {{-- <select name="shipping_city" onchange="provinces_html('{{ $api }}', this)" class="form-select shipping_city border" aria-label="{{ trans($locale.'.City') }}" required>
                                       @if (isset($cart->shipping->shipping_city))
                                          @foreach ($cities as $row)
                                             @if ($row['id'] === $cart->shipping->shipping_city)
                                                <option selected value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                                             @else
                                                <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                                             @endif
                                          @endforeach
                                       @else
                                          <option selected></option>
                                          @foreach ($cities as $row)
                                             <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                                          @endforeach
                                       @endif
                                    </select> --}}
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.NIF') }}</label>
                                                    <input name="shipping_nif" type="text"
                                                        value="{{ $cart->shipping->shipping_nif ?? '' }}"
                                                        class="form-control" placeholder="{{ trans($locale . '.NIF') }}">
                                                    {{ trans($locale . '.Text Next') }}
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.Company') }}</label>
                                                    <input name="shipping_company" type="text"
                                                        value="{{ $cart->shipping->shipping_company ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.Company') }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-fiel">
                                                    <label>{{ trans($locale . '.Shipping observations') }}</label>
                                                    <textarea name="shipping_observations" type="text" class="form-control border" rows="3"
                                                        placeholder="{{ trans($locale . '.Shipping observations') }}">{{ $cart->shipping->shipping_observations ?? '' }}</textarea>
                                                </div>
                                            </div>

                                            <input name="equal_addresses" type="hidden" class="form-control">
                                        </div>
                                    </div>

                                    <div class="checkout-steps mt-6 mb-3">
                                        <div id="check-billing" class="row g-4">
                                            <div class="col-sm-12 h6 text-right">
                                                <div class="form-check form-switch">
                                                    <input id="equal_addresses" name="equal_addresses"
                                                        {{ $cart->equal_addresses === 1 ? 'checked' : '' }}
                                                        class="form-check-input me-6" type="checkbox" role="switch">
                                                    <label class="form-check-label text-primary" for="equal_addresses">
                                                        {{ trans($locale . '.The billing address and shipping address are the same') }}.
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="list-billing" class="checkout-steps list-billing rounded bg-white shadow p-6"
                                        style="{{ $cart->equal_addresses === 1 ? 'display:none;' : '' }}">
                                        <div class="row g-4">
                                            <div class="d-flex border-bottom">
                                                <h6 class="text-primary">{{ trans($locale . '.Billing Address') }}</h6>
                                            </div>
                                            <div class="col-sm-12 form-floating">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.First Name') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="billing_first_name" type="text"
                                                        value="{{ $cart->billing->billing_first_name ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.First Name') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.Last Name') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="billing_last_name" type="text"
                                                        value="{{ $cart->billing->billing_last_name ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.Last Name') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.Mobile') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="billing_phone" type="tel"
                                                        value="{{ $cart->billing->billing_phone ?? '' }}"
                                                        class="form-control" placeholder="{{ trans($locale . '.Mobile') }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.Street Address') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="billing_address_1" type="text"
                                                        value="{{ $cart->billing->billing_address_1 ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.Street Address') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.Zip Code') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <input name="billing_postcode" type="text"
                                                        value="{{ $cart->billing->billing_postcode ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.Zip Code') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.country') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <select id="billing_country" name="billing_country"
                                                        onchange="provinces_html('{{ $api }}', this)"
                                                        class="form-select billing_country border"
                                                        aria-label="{{ trans($locale . '.Country') }}" required>
                                                        @if (isset($cart->billing->billing_country))
                                                            @foreach ($countries as $row)
                                                                @if ($row['code'] === $cart->billing->billing_country)
                                                                    <option selected value="{{ $row['code'] }}"
                                                                        onclick="cities_html('{{ $api }}', '{{ $row['code'] }}', 'billing_city')">
                                                                        {{ $row['name'] }}</option>
                                                                @else
                                                                    <option value="{{ $row['code'] }}"
                                                                        onclick="cities_html('{{ $api }}', '{{ $row['code'] }}', 'billing_city')">
                                                                        {{ $row['name'] }}</option>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <option selected></option>
                                                            @foreach ($countries as $row)
                                                                <option value="{{ $row['code'] }}"
                                                                    onclick="cities_html('{{ $api }}', '{{ $row['code'] }}', 'billing_city')">
                                                                    {{ $row['name'] }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.Province') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <select id="billing_state" name="billing_state"
                                                        class="form-select billing_state border"
                                                        aria-label="{{ trans($locale . '.Province') }}" required>
                                                        @if (isset($cart->billing->billing_state))
                                                            @foreach ($provinces as $key => $row)
                                                                @if ($row->id === intval($cart->billing->billing_state))
                                                                    <option selected value="{{ $row->id }}">
                                                                        {{ $row->name }}</option>
                                                                @else
                                                                    <option value="{{ $row->id }}">
                                                                        {{ $row->name }}</option>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <option selected></option>
                                                            @foreach ($provinces as $key => $row)
                                                                <option value="{{ $row->id }}">{{ $row->name }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field">
                                                    <label>{{ trans($locale . '.population') }} <i
                                                            class='fas fa-asterisk text-danger'></i></label>
                                                    <select id="billing_city" name="billing_city"
                                                        onchange="provinces_html('{{ $api }}', this)"
                                                        class="form-select billing_city border"
                                                        aria-label="{{ trans($locale . '.City') }}" required>
                                                        @if (isset($cart->shipping->shipping_city))
                                                            @foreach ($cities as $row)
                                                                @if ($row['id'] === $cart->shipping->shipping_city)
                                                                    <option selected value="{{ $row['id'] }}">
                                                                        {{ $row['name'] }}</option>
                                                                @else
                                                                    <option value="{{ $row['id'] }}">
                                                                        {{ $row['name'] }}</option>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <option selected></option>
                                                            @foreach ($cities as $row)
                                                                <option value="{{ $row['id'] }}">{{ $row['name'] }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.NIF') }}</label>
                                                    <input name="billing_nif" type="text"
                                                        value="{{ $cart->billing->billing_nif ?? '' }}"
                                                        class="form-control" placeholder="{{ trans($locale . '.NIF') }}">
                                                    {{ trans($locale . '.Text Next') }}
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="label-input-field has-validation">
                                                    <label>{{ trans($locale . '.Company') }}</label>
                                                    <input name="billing_company" type="text"
                                                        value="{{ $cart->billing->billing_company ?? '' }}"
                                                        class="form-control"
                                                        placeholder="{{ trans($locale . '.Company') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-5">
                                    <div class="d-flex border-bottom mb-3 bg-white rounded shadow px-6">
                                        <table class="sidebar-table w-100">
                                            <tr>
                                                <td class="delivery_forecast text-justify">
                                                    <div class="d-flex pt-3">
                                                        <i class='fas fa-shipping-fast text-secondary me-3'></i>
                                                        <strong>{{ trans($locale . '.Estimated delivery date') }}:</strong>
                                                        <button onclick="delivery_forecast()"
                                                            class="btn btn-sm btn-outline-secondary ms-auto">
                                                            <i class='fas fa-calculator'></i>
                                                        </button>
                                                    </div>
                                                    <p class="ms-1">
                                                        @if (is_null($cart->deliveryforecast))
                                                            {{ trans($locale . '.Not defined') }}
                                                        @else
                                                            entre el
                                                            {{ explode('@', $cart->deliveryforecast)[0] }} y el
                                                            {{ explode('@', $cart->deliveryforecast)[1] }}
                                                        @endif
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="checkout-sidebar">
                                        <div class="sidebar-widget checkout-sidebar p-6 bg-white rounded shadow pt-3 pb-3">
                                            <div class="widget-title d-flex border-bottom mb-3">
                                                <h6 class="mb-0 flex-shrink-0 text-primary">
                                                    {{ trans($locale . '.Order Summery') }}
                                                </h6>
                                            </div>
                                            <table class="sidebar-table w-100">
                                                <tr>
                                                    <td>{{ trans($locale . '.Items') }}({{ count($cart->data) }}):</td>
                                                    <td class="text-end">
                                                        {{ Illuminate\Support\Number::currency($cart->subtotal, in: $coin, locale: $locale) }}
                                                    </td>
                                                </tr>
                                                @if ($cart->descuentos > 0)
                                                    <tr>
                                                        <td>{{ trans($locale . '.Discounts') }}:</td>
                                                        <td class="text-end">
                                                            {{ Illuminate\Support\Number::currency($cart->descuentos, in: $coin, locale: $locale) }}
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <td>{{ trans($locale . '.Free shipping') }}:</td>
                                                    <td class="text-end">
                                                        {{ Illuminate\Support\Number::currency($cart->gastosenvio, in: $coin, locale: $locale) }}
                                                    </td>
                                                </tr>
                                                @if ($cart->managementcosts > 0)
                                                    <tr>
                                                        <td>{{ trans($locale . '.Management costs') }}:</td>
                                                        <td class="text-end">
                                                            {{ Illuminate\Support\Number::currency($cart->managementcosts, in: $coin, locale: $locale) }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </table>
                                            <span class="sidebar-spacer d-block mt-1 opacity-50 mb-3"></span>
                                            <table class="sidebar-table w-100">
                                                <tr>
                                                    @php
                                                        $total_n =
                                                            (isset($cart->subtotal) ? $cart->subtotal : 0) -
                                                            (isset($cart->descuentos) ? $cart->descuentos : 0) +
                                                            (isset($cart->gastosenvio) ? $cart->gastosenvio : 0);
                                                    @endphp
                                                    <td class="pb-1 pt-3">{{ trans($locale . '.Total') }}</td>
                                                    <td class="text-end">
                                                        {{ Illuminate\Support\Number::currency($total_n, in: $coin, locale: $locale) }}
                                                    </td>
                                                </tr>
                                            </table>
                                            <span class="sidebar-spacer d-block mt-1 opacity-50"></span>
                                            <button type="submit"
                                                class="btn btn-primary btn-md rounded mt-6 w-100 mb-6">{{ trans($locale . '.Next step') }}</button>
                                            <div class="form-check">
                                                <input name="privacy_policy"
                                                    {{ $cart->privacypolicy === 1 ? 'checked' : '' }}
                                                    class="form-check-input" type="checkbox" id="privacy_policy"
                                                    required>
                                                <label class="form-check-label" for="privacy_policy">
                                                    {{ trans($locale . '.Text privacy policy') }}
                                                    <a href="{{ route('home.policies_', ['type' => urlencode('legal_notice_conditions_use')]) }}"
                                                        target="_blank">
                                                        {{ trans($locale . '.Send conditions') }}
                                                    </a> y
                                                    <a href="{{ route('home.policies_', ['type' => urlencode('privacy_policy')]) }}"
                                                        target="_blank">
                                                        {{ trans($locale . '.Privacy-policy') }}
                                                    </a>.
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="dialog-modal-cart-login" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="dialogModalCartLoginLabel">
        <div class="modal-dialog modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header bg-success py-2">
                    <h5 class="modal-title text-white" id="dialogModalCartLoginLabel">Verdeyvida.com</h5>
                    <button id="closeDialogModalCartLogin" type="button" class="btn-close invisible"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-muted">
                    <div class="container-fluid">
                        <div class="row">
                            <div id="login" class="mb-3 bg-white">
                                <form id="formSigninCheckout" method="POST"
                                    action="{{ route('user.login_checkout') }}" class="needs-validation" novalidate>
                                    <h6 class="mb-3 text-muted">
                                        {{ trans($locale . '.You are registered, please enter your password') }}
                                    </h6>
                                    <h6 id="message" class="mb-3 text-muted"></h6>
                                    <hr class="mb-5">
                                    <div class="mb-3">
                                        <label for="email_signin"
                                            class="form-label">{{ trans($locale . '.Email') }}</label>
                                        <input type="email_signin" name="email_signin"
                                            placeholder="{{ trans($locale . '.Enter your email') }}" class="form-control"
                                            id="email_signin" required>
                                        <div id="emailHelp" class="form-text">
                                            {{ trans($locale . ".We'll never share your email with anyone else") }}.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password_signin"
                                            class="form-label">{{ trans($locale . '.Password') }}</label>
                                        <div class="check-password">
                                            <input type="password" name="password_signin"
                                                placeholder="{{ trans($locale . '.Forgot Password') }}"
                                                class="form-control" id="password_signin" required>
                                            <span class="eye eye-icon"><i class="fa-solid fa-eye"></i></span>
                                            <span class="eye eye-slash"><i class="fa-solid fa-eye-slash"></i></span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-4">
                                        <a href="{{ route('user.forgot') }}"
                                            class="fs-sm">{{ trans($locale . '.Forgot Password') }}</a>
                                    </div>
                                    <hr class="mb-3">
                                    <div class="mb-3 col-md-12">
                                        <button type="button" class="btn btn-primary btn-md w-30"
                                            onclick="login_check_out()">
                                            <i class='fas fa-check-square'></i> {{ trans($locale . '.Accept') }}
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-md"
                                            data-bs-dismiss="modal">
                                            <i class="fa fa-close"></i> {{ trans($locale . '.Cancel') }}
                                        </button>
                                    </div>
                                    <input type="hidden" name="source" class="form-control" value="formSignin">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="dialog-modal-cart-new" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="dialogModalCartNewLabel">
        <div class="modal-dialog modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header bg-success py-2">
                    <h5 class="modal-title text-white" id="dialogModalCartNewLabel">Verdeyvida.com</h5>
                    <button id="closeDialogModalCartNew" type="button" class="btn-close invisible"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-muted">
                    <div class="container-fluid">
                        <div class="row">
                            <div id="new" class="mb-3 bg-white">
                                <h6 class="mb-6 text-muted">
                                    {{ trans($locale . '.You are a new user, please register or continue anonymously') }}
                                </h6>
                                <h6 id="message" class="mb-3 text-muted"></h6>
                                <div class="row">
                                    <hr class="mb-3 border">
                                    <div class="mb-3 col-md-12 text-center">
                                        <a href="{{ route('user.signin', ['checkout' => 1]) }}"
                                            class="btn btn-md btn-light text-muted border">
                                            <i class='fas fa-envelope-open'></i>
                                            {{ trans($locale . '.Register with Email') }}
                                        </a>
                                        <button type="button" class="btn btn-light btn-md text-muted border"
                                            data-bs-dismiss="modal">
                                            <i class='fas fa-bullseye'></i>
                                            {{ trans($locale . '.Continue as anonymous') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
