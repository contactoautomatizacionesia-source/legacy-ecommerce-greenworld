@extends('layouts.account')

@section('account-content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1 class="h3 mb-4">Direcciones actuales</h1>

                @if (session('alert'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('alert') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-4">
                    {{-- Existing Addresses --}}
                    @forelse($addresses as $address)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body p-4">
                                    @if ($address['is_default'] ?? false)
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge bg-success">Dirección predeterminada</span>
                                        </div>
                                    @endif

                                    <div class="address-details">
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted small">Nombre:</div>
                                            <div class="col-8">{{ $address['first_name'] }} {{ $address['last_name'] }}
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted small">Teléfono:</div>
                                            <div class="col-8">{{ $address['phone'] }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted small">Dirección:</div>
                                            <div class="col-8">{{ $address['address'] }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted small">Población:</div>
                                            <div class="col-8">{{ $address['city'] }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted small">Provincia:</div>
                                            <div class="col-8">
                                                @php
                                                    // Buscar la provincia por 'id' o 'name' en el array de provincias
                                                    $provinceName = $address['province'];
                                                    if (!empty($provinces) && is_array($provinces)) {
                                                        $province = collect($provinces)->first(function ($prov) use ($address) {
                                                            // Puede venir como 'id' o 'name' dependiendo del país
                                                            return ($prov['id'] ?? null) == $address['province'] || ($prov['name'] ?? null) == $address['province'];
                                                        });
                                                        if ($province && isset($province['name'])) {
                                                            $provinceName = $province['name'];
                                                        }
                                                    }
                                                @endphp
                                                {{ $provinceName }}
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted small">Código Postal:</div>
                                            <div class="col-8">{{ $address['postal_code'] }}</div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-4 text-muted small">País:</div>
                                            <div class="col-8">
                                                @php
                                                    $countryName =
                                                        collect($countries)->firstWhere('code', $address['country'])[
                                                            'name'
                                                        ] ?? $address['country'];
                                                @endphp
                                                {{ $countryName }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 mt-auto">
                                        @if (!($address['is_default'] ?? false))
                                            <form method="POST" action="{{ route('account.addresses.save') }}"
                                                class="d-inline">
                                                @csrf
                                                <input type="hidden" name="action" value="set_default">
                                                <input type="hidden" name="address_id" value="{{ $address['id'] }}">
                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-star me-1"></i> Predeterminada
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                            onclick="editAddress({{ json_encode($address) }})">
                                            <i class="fas fa-edit me-1"></i> Editar
                                        </button>

                                        @if (!($address['is_default'] ?? false))
                                            <form method="POST" action="{{ route('account.addresses.save') }}"
                                                class="d-inline"
                                                onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta dirección?')">
                                                @csrf
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="address_id" value="{{ $address['id'] }}">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-trash me-1"></i> Eliminar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-map-marker-alt fa-3x text-muted"></i>
                                </div>
                                <h5 class="text-muted">No tienes direcciones guardadas</h5>
                                <p class="text-muted">Añade tu primera dirección de envío para agilizar tus compras.</p>
                            </div>
                        </div>
                    @endforelse

                    {{-- Add New Address Card --}}
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-2 border-dashed border-secondary"
                            style="min-height: 300px; cursor: pointer;" onclick="showAddAddressModal()">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center h-100 p-4">
                                <div class="mb-3 d-flex justify-content-center w-100">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 60px; height: 60px;">
                                        <i class="fas fa-plus fa-2x text-secondary"></i>
                                    </div>
                                </div>
                                <h6 class="text-secondary mb-0 text-center w-100">Añadir dirección</h6>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    {{-- Add/Edit Address Modal --}}
    <div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addressModalLabel">Añadir nueva dirección</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addressForm" method="POST" action="{{ route('account.addresses.save') }}">
                    @csrf
                    <input type="hidden" name="action" value="create" id="formAction">
                    <input type="hidden" name="address_id" id="addressId">

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">Nombre *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Apellidos *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                            <div class="col-md-6">
                                <label for="country" class="form-label">País *</label>
                                <select class="form-select" id="country" name="country" required
                                    onchange="loadProvinces()">
                                    <option value="">Seleccionar país</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country['code'] }}">{{ $country['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="province" class="form-label">Provincia *</label>
                                <select class="form-select" id="province" name="province" required>
                                    <option value="">Seleccionar provincia</option>
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province['id'] }}">{{ $province['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="postal_code" class="form-label">Código Postal *</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" required>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Dirección *</label>
                                <input type="text" class="form-control" id="address" name="address" required>
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">Ciudad *</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" id="is_default" name="is_default">
                                    <label class="form-check-label" for="is_default">
                                        Establecer como dirección predeterminada
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Guardar dirección
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showAddAddressModal() {
            document.getElementById('addressModalLabel').textContent = 'Añadir nueva dirección';
            document.getElementById('formAction').value = 'create';
            document.getElementById('addressId').value = '';
            document.getElementById('addressForm').reset();
            document.getElementById('is_default').checked = false;

            const modal = new bootstrap.Modal(document.getElementById('addressModal'));
            modal.show();
        }

        function editAddress(address) {
            document.getElementById('addressModalLabel').textContent = 'Editar dirección';
            document.getElementById('formAction').value = 'update';
            document.getElementById('addressId').value = address.id;

            // Fill form fields
            document.getElementById('first_name').value = address.first_name;
            document.getElementById('last_name').value = address.last_name;
            document.getElementById('phone').value = address.phone;
            document.getElementById('country').value = address.country;
            document.getElementById('postal_code').value = address.postal_code;
            document.getElementById('address').value = address.address;
            document.getElementById('city').value = address.city;
            document.getElementById('is_default').checked = address.is_default;

            // Store the province value to set after loading provinces
            const provinceValue = address.province;

            // Load provinces for the selected country and then set the province
            loadProvinces().then(() => {
                // Try to find the province by ID first, then by name
                const provinceSelect = document.getElementById('province');
                let found = false;

                // First try to match by value (ID)
                for (let i = 0; i < provinceSelect.options.length; i++) {
                    if (provinceSelect.options[i].value === provinceValue) {
                        provinceSelect.selectedIndex = i;
                        found = true;
                        break;
                    }
                }

                // If not found by ID, try to match by text (name)
                if (!found) {
                    for (let i = 0; i < provinceSelect.options.length; i++) {
                        if (provinceSelect.options[i].text === provinceValue) {
                            provinceSelect.selectedIndex = i;
                            found = true;
                            break;
                        }
                    }
                }

                // If still not found, set the value directly (for custom provinces)
                if (!found) {
                    provinceSelect.value = provinceValue;
                }
            });

            const modal = new bootstrap.Modal(document.getElementById('addressModal'));
            modal.show();
        }

        function loadProvinces() {
            const countrySelect = document.getElementById('country');
            const provinceSelect = document.getElementById('province');
            const countryCode = countrySelect.value;

            if (!countryCode) {
                provinceSelect.innerHTML = '<option value="">Seleccionar provincia</option>';
                return Promise.resolve();
            }

            // Show loading
            provinceSelect.innerHTML = '<option value="">Cargando...</option>';

            @php
                $appApi = config('config_page.app_api');
            @endphp

            // Add timeout to prevent hanging requests
            const timeoutId = setTimeout(() => {
                provinceSelect.innerHTML = '<option value="">Error: Tiempo de espera agotado</option>';
            }, 10000);

            return fetch(`{{ $appApi }}get_provinces/${countryCode}`)
                .then(response => {
                    clearTimeout(timeoutId);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(provinces => {
                    populateProvinceSelect(provinces);
                })
                .catch(error => {
                    clearTimeout(timeoutId);
                    console.error('Error loading provinces:', error);
                    // Fallback to local provinces if API fails
                    loadLocalProvinces(countryCode);
                });
        }

        function loadLocalProvinces(countryCode) {
            // Fallback provinces for different countries
            const localProvinces = {
                'ES': [{
                        id: 'Barcelona',
                        name: 'Barcelona'
                    },
                    {
                        id: 'Madrid',
                        name: 'Madrid'
                    },
                    {
                        id: 'Valencia',
                        name: 'Valencia'
                    },
                    {
                        id: 'Sevilla',
                        name: 'Sevilla'
                    },
                    {
                        id: 'Zaragoza',
                        name: 'Zaragoza'
                    },
                    {
                        id: 'Málaga',
                        name: 'Málaga'
                    },
                    {
                        id: 'Murcia',
                        name: 'Murcia'
                    },
                    {
                        id: 'Palma',
                        name: 'Palma de Mallorca'
                    },
                    {
                        id: 'Las Palmas',
                        name: 'Las Palmas de Gran Canaria'
                    },
                    {
                        id: 'Bilbao',
                        name: 'Bilbao'
                    },
                    {
                        id: 'Alicante',
                        name: 'Alicante'
                    },
                    {
                        id: 'Córdoba',
                        name: 'Córdoba'
                    },
                    {
                        id: 'Valladolid',
                        name: 'Valladolid'
                    },
                    {
                        id: 'Vigo',
                        name: 'Vigo'
                    },
                    {
                        id: 'Gijón',
                        name: 'Gijón'
                    },
                    {
                        id: 'Oviedo',
                        name: 'Oviedo'
                    },
                    {
                        id: 'Vitoria',
                        name: 'Vitoria-Gasteiz'
                    },
                    {
                        id: 'Pamplona',
                        name: 'Pamplona'
                    },
                    {
                        id: 'Logroño',
                        name: 'Logroño'
                    },
                    {
                        id: 'Santander',
                        name: 'Santander'
                    },
                    {
                        id: 'Burgos',
                        name: 'Burgos'
                    },
                    {
                        id: 'Salamanca',
                        name: 'Salamanca'
                    },
                    {
                        id: 'Albacete',
                        name: 'Albacete'
                    },
                    {
                        id: 'Toledo',
                        name: 'Toledo'
                    },
                    {
                        id: 'Badajoz',
                        name: 'Badajoz'
                    },
                    {
                        id: 'Huelva',
                        name: 'Huelva'
                    },
                    {
                        id: 'Cádiz',
                        name: 'Cádiz'
                    },
                    {
                        id: 'Jaén',
                        name: 'Jaén'
                    },
                    {
                        id: 'Granada',
                        name: 'Granada'
                    },
                    {
                        id: 'Almería',
                        name: 'Almería'
                    },
                    {
                        id: 'Huesca',
                        name: 'Huesca'
                    },
                    {
                        id: 'Teruel',
                        name: 'Teruel'
                    },
                    {
                        id: 'Cuenca',
                        name: 'Cuenca'
                    },
                    {
                        id: 'Guadalajara',
                        name: 'Guadalajara'
                    },
                    {
                        id: 'Ciudad Real',
                        name: 'Ciudad Real'
                    },
                    {
                        id: 'Cáceres',
                        name: 'Cáceres'
                    },
                    {
                        id: 'León',
                        name: 'León'
                    },
                    {
                        id: 'Palencia',
                        name: 'Palencia'
                    },
                    {
                        id: 'Soria',
                        name: 'Soria'
                    },
                    {
                        id: 'Segovia',
                        name: 'Segovia'
                    },
                    {
                        id: 'Ávila',
                        name: 'Ávila'
                    },
                    {
                        id: 'Zamora',
                        name: 'Zamora'
                    },
                    {
                        id: 'Lugo',
                        name: 'Lugo'
                    },
                    {
                        id: 'Ourense',
                        name: 'Ourense'
                    },
                    {
                        id: 'Pontevedra',
                        name: 'Pontevedra'
                    },
                    {
                        id: 'La Coruña',
                        name: 'La Coruña'
                    },
                    {
                        id: 'Lleida',
                        name: 'Lleida'
                    },
                    {
                        id: 'Girona',
                        name: 'Girona'
                    },
                    {
                        id: 'Tarragona',
                        name: 'Tarragona'
                    },
                    {
                        id: 'Castellón',
                        name: 'Castellón'
                    },
                    {
                        id: 'Teruel',
                        name: 'Teruel'
                    },
                    {
                        id: 'Huesca',
                        name: 'Huesca'
                    },
                    {
                        id: 'Zaragoza',
                        name: 'Zaragoza'
                    },
                ],
                'FR': [{
                        id: 'Paris',
                        name: 'Île-de-France'
                    },
                    {
                        id: 'Lyon',
                        name: 'Auvergne-Rhône-Alpes'
                    },
                    {
                        id: 'Marseille',
                        name: 'Provence-Alpes-Côte d\'Azur'
                    },
                ],
                'DE': [{
                        id: 'Berlin',
                        name: 'Berlin'
                    },
                    {
                        id: 'Hamburg',
                        name: 'Hamburg'
                    },
                    {
                        id: 'Munich',
                        name: 'Bavaria'
                    },
                ]
            };

            const provinces = localProvinces[countryCode] || [];
            populateProvinceSelect(provinces);
        }

        function populateProvinceSelect(provinces) {
            const provinceSelect = document.getElementById('province');
            provinceSelect.innerHTML = '<option value="">Seleccionar provincia</option>';

            if (Array.isArray(provinces)) {
                provinces.forEach(province => {
                    const option = document.createElement('option');
                    option.value = province.id;
                    option.textContent = province.name;
                    provinceSelect.appendChild(option);
                });
            }
        }
    </script>

    <style>
        .card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border-radius: 12px;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .border-dashed {
            border-style: dashed !important;
        }

        .address-details .row {
            border-bottom: 1px solid #f8f9fa;
            padding: 0.5rem 0;
        }

        .address-details .row:last-child {
            border-bottom: none;
        }

        .btn-sm {
            font-size: 0.875rem;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
        }

        .modal-lg {
            max-width: 800px;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .card-body {
            display: flex;
            flex-direction: column;
        }

        .address-details {
            flex-grow: 1;
        }

        .d-flex.gap-2 {
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .col-md-6.col-lg-4 {
                margin-bottom: 1rem;
            }

            .btn-sm {
                font-size: 0.8rem;
                padding: 0.25rem 0.5rem;
            }

            .address-details .row .col-4 {
                font-size: 0.8rem;
            }

            .address-details .row .col-8 {
                font-size: 0.9rem;
            }
        }

        .loading-spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #198754;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
@endsection
