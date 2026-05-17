@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-12 p-0 text-sm text-muted">
                @include('components.viewHeader')



                <section class="ab-about-section position-relative z-1 overflow-hidden mb-10">
                    <div class="container">
                        <div class="row g-5 g-xl-4 bg-white rounded shadow py-3 mx-1">
                            <div class="col-xl-3">
                                <div class="ab-left">
                                    <img src="assets/img/about/recentpost.png" alt="image" class="img-fluid mb-20">
                                    <div class="text-end">
                                        <div class="ab-quote p-4 text-start">
                                            <h4 class="mb-0 fw-normal text-white">
                                                “{{ trans($locale . '.slogan') }}” <br>
                                                <span class="fs-md fw-medium position-relative">Mundoenverde</span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-9">
                                <p class="h5 text-muted">{{ trans($locale . '.' . $title) }}</p>
                                <iframe class="rounded shadow"
                                    src="http://docs.google.com/gview?url=https://Verdeyvida.com/policies/{{ $document }}.docx&embedded=true"
                                    style="width:100%; height:900px;" frameborder="0"></iframe>
                                <script>
                                    $('.ndfHFb-c4YZDc-GSQQnc-LgbsSe').hide();
                                </script>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
@endsection
