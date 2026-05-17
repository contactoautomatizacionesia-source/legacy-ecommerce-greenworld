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
                              <li class="breadcrumb-item fw-bold" aria-current="page"><a href="/">{{ trans($locale.'.home') }}</a></li>
                              <li class="breadcrumb-item fw-bold" aria-current="page">{{ trans($locale.'.Sign In') }}</li>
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
                  <h5 class="d-inline-block px-2 my-3 text-muted">{{ trans($locale.'.Update Password') }}</h5>
               </div>
               <div class="row justify-content-center">
                  <div class="col-lg-8 col-12 bg-white d-flex p-0 tt-login-col">
                     <form id="formUpdatePassword" method="POST" action="{{ route('user.update_password') }}" class="tt-login-form-wrap p-3 p-md-6 p-lg-6 py-7 w-100 needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                           <div class="col-sm-12">
                              <div class="input-field check-password">
                                 <label class="fw-bold text-dark fs-sm mb-1">{{ trans($locale.'.Password') }}</label>
                                 <div class="check-password">
                                    <input id="password" name="password" type="password" placeholder="{{ trans($locale.'.Password') }}" class="form-control theme-input" require>
                                    <span class="eye eye-icon"><i class="fa-solid fa-eye"></i></span>
                                    <span class="eye eye-slash"><i class="fa-solid fa-eye-slash"></i></span>
                                    <div class="valid-feedback">{{ trans($locale.'.Looks good') }}!</div>
                                    <div class="invalid-feedback">{{ trans($locale.'.Enter your password') }}</div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="input-field check-password">
                                 <label class="fw-bold text-dark fs-sm mb-1">{{ trans($locale.'.Confirm Password') }}</label>
                                 <div class="check-password">
                                    <input id="confirm_password" name="confirm_password" type="password" placeholder="{{ trans($locale.'.Confirm Password') }}" class="form-control theme-input" require>
                                    <span class="eye eye-icon"><i class="fa-solid fa-eye"></i></span>
                                    <span class="eye eye-slash"><i class="fa-solid fa-eye-slash"></i></span>
                                    <div class="valid-feedback">{{ trans($locale.'.Looks good') }}!</div>
                                    <div class="invalid-feedback">{{ trans($locale.'.Enter your password') }}</div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="row g-4 mt-4">
                           <div class="col-sm-12 d-flex justify-content-center">
                              <input name="code" type="hidden" class="form-control" value="{{ $code }}">
                              <button id="update_password" type="button" class="btn btn-primary w-50 btn-sm me-1">
                                 {{ trans($locale.'.Update Password') }}
                              </button>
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
