@extends('layouts.account')

@section('account-content')
    <div class="container-fluid px-0">
        <h1 class="fs-3 fw-bold mb-4 text-success">Mis datos</h1>
        @php
            session('alert')
        @endphp
        @if (session('alert'))
            <div class="alert alert-success">{{ session('alert') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row g-4">
            <!-- Caja de datos personales -->
            <div class="col-lg-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom-0 d-flex align-items-center">
                        <i class="bi bi-person fs-5 me-2"></i>
                        <span class="fw-semibold">Mis datos</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('account.data.save') }}" autocomplete="off">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        value="{{ old('first_name', $user->firts_name ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Apellidos</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        value="{{ old('last_name', $user->last_name ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email', $user->email ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Teléfono</label>
                                    <input type="text" class="form-control" id="phone" name="phone"
                                        value="{{ old('phone', $user->telephone ?? '') }}">
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-success px-4">
                                    Guardar <i class="bi bi-check-circle ms-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Caja de cambio de contraseña -->
            <div class="col-lg-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom-0 d-flex align-items-center">
                        <i class="bi bi-lock fs-5 me-2"></i>
                        <span class="fw-semibold">Cambio de contraseña</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('account.data.save') }}" autocomplete="off">
                            @csrf
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Contraseña Actual</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="current_password"
                                        name="current_password">
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('current_password')"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Contraseña nueva</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password" name="new_password">
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('new_password')"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="new_password_confirmation" class="form-label">Repetir contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password_confirmation"
                                        name="new_password_confirmation">
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('new_password_confirmation')"><i
                                            class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-success px-4">
                                    Guardar <i class="bi bi-check-circle ms-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Caja de preferencias de privacidad/newsletter -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom-0 d-flex align-items-center">
                <i class="bi bi-envelope fs-5 me-2"></i>
                <span class="fw-semibold">Preferencias de privacidad</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('account.data.save') }}" id="newsletter-form">
                    @csrf
                    <div class="form-check mb-2">
                        <input type="hidden" name="newsletter" value="0">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            value="1"
                            id="newsletter"
                            name="newsletter"
                            {{ old('newsletter', $user->newsletter ?? false) ? 'checked' : '' }}
                            onchange="document.getElementById('newsletter-form').submit();"
                        >
                        <label class="form-check-label fw-semibold text-success" for="newsletter">
                            Sí, quiero que me mantengan informado por correo electrónico, email y SMS sobre las noticias y
                            ofertas.
                        </label>
                    </div>
                    <small class="text-muted d-block mt-2">
                        No compartimos tus datos con terceros. Puedes darte de baja en cualquier momento.
                    </small>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePassword(id) {
                const input = document.getElementById(id);
                if (input.type === 'password') {
                    input.type = 'text';
                } else {
                    input.type = 'password';
                }
            }
        </script>
    @endpush
@endsection
