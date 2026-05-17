@extends('layouts.app')
@section('content')
<div class="container-fluid">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">

         <div class="gstore-breadcrumb-a position-relative z-1 overflow-hidden mt-3">
            <img src="{{ env('APP_URL') }}/assets/img/shapes/bg-shape-6.png" alt="bg-shape" class="position-absolute start-0 z--1 w-100 bg-shape">
            <div class="container">
               <div class="row">
                  <div class="col-12">
                     <div class="breadcrumb-content d-flex">
                        <nav>
                           <ol class="breadcrumb justify-content-center ml-auto">
                              <li class="breadcrumb-item fw-bold" aria-current="page"><a href="/">{{ trans($locale . '.home') }}</a></li>
                              <li class="breadcrumb-item fw-bold" aria-current="page">{{ trans($locale.'.Sign Up') }}</li>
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
                  <div class="col-lg-5 col-12 tt-login-img shadow rounded" data-background="{{ env('APP_URL') }}/assets/img/banner/recentpost.png"></div>
                  <div class="col-lg-5 col-12 bg-white d-flex p-0 tt-login-col shadow">
                     <form id="form-user-create" method="POST" action="{{ route('user.create') }}" class="tt-login-form-wrap p-3 p-md-6 p-lg-6 py-7 w-100 needs-validation" novalidate>
                        @csrf
                        <div class="text-center mb-7">
                           <a href="/"><img src="{{ env('APP_URL') }}/assets/img/logo.png" alt="logo"></a>
                        </div>
                        <p class="fs-xs">{{ trans($locale.'.Already have an account') }}? <a href="{{ route('user.signin') }}" class="text-secondary">{{ trans($locale.'.Sign In') }}</a></p>
                        <div class="row g-3">
                           <div class="col-sm-6">
                              <div class="input-field">
                                 <input name="firts_name" type="text" placeholder="{{ trans($locale . '.First Name') }}" class="form-control theme-input" required>
                                 <div class="invalid-feedback">{{ trans($locale . '.Enter your first name') }}</div>
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="input-field">
                                 <input name="last_name" type="text" placeholder="{{ trans($locale . '.Last Name') }}" class="form-control theme-input" required>
                                 <div class="invalid-feedback">{{ trans($locale . '.Enter your last name') }}</div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="input-field">
                                 <input name="telephone" type="text" placeholder="{{ trans($locale . '.Phone') }}" class="form-control theme-input" required>
                                 <div class="invalid-feedback">{{ trans($locale . '.Enter your phone') }}</div>
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="input-field">
                                 <input name="user" type="text" placeholder="{{ trans($locale . '.User') }}" class="form-control theme-input" required>
                                 <div class="invalid-feedback">{{ trans($locale . '.Enter your username') }}</div>
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="input-field">
                                 <input name="email" type="email" placeholder="{{ trans($locale . '.Email Address') }}" class="form-control theme-input" required>
                                 <div class="invalid-feedback">{{ trans($locale . '.Enter the email address') }}</div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="input-field check-password">
                                 <input name="password" type="password" placeholder="{{ trans($locale . '.Password') }}" class="form-control theme-input" required>
                                 <span class="eye eye-icon"><i class="fa-solid fa-eye"></i></span>
                                 <span class="eye eye-slash"><i class="fa-solid fa-eye-slash"></i></span>
                                 <div class="invalid-feedback">{{ trans($locale . '.Enter your password') }}</div>
                              </div>
                           </div>
                        </div>

                        <!-- CHECKBOXES DE TÉRMINOS Y COMUNICACIONES -->
                        <div class="form-check mt-3">
                           <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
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
                           <input class="form-check-input" type="checkbox" name="comms_new" id="comms_new" required>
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

                        <div class="row g-4 mt-4">
                           <div class="col-sm-12 d-flex">
                              <button id="create_account" type="button" class="btn btn-primary btn-sm w-50 me-1">
                                 {{ trans($locale.'.Create Account') }}
                              </button>
                           </div>
                        </div>

                        <p class="mb-0 fs-xxs mt-4 text-center">
                           @php
                               $translationKey = 'Al registrarme, acepto las Condiciones generales de venta y la Política de privacidad';
                               $translated = trans($locale . '.' . $translationKey);
                           @endphp

                           @if ($translated === $locale . '.' . $translationKey)
                               Al registrarme, acepto las 
                               <a href="https://verdeyvida.com/pages/condicionesgeneralesdeventa" class="text-dark">Condiciones generales de venta</a>
                               y la
                               <a href="https://verdeyvida.com/pages/pol%C3%ADticadeprivacidad" class="text-dark">Política de privacidad</a>
                           @else
                               {!! $translated !!}
                           @endif
                        </p>
                     </form>
                  </div>
               </div>
            </div>
         </section>

      </div>
   </div>
</div>
@endsection