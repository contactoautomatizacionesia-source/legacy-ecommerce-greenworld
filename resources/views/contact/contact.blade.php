@extends('layouts.app')
@section('content')
<div class="container-fluid mb-8">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="contact-us-section position-relative overflow-hidden z-1">
            <div class="container-fluid">
               <div class="contact-box rounded-2 bg-white overflow-hidden">
                  <div class="row g-4">
                     <div class="col-xl-5">
                        <div class="contact-left-box position-relative overflow-hidden z-1 p-6 d-flex flex-column h-100" data-background="assets/img/about/circle-half-fill.png">
                           <img src="assets/img/about/texture-overlay.png" alt="texture" class="position-absolute w-100 h-100 start-0 top-0 z--1">
                           <h3 class="mb-3">{{ trans($locale . '.contact details') }}</h3>
                           <p class="fs-sm">
                              <strong>{{ trans($locale . '.office address') }}:</strong>
                               {{ $options['address'] ?? '' }} - ({{ $options['postal_code'] ?? '' }}),
                               {{ $options['city_name'] ?? '' }},
                               {{ $options['province_name'] ?? '' }},
                               {{ $options['country_name'] ?? '' }}
                           </p>
                           <span class="spacer my-5"></span>
                           <ul class="contact-list">
                              <li class="d-flex align-items-center gap-3 flex-wrap">
                                 <span class="icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0">
                                    <i class="fa-brands fa-whatsapp"></i>
                                 </span>
                                 <div class="info">
                                     <h6 class="mb-0 mt-1 text-muted">{{ $options['whatsapp'] ?? '' }}</h6>
                                 </div>
                              </li>
                              <li class="d-flex align-items-center gap-3 flex-wrap mt-3">
                                 <span class="icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0">
                                    <i class='fas fa-phone-alt'></i>
                                 </span>
                                 <div class="info">
                                     <h6 class="mb-0 mt-1 text-muted">{{ $options['telephone'] ?? '' }}</h6>
                                 </div>
                              </li>
                              <li class="d-flex align-items-center gap-3 flex-wrap mt-3">
                                 <span class="icon d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0">
                                 <i class="fa-regular fa-envelope"></i>
                                 </span>
                                 <div class="info">
                                     <h6 class="mb-0 mt-1 text-muted">{{ $options['email'] ?? '' }}</h6>
                                 </div>
                              </li>
                           </ul>
                           <div class="mt-10">
                              <span class="fw-bold mb-3 d-block">{{ trans($locale . '.social share') }}:</span>
                              <div class="social-links d-flex align-items-center gap-2">
                                 <a class="bg-secondary" href="#"><i class="fab fa-facebook-f"></i></a>
                                 <a class="bg-secondary" href="#"><i class="fab fa-twitter"></i></a>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-7 mb-3">
                        <form action="{{ route('home.send_contact') }}" method="POST" class="contact-form ps-5 ps-xl-4 pt-6 pe-6 needs-validation" novalidate>
                        @csrf
                           <h3 class="mb-3">{{ trans($locale . '.Need Help') }}</h3>
                           <div class="row g-4">
                              <div class="col-sm-6">
                                 <div class="label-input-field">
                                    <label>{{ trans($locale . '.First Name') }}</label>
                                    <input type="text" name="first_name" class="form-control" placeholder="{{ trans($locale . '.First Name') }}" required>
                                    <div class="valid-feedback">{{trans($locale.'.looks good')}}!</div>
                                    <div class="invalid-feedback">{{trans($locale.'.please choose a')}} {{ trans($locale . '.First Name') }}.</div>
                                 </div>
                              </div>
                              <div class="col-sm-6">
                                 <div class="label-input-field">
                                    <label>{{ trans($locale . '.Last Name') }}</label>
                                    <input type="text" name="last_name" class="form-control" placeholder="{{ trans($locale . '.Last Name') }}" required>
                                    <div class="valid-feedback">{{trans($locale.'.looks good')}}!</div>
                                    <div class="invalid-feedback">{{trans($locale.'.please choose a')}} {{ trans($locale . '.Last Name') }}.</div>
                                 </div>
                              </div>
                              <div class="col-sm-6">
                                 <div class="label-input-field">
                                    <label>{{ trans($locale . '.Email Address') }}</label>
                                    <input type="email" name="email" class="form-control" placeholder="{{ trans($locale . '.Email Address') }}" required>
                                    <div class="valid-feedback">{{trans($locale.'.looks good')}}!</div>
                                    <div class="invalid-feedback">{{trans($locale.'.please choose a')}} {{ trans($locale . '.Email Address') }}.</div>
                                 </div>
                              </div>
                              <div class="col-sm-6">
                                 <div class="label-input-field">
                                    <label>{{ trans($locale . '.Phone') }}</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="{{ trans($locale . '.Phone') }}" required>
                                    <div class="valid-feedback">{{trans($locale.'.looks good')}}!</div>
                                    <div class="invalid-feedback">{{trans($locale.'.please choose a')}} {{ trans($locale . '.Phone') }}.</div>
                                 </div>
                              </div>
                              <div class="col-12">
                                 <div class="checkbox-fields d-flex align-items-center gap-3 flex-wrap my-2">
                                    <div class="single-field d-inline-flex align-items-center gap-2">
                                       <div class="theme-checkbox">
                                          <input type="checkbox" name="delivery_problem" id="delivery_problem">
                                          <span class="checkbox-field"><i class="fas fa-check"></i></span>
                                       </div>
                                       <label for="delivery" class="fw-semibold">{{ trans($locale . '.Delivery Problem') }}</label>
                                    </div>
                                    <div class="single-field d-inline-flex align-items-center gap-2">
                                       <div class="theme-checkbox">
                                          <input type="checkbox" name="customer_service" id="customer_service">
                                          <span class="checkbox-field"><i class="fas fa-check"></i></span>
                                       </div>
                                       <label for="service" class="fw-semibold">{{ trans($locale . '.Customer Service') }}</label>
                                    </div>
                                    <div class="single-field d-inline-flex align-items-center gap-2">
                                       <div class="theme-checkbox">
                                          <input type="checkbox" name="others_service" id="others_service">
                                          <span class="checkbox-field"><i class="fas fa-check"></i></span>
                                       </div>
                                       <label for="others" class="fw-semibold">{{ trans($locale . '.Others Service') }}</label>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-12">
                                 <div class="label-input-field">
                                    <label>{{ trans($locale . '.Messages') }}</label>
                                    <textarea name="message" class="form-control" placeholder="{{ trans($locale . '.Write your message') }}" rows="4" required></textarea>
                                    <div class="valid-feedback">{{trans($locale.'.looks good')}}!</div>
                                    <div class="invalid-feedback">{{trans($locale.'.please choose a')}} {{ trans($locale . '.Write your message') }}.</div>
                                 </div>
                              </div>
                              <div class="col-12">
                                 <div class="checkbox-fields d-flex align-items-center gap-3 flex-wrap my-2">
                                    <div class="single-field d-inline-flex align-items-center gap-2 form-check">
                                       <div class="theme-checkbox">
                                          <input type="checkbox" name="privacy_policy" id="privacy_policy" class="form-control form-check-input" required>
                                          <span class="checkbox-field"><i class="fas fa-check"></i></span>
                                       </div>
                                       <div class="valid-feedback">{{trans($locale.'.looks good')}}!</div>
                                       <div class="invalid-feedback">{{trans($locale.'.please choose a')}} {{ trans($locale . '.Privacy Policy') }}.</div>
                                       <label for="others" class="fs-xs">
                                          {{ trans($locale.'.By sending my personal data I confirm that I have read and accept the') }}
                                          <a class="fw-semibold" href="{{ route('home.policies_', [ 'type'=>urlencode('privacy_policy') ]) }}">
                                             {{ trans($locale.'.Privacy Policy') }}
                                          </a>
                                       </label>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <input type="hidden" name="type_contact" value="2" required readonly>
                           <button type="submit" class="btn btn-primary btn-md rounded-1 mt-6">{{ trans($locale . '.Send Message') }}</button>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>
@endsection
