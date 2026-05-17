<div class="modal fade" id="addBillingAddressModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="gstore-product-quick-view bg-white rounded-3 py-6 px-4">
          <h2 class="modal-title fs-5 mb-3">{{ __('Add New Billing Address') }}</h2>
          <div class="row align-items-center g-4 mt-3">
            <form id="cart-billing" method="POST" action="{{ route('cart.billing') }}" class="needs-validation" novalidate>
              <div class="row g-4">
                <div class="col-sm-6">
                  <div class="label-input-field has-validation">
                    <label>{{ __('Full name') }}</label>
                    <input name="billing_full_name" type="text" class="form-control" placeholder="{{ __('Full name') }}" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="label-input-field has-validation">
                    <label>{{ __('Company') }}</label>
                    <input name="billing_company" type="text" class="form-control" placeholder="{{ __('Company') }}" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="label-input-field has-validation">
                    <label>{{ __('First Name') }}</label>
                    <input name="billing_first_name" type="text" value="{{ $cart->account->firts_name ?? '' }}" class="form-control" placeholder="{{ __('First Name') }}" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="label-input-field has-validation">
                    <label>{{ __('Last Name') }}</label>
                    <input name="billing_last_name" type="text" value="{{ $cart->account->last_name ?? '' }}" class="form-control" placeholder="{{ __('Last Name') }}" required>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field">
                     <label>{{ __('Country') }}</label>
                     <select name="billing_country" onchange="provinces_html('{{ $api }}', this)" class="form-control billing_country" aria-label="{{ __('Country') }}" required>
                        <option selected>{{ __('Country') }}</option>
                        @foreach($countries as $key => $row)
                        <option value="{{ $row['code'] }}" onclick="cities_html('{{ $api }}', '{{ $row['code'] }}', 'billing_city')">{{ $row['name'] }}</option>
                        @endforeach
                     </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field">
                    <label>{{ __('Province') }}</label>
                    <select name="billing_state" class="form-select billing_state" aria-label="{{ __('Province') }}" required>
                      <option selected>{{ __('Province') }}</option>
                      @foreach($provinces as $key => $row)
                      <option value="{{ $row->id }}">{{ $row->name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field has-validation">
                    <label>{{ __('Zip Code') }}</label>
                    <input name="billing_postcode" type="text" class="form-control" placeholder="{{ __('Zip Code') }}" required>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field has-validation">
                    <label>{{ __('Mobile') }}</label>
                    <input name="billing_phone" type="tel" class="form-control" placeholder="{{ __('Mobile') }}" required>
                  </div>
                </div>
                <div class="col-sm-8">
                  <div class="label-input-field has-validation">
                    <label>{{ __('Street Address') }}</label>
                    <input name="billing_address_1" type="text" class="form-control" placeholder="{{ __('Street Address') }}" required>
                  </div>
                </div>
                <input type="hidden" name="billing_city" class="form-control">
                <input type="hidden" name="billing_nif" class="form-control">
                <input type="hidden" name="billing_email" class="form-control">
              </div>
              <div class="mt-6 d-flex">
                <button id="btnCancel" type="button" class="btn btn-sm btn-secondary me-1" data-bs-dismiss="modal">{{ __('Cancel') }} <i class="fa fa-undo"></i></button>
                <button type="submit" class="btn btn-sm btn-outline-success">{{ __('Use this Address') }} <i class="fa fa-save"></i></button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>