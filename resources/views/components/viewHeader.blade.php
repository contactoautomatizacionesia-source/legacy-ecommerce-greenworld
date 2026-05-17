<div class="gstore-breadcrumb-a position-relative z-1 overflow-hidden my-3">
    <img src="{{ env('APP_URL') }}/assets/img/shapes/bg-shape-6.png" alt="bg-shape"
        class="position-absolute start-0 z--1 w-100 bg-shape">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb-content d-flex">
                    <nav>
                        <ol class="breadcrumb justify-content-center">
                            @foreach ($breadcrumbs as $row)
                                <li class="breadcrumb-item fw-bold {{ is_null($row['href']) ? 'active' : '' }}"
                                    {{ is_null($row['href']) ? 'aria-current=page' : '' }}>
                                    @if (is_null($row['href']))
                                        <!-- TRADUCCIÓN PARA BREADCRUMB ACTIVO -->
                                        @php
                                            $translationKey = $locale . '.' . $row['name'];
                                            $translated = __($translationKey);
                                        @endphp

                                        @if ($translated === $translationKey)
                                            {{ $row['name'] }}
                                        @else
                                            {{ $translated }}
                                        @endif
                                        <!-- FIN TRADUCCIÓN -->
                                    @else
                                        <a href="{{ $row['href'] }}">
                                            <!-- TRADUCCIÓN PARA BREADCRUMB CON ENLACE -->
                                            @php
                                                $translationKey = $locale . '.' . $row['name'];
                                                $translated = __($translationKey);
                                            @endphp

                                            @if ($translated === $translationKey)
                                                {{ $row['name'] }}
                                            @else
                                                {{ $translated }}
                                            @endif
                                            <!-- FIN TRADUCCIÓN -->
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-4 d-flex align-items-end justify-content-center">
                <div class="text-center section-title">
                    {{-- <h4 class="px-2 mb-3 text-muted">{{ __($title) }}</h4> --}}
                </div>
            </div>
        </div>
    </div>
</div>