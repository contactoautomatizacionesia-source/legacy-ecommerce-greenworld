@extends('layouts.app')
@section('content')
    <div class="container-fluid mb-20">
        <div class="row justify-content-center">
            <div class="col-md-12 p-0 text-sm text-muted">
                @include('components.viewHeader')

                <section class="contact-us-section position-relative z-1">
                    <div class="container">
                        <div class="row g-4">
                            <div class="col-xl-12 bg-white shadow rounded px-3 text-dark">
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
