<!-- resources/views/components/product-slider-home.blade.php -->
<div class="vertical-product-card rounded-2 position-relative swiper-slide py-6">
    <div class="thumbnail position-relative text-center">
        @php
            $image = isset($row->images) && is_string($row->images) ? trim(explode(",", $row->images)[0]) : '';
            $alt = isset($row->seo) && is_string($row->seo) ? explode('_', $row->seo)[0] : 'Producto';
        @endphp
        @if (!empty($image))
            <img src="{{ rtrim($crm, '/') . '/' . ltrim($image, '/') }}" alt="{{ $alt }}" class="img-fluid img-contain img-details-interesed">
        @else
            <img src="{{ $crm }}/placeholder.jpg" alt="Producto no disponible" class="img-fluid img-contain img-details-interesed">
        @endif
        {{-- <div class="product-btns position-absolute d-flex gap-2 flex-column">
            <a href="javascript:void(0)" onclick="quickview_js('{{ $api }}','{{ $row->id }}','{{ $coin }}','{{ $locale }}')" class="rounded-btn">
                <i class="fa-solid fa-eye"></i>
            </a>
        </div> --}}
    </div>
    <div class="card-content">
        <a href="{{ route('product.index', ['sku' => isset($row->seo) ? $row->seo : '#']) }}" class="card-title fw-bold d-block mb-2 size-name">
            {{ isset($row->name) ? trim($row->name) : 'Producto sin nombre' }}
        </a>
        <div class="mt-15 mb-3 d-flex">
            @if (isset($row->product_type) && $row->product_type == 'variable')
                <span class="me-2 fw-bold">{{ trans($locale . '.from') }}</span>
            @endif
            <div itemprop="offers" itemscope>
                @if (isset($row->regular_price) && $row->regular_price > 0)
                    @if (isset($row->sale_price) && $row->sale_price > 0)
                        <span itemprop="price" content="{{ number_format($row->sale_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->sale_price, 2, ',', '.') }}</span>
                        <span class="fw-bold deleted ms-1">{{ number_format($row->regular_price, 2, ',', '.') }}</span>
                    @else
                        <span itemprop="price" content="{{ number_format($row->regular_price, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format($row->regular_price, 2, ',', '.') }}</span>
                    @endif
                    <span class="text-primary" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
                @else
                    <span itemprop="price" content="{{ number_format(0, 2, '.', ',') }}" class="fw-bold text-primary">{{ number_format(0, 2, ',', '.') }}</span>
                    <span class="text-primary" itemprop="priceCurrency" content="{{$coin}}">{{ preg_replace('/\p{Z}+/u', '', $symbol) }}</span>
                @endif
            </div>
        </div>
        <a href="{{ route('product.index', ['sku' => isset($row->seo) ? $row->seo : '#']) }}" class="btn btn-sm btn-outline-success w-100">
            @if (isset($row->product_type) && $row->product_type == 'variable')
                {{ trans($locale . '.explore more') }}
            @elseif (isset($row->product_type) && $row->product_type == 'simple')
                {{ trans($locale . '.Shop Now') }}
            @else
                {{ trans($locale . '.Ver producto') }}
            @endif
            <span class="ms-1"></span>
        </a>
    </div>
</div>
