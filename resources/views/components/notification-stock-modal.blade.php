<div class="modal fade" id="notification-stock-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="dialogModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered w-50">
        <div class="modal-content">
            <div class="modal-header bg-success py-2">
                <h5 class="modal-title text-white" id="dialogModalLabel">Verdeyvida.com</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="add-notification-stock-form" action="{{ route('home.add_notification_stock') }}" method="POST" class="needs-validation" novalidate>
                    @csrf

                    <div class="mb-3 border-bottom">
                        <p id="title_notification_stock" class="lead">
                            {{ trans($locale . '.We will notify you when the product is available again') }}.
                        </p>
                        <p id="title_perfect" class="hidden" hidden>¡{{ trans($locale . '.perfect') }}!</p>
                    </div>
                    <div class="mb-3 row">
                        <label for="email" class="col-form-label col-md-2">Email</label>
                        <div class="col-md-10">
                            <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                        </div>
                    </div>
                    <div class="mb-3 fs-xs border-bottom pb-3">
                        <div class="form-check">
                            <input name="privacy_policy" class="form-check-input" type="checkbox" value="" id="privacy_policy" required>
                            <p class="mb-0">
                                {{ trans($locale . '.I understand and accept the') }}
                                <a href="/pages/políticadeprivacidad">
                                    {{ trans($locale . '.Privacy Policy') }}
                                </a>.
                            </p>
                            <p class="mb-0">
                                {{ trans($locale . '.By sending my personal data I confirm that I have read and accept the') }}
                                {{ trans($locale . '.Privacy Policy') }}.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <input type="hidden" class="form-control" name="id" id="id" readonly required>
                        <input type="hidden" class="form-control" name="type_contact" value="6" readonly required>
                        <input type="hidden" class="form-control" name="sku" id="sku" readonly required>
                        <input type="hidden" class="form-control" name="variations_id" id="variations_id" readonly required>
                        <button type="button" class="btn btn-sm btn-outline-dark-light ms-auto w-25 me-2" data-bs-dismiss="modal">{{ trans($locale . '.Close') }}</button>
                        <button type="submit" class="btn btn-sm btn-success w-25">{{ trans($locale . '.Accept') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
