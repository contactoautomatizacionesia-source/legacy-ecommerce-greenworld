{{-- resources/views/layouts/account.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row min-vh-100 bg-light">
        {{-- Sidebar --}}
        <button class="btn btn-success d-md-none m-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#accountSidebar"
            aria-controls="accountSidebar" aria-label="Abrir menú de cuenta">
            <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            Menú de cuenta
        </button>
        <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="accountSidebar"
            aria-labelledby="accountSidebarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="accountSidebarLabel">Mi cuenta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
            </div>
            <div class="offcanvas-body p-0">
                <nav class="d-flex flex-column h-100 py-4">
                    <ul class="nav nav-pills flex-column flex-fill">
                        <li class="nav-item">
                            <a href="{{ route('account.orders') }}"
                                class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.orders') ? 'active bg-success text-white' : 'text-dark' }}">
                                <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                Mis pedidos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('account.tracking') }}"
                                class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.tracking') ? 'active bg-success text-white' : 'text-dark' }}">
                                <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Seguimiento de pedidos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('account.coupons') }}"
                                class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.coupons') ? 'active bg-success text-white' : 'text-dark' }}">
                                <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                    </path>
                                </svg>
                                Mis cupones
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('account.data') }}"
                                class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.data') ? 'active bg-success text-white' : 'text-dark' }}">
                                <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                Mis datos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('account.addresses') }}"
                                class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.addresses') ? 'active bg-success text-white' : 'text-dark' }}">
                                <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                    </path>
                                </svg>
                                Direcciones
                            </a>
                        </li>
                    </ul>
                    <div class="p-3 border-top">
                        <form method="POST" action="{{ route('user.signout') }}">
                            @csrf
                            <button type="submit"
                                class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center">
                                <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </div>
        <aside class="bg-white border-end d-none d-md-flex flex-column" style="width: 256px; min-height: 100vh;">
            <nav class="d-flex flex-column h-60 py-5">
                <ul class="nav nav-pills flex-column flex-fill">
                    <li class="nav-item">
                        <a href="{{ route('account.data') }}"
                            class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.data') ? 'active bg-success text-white' : 'text-dark' }}">
                            <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Mis datos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('account.addresses') }}"
                            class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.addresses') ? 'active bg-success text-white' : 'text-dark' }}">
                            <svg class="me-2"xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                viewBox="0 0 576 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                <path
                                    d="M512 80c8.8 0 16 7.2 16 16l0 320c0 8.8-7.2 16-16 16L64 432c-8.8 0-16-7.2-16-16L48 96c0-8.8 7.2-16 16-16l448 0zM64 32C28.7 32 0 60.7 0 96L0 416c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32zM208 256a64 64 0 1 0 0-128 64 64 0 1 0 0 128zm-32 32c-44.2 0-80 35.8-80 80c0 8.8 7.2 16 16 16l192 0c8.8 0 16-7.2 16-16c0-44.2-35.8-80-80-80l-64 0zM376 144c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-80 0zm0 96c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-80 0z" />
                            </svg>
                            Direcciones
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('account.orders') }}"
                            class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.orders') ? 'active bg-success text-white' : 'text-dark' }}">
                            <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            Mis pedidos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('account.tracking') }}"
                            class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.tracking') ? 'active bg-success text-white' : 'text-dark' }}">
                            <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Seguimiento de pedidos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('account.coupons') }}"
                            class="nav-link d-flex align-items-center px-3 py-2 text-decoration-none {{ request()->routeIs('account.coupons') ? 'active bg-success text-white' : 'text-dark' }}">
                            <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            Mis cupones
                        </a>
                    </li>
                </ul>
                <div class="p-3 border-top">
                    <a href="{{ route('user.signout') }}"
                        class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center">
                        <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        Cerrar sesión
                    </a>
                </div>
            </nav>
        </aside>

        {{-- Contenido dinámico --}}
        <main class="flex-fill p-4">
            @yield('account-content')
        </main>
    </div>

    <style>
        .nav-link:not(.active):hover {
            background-color: #f8f9fa !important;
            color: #495057 !important;
        }

        .nav-link.active {
            background-color: #198754 !important;
            color: white !important;
        }

        .btn-outline-secondary:hover {
            background-color: #f8d7da !important;
            color: #721c24 !important;
            border-color: #f5c6cb !important;
        }

        .nav-link {
            transition: all 0.2s ease-in-out;
        }

        .btn {
            transition: all 0.2s ease-in-out;
        }
    </style>
@endsection
