@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12 p-0 text-sm text-muted">
            <div class="gstore-breadcrumb-a position-relative z-1 overflow-hidden mt-3">
                <img src="{{ env('APP_URL') }}/assets/img/shapes/bg-shape-6.png" alt="bg-shape"
                    class="position-absolute start-0 z--1 w-100 bg-shape">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="breadcrumb-content d-flex">
                                <nav>
                                    <ol class="breadcrumb justify-content-center ml-auto">
                                        <li class="breadcrumb-item fw-bold" aria-current="page">
                                            <a href="/">{{ trans($locale . '.home') }}</a>
                                        </li>
                                        <li class="breadcrumb-item fw-bold" aria-current="page">
                                            {{ trans($locale . '.Sign In') }}
                                        </li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <section class="product-details-area pb-20">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5 col-12 tt-login-img img-cover shadow rounded"
                            data-background="{{ env('APP_URL') }}/assets/img/banner/recentpost.png"></div>
                        <div class="col-lg-5 col-12 bg-white d-flex p-0 tt-login-col">
                            <div class="w-100 p-3 p-md-6 p-lg-6 py-7">
                                <div class="mb-7 text-center">
                                    <a href="/">
                                        <img src="{{ env('APP_URL') }}/assets/img/logo.png" alt="logo">
                                    </a>
                                </div>
                                <h2 class="mb-4 h3 text-center">
                                    @php
                                        $translationKey = 'Bienvenidos a Verde y Vida.';
                                        $translated = trans($locale . '.' . $translationKey);
                                    @endphp

                                    @if ($translated === $locale . '.' . $translationKey)
                                        Bienvenidos a <span class="text-success">Verde y <span class="text-success">Vida.</span></span>
                                    @else
                                        {!! $translated !!}
                                    @endif
                                </h2>
                                @if (isset($alert))
                                <div class="col-sm-12">
                                    <div class="alert alert-success" role="alert">
                                        {{ $alert }}
                                    </div>
                                </div>
                                @endif
                                <div class="flex justify-center mb-6">
                                    <div class="row g-3">
                                        <div class="col-sm-6 pe-sm-1 mb-2 mb-sm-0">
                                            <button id="tab-signin"
                                                class="btn btn-success w-100 rounded-none rounded-l-lg"
                                                type="button">
                                                @php
                                                    $translationKey = 'Ya soy cliente';
                                                    $translated = trans($locale . '.' . $translationKey);
                                                @endphp

                                                @if ($translated === $locale . '.' . $translationKey)
                                                    Ya soy cliente
                                                @else
                                                    {{ $translated }}
                                                @endif
                                            </button>
                                        </div>
                                        <div class="col-sm-6 ps-sm-1">
                                            <button id="tab-signup"
                                                class="btn btn-outline w-100 rounded-none rounded-r-lg"
                                                type="button">
                                                @php
                                                    $translationKey = 'Soy nuevo';
                                                    $translated = trans($locale . '.' . $translationKey);
                                                @endphp

                                                @if ($translated === $locale . '.' . $translationKey)
                                                    Soy nuevo
                                                @else
                                                    {{ $translated }}
                                                @endif
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div id="signin-form" class="tab-content">
                                    <form id="formSignin" method="POST" action="{{ route('user.login') }}"
                                        class="tt-login-form-wrap w-100 needs-validation" novalidate>
                                        @csrf
                                        <div class="mb-4">
                                            <label class="fw-bold text-dark fs-sm mb-1">
                                                @php
                                                    $translationKey = 'Ya soy cliente';
                                                    $translated = trans($locale . '.' . $translationKey);
                                                @endphp

                                                @if ($translated === $locale . '.' . $translationKey)
                                                    Ya soy cliente
                                                @else
                                                    {{ $translated }}
                                                @endif
                                            </label>
                                            <input name="email" type="email"
                                                placeholder="{{ trans($locale . '.Enter your email') }}"
                                                class="form-control theme-input" required>
                                            <div class="invalid-feedback">{{ trans($locale . '.Enter the email') }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="fw-bold text-dark fs-sm mb-1">{{ trans($locale . '.Password') }}</label>
                                            <div class="check-password position-relative">
                                                <input name="password" type="password"
                                                    placeholder="{{ trans($locale . '.Password') }}"
                                                    class="form-control theme-input" required>
                                                <span
                                                    class="eye eye-icon position-absolute end-0 top-50 translate-middle-y pe-3"><i
                                                        class="fa-solid fa-eye"></i></span>
                                                <span
                                                    class="eye eye-slash position-absolute end-0 top-50 translate-middle-y pe-3 d-none"><i
                                                        class="fa-solid fa-eye-slash"></i></span>
                                                <div class="invalid-feedback">{{ trans($locale . '.Enter your password') }}</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remember"
                                                    id="remember">
                                                <label class="form-check-label" for="remember">
                                                    @php
                                                        $translationKey = 'Has olvidado tu contraseña?';
                                                        $translated = trans($locale . '.' . $translationKey);
                                                    @endphp

                                                    @if ($translated === $locale . '.' . $translationKey)
                                                        Has olvidado tu contraseña?
                                                    @else
                                                        {{ $translated }}
                                                    @endif
                                                </label>
                                            </div>
                                            <a href="{{ route('user.forgot') }}" class="text-success">
                                                @php
                                                    $translationKey = 'Recupérala aquí';
                                                    $translated = trans($locale . '.' . $translationKey);
                                                @endphp

                                                @if ($translated === $locale . '.' . $translationKey)
                                                    Recupérala aquí
                                                @else
                                                    {{ $translated }}
                                                @endif
                                            </a>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="comms"
                                                id="comms">
                                            <label class="form-check-label" for="comms">
                                                @php
                                                    $translationKey = 'Acepto recibir comunicaciones comerciales personalizadas de Verde y Vida.';
                                                    $translated = trans($locale . '.' . $translationKey);
                                                @endphp

                                                @if ($translated === $locale . '.' . $translationKey)
                                                    Acepto recibir comunicaciones <span class="text-success">comerciales</span> personalizadas de <span class="text-success">Verde y Vida</span>. <a href="https://verdeyvida.com/pages/pol%C3%ADticadeprivacidad" class="text-success">Política de privacidad</a>
                                                @else
                                                    {!! $translated !!}
                                                @endif
                                            </label>
                                        </div>
                                        <button type="submit" class="btn btn-success w-100">
                                            @php
                                                $translationKey = 'Iniciar sesión';
                                                $translated = trans($locale . '.' . $translationKey);
                                            @endphp

                                            @if ($translated === $locale . '.' . $translationKey)
                                                Iniciar sesión
                                            @else
                                                {{ $translated }}
                                            @endif
                                        </button>
                                    </form>
                                </div>
                                <div id="signup-form" class="tab-content d-none">
                                    <form id="form-user-create" method="POST" action="{{ route('user.create') }}"
                                        class="tt-login-form-wrap w-100 needs-validation" novalidate>
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-sm-6">
                                                <input name="firts_name" type="text"
                                                    placeholder="{{ trans($locale . '.First Name') }}"
                                                    class="form-control theme-input" required>
                                                <div class="invalid-feedback">{{ trans($locale . '.Enter your first name') }}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <input name="last_name" type="text"
                                                    placeholder="{{ trans($locale . '.Last Name') }}"
                                                    class="form-control theme-input" required>
                                                <div class="invalid-feedback">{{ trans($locale . '.Enter your last name') }}</div>
                                            </div>
                                            <div class="col-sm-12">
                                                <input name="telephone" type="text"
                                                    placeholder="{{ trans($locale . '.Phone') }}"
                                                    class="form-control theme-input" required>
                                                <div class="invalid-feedback">{{ trans($locale . '.Enter your phone') }}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <input name="user" type="text"
                                                    placeholder="{{ trans($locale . '.User') }}"
                                                    class="form-control theme-input" required>
                                                <div class="invalid-feedback">{{ trans($locale . '.Enter your username') }}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <input name="email" type="email"
                                                    placeholder="{{ trans($locale . '.Enter your email') }}"
                                                    class="form-control theme-input" required>
                                                <div class="invalid-feedback">{{ trans($locale . '.Enter the email') }}</div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="check-password position-relative">
                                                    <input name="password" type="password"
                                                        placeholder="{{ trans($locale . '.Password') }}"
                                                        class="form-control theme-input" required>
                                                    <span
                                                        class="eye eye-icon position-absolute end-0 top-50 translate-middle-y pe-3"><i
                                                            class="fa-solid fa-eye"></i></span>
                                                    <span
                                                        class="eye eye-slash position-absolute end-0 top-50 translate-middle-y pe-3 d-none"><i
                                                            class="fa-solid fa-eye-slash"></i></span>
                                                    <div class="invalid-feedback">{{ trans($locale . '.Enter your password') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="checkbox" name="terms"
                                                id="terms" required>
                                            <label class="form-check-label" for="terms">
                                                @php
                                                    $translationKey = 'Al registrarme, acepto las Condiciones generales de venta';
                                                    $translated = trans($locale . '.' . $translationKey);
                                                @endphp

                                                @if ($translated === $locale . '.' . $translationKey)
                                                    Al registrarme, acepto las <a href="https://verdeyvida.com/pages/condicionesgeneralesdeventa" class="text-success">Condiciones generales de venta</a>
                                                @else
                                                    {!! $translated !!}
                                                @endif
                                            </label>
                                        </div>
                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="checkbox" name="comms_new"
                                                id="comms_new" required>
                                            <label class="form-check-label" for="comms_new">
                                                @php
                                                    $translationKey = 'Acepto recibir comunicaciones comerciales personalizadas de Verde y Vida.';
                                                    $translated = trans($locale . '.' . $translationKey);
                                                @endphp

                                                @if ($translated === $locale . '.' . $translationKey)
                                                    Acepto recibir comunicaciones <span class="text-success">comerciales</span> personalizadas de <span class="text-success">Verde y Vida</span>. <a href="https://verdeyvida.com/pages/pol%C3%ADticadeprivacidad" class="text-success">Política de privacidad</a>
                                                @else
                                                    {!! $translated !!}
                                                @endif
                                            </label>
                                        </div>
                                        <button id="create_account" type="button"
                                            class="btn btn-success w-100 mt-3">
                                            @php
                                                $translationKey = 'Crear cuenta';
                                                $translated = trans($locale . '.' . $translationKey);
                                            @endphp

                                            @if ($translated === $locale . '.' . $translationKey)
                                                Crear cuenta
                                            @else
                                                {{ $translated }}
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkout = "{{ request()->get('checkout') }}";
        const tabSignin = document.getElementById('tab-signin');
        const tabSignup = document.getElementById('tab-signup');
        const signinForm = document.getElementById('signin-form');
        const signupForm = document.getElementById('signup-form');
        tabSignin.addEventListener('click', function() {
            tabSignin.classList.add('btn-success');
            tabSignin.classList.remove('btn-outline');
            tabSignup.classList.remove('btn-success');
            tabSignup.classList.add('btn-outline');
            signinForm.classList.remove('d-none');
            signupForm.classList.add('d-none');
        });
        tabSignup.addEventListener('click', function() {
            tabSignup.classList.add('btn-success');
            tabSignup.classList.remove('btn-outline');
            tabSignin.classList.remove('btn-success');
            tabSignin.classList.add('btn-outline');
            signupForm.classList.remove('d-none');
            signinForm.classList.add('d-none');
        });
        if (checkout) {
            tabSignup.click();
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formCreate = document.getElementById('form-user-create');
        if (formCreate) {
            formCreate.addEventListener('submit', function(e) {
                const btn = document.getElementById('create_account');
                if (btn) {
                    btn.disabled = true;
                    @php
                        $translationKey = 'Procesando...';
                        $translated = trans($locale . '.' . $translationKey);
                    @endphp
                    btn.innerText = '{{ $translated === $locale . "." . $translationKey ? "Procesando..." : $translated }}';
                }
            });
        }
    });
</script>
@endsection