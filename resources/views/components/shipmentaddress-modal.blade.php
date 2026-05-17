<div class="modal fade" id="addShipmentAddressModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="gstore-product-quick-view bg-white rounded-3 py-6 px-4">
          <h2 class="modal-title fs-5 mb-3">{{ __('Add New Shipping Address') }}</h2>
          <div class="row align-items-center g-4 mt-3">
            <form id="cart-shipping" method="post" action="{{ route('cart.shipping') }}" class="needs-validation" novalidate>
              <div class="row g-4">
                <div class="col-sm-6">
                  <div class="label-input-field">
                    <label>{{ __('Full name') }}</label>
                    <input name="shipping_full_name" type="text" class="form-control" placeholder="{{ __('Full name') }}" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="label-input-field">
                    <label>{{ __('Company') }}</label>
                    <input name="shipping_company" type="text" class="form-control" placeholder="{{ __('Company') }}" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="label-input-field">
                    <label>{{ __('First Name') }}</label>
                    <input name="shipping_first_name" type="text" value="{{ $cart->account->firts_name ?? '' }}" class="form-control" placeholder="{{ __('First Name') }}" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="label-input-field">
                    <label>{{ __('Last Name') }}</label>
                    <input name="shipping_last_name" type="text" value="{{ $cart->account->last_name ?? '' }}" class="form-control" placeholder="{{ __('Last Name') }}" required>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field">
                    <label>{{ __('Country') }}</label>
                    <select name="shipping_country" onchange="provinces_html('{{ $api }}', this)" class="form-select shipping_country" aria-label="{{ __('Country') }}" required>
                      <option selected>{{ __('Country') }}</option>
                      @foreach($countries as $key => $row)
                      <option value="{{ $row['code'] }}">{{ $row['name'] }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field">
                    <label>{{ __('Province') }}</label>
                    <select name="shipping_state" class="form-select shipping_state" aria-label="{{ __('Province') }}" required>
                      <option selected>{{ __('Province') }}</option>
                      @foreach($provinces as $key => $row)
                      <option value="{{ $row->id }}">{{ $row->name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field">
                    <label>{{ __('Zip Code') }}</label>
                    <input name="shipping_postcode" type="text" class="form-control" placeholder="{{ __('Zip Code') }}" required>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="label-input-field">
                    <label>{{ __('Mobile') }}</label>
                    <input name="shipping_phone" type="tel" class="form-control" placeholder="{{ __('Mobile') }}" required>
                  </div>
                </div>
                <div class="col-sm-8">
                  <div class="label-input-field">
                    <label>{{ __('Street Address') }}</label>
                    <input name="shipping_address_1" type="text" class="form-control" placeholder="{{ __('Street Address') }}" required>
                  </div>
                </div>
                <input type="hidden" name="shipping_city" class="form-control">
                <input type="hidden" name="shipping_city" class="form-control">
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