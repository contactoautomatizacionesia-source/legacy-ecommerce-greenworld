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
                              <li class="breadcrumb-item fw-bold" aria-current="page"><a href="/">{{ trans($locale.'.Home') }}</a></li>
                              <li class="breadcrumb-item fw-bold" aria-current="page">{{ trans($locale.'.Restore password') }}</li>
                           </ol>
                        </nav>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <section class="product-details-area pb-20">
            <div class="container">
               <div class="text-center section-title">
                  <h5 class="d-inline-block px-2 my-3 text-muted">{{ trans($locale.'.Restore password') }}</h5>
               </div>
               <div class="row justify-content-center">
                  <div class="col-lg-8 col-12 bg-white d-flex p-0 tt-login-col">
                     <form id="formForgot" method="POST" action="{{ route('user.restore_password') }}" class="tt-login-form-wrap p-3 p-md-6 p-lg-6 py-7 w-100 needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                           @if (isset($alert))
                              <div class="col-sm-12">
                                 <div class="alert alert-success" role="alert">
                                    {{ $alert }}
                                 </div>
                              </div>
                           @endif
                           <div class="col-sm-12">
                              <div class="input-field">
                                 <label class="fw-bold fs-sm mb-1 col-3">{{ trans($locale.'.Email') }}</label>
                                 <input name="email" type="email" placeholder="{{ trans($locale.'.Enter your email') }}" class="form-control theme-input" require>
                                 <div class="invalid-feedback">{{ trans($locale.'.Enter the email') }}</div>
                              </div>
                           </div>
                        </div>
                        <div class="row g-4 mt-1">
                           <div class="col-sm-12 d-flex justify-content-center">
                              <button type="submit" class="btn btn-primary w-50 btn-sm me-1">
                                 {{ trans($locale.'.Send Password Reset Link') }}
                              </button>
                           </div>
                           <div class="mb-0 fs-xs mt-4 d-flex justify-content-center">
                              {{ trans($locale.'.Don t have an Account') }}?
                              <a class="ms-3" href="{{ route('user.signup') }}">{{ trans($locale.'.Sign Up') }}</a>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </section>

      </div>
   </div>
</div>
@endsection
