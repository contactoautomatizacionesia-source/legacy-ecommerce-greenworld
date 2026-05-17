@extends('layouts.app')
@section('content')
    <div class="container-fluid mb-20">
        <div class="row justify-content-center">
            <div class="col-md-12 p-0 text-sm text-muted">
                @include('components.viewHeader')
                {!! $page !!}
            </div>
        </div>
    </div>
@endsection
