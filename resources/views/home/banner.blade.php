<section class="featured-products pb-20 position-relative overflow-hidden z-1 mt-3">
    <div class="container-fluid">
        <div class="rl-banner-slider swiper">
            <div class="swiper-wrapper">
                @if (is_array($images_banner) && !empty($images_banner))
                    @foreach ($images_banner as $banner)
                        <div class="rounded position-relative swiper-slide">
                            <div class="position-relative text-center bg-white">
                                <a href="{{ $banner['url'] ?? '#' }}">
                                    <img src="{{ $crm }}/{{ $banner['image'] ?? 'placeholder.jpg' }}" class="d-block w-100" alt="{{ $banner['image_name'] ?? 'Banner' }}">
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="rounded position-relative swiper-slide">
                        <div class="position-relative text-center bg-white">
                            <p>No banners disponibles.</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-gray"></div>
            <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-gray"></div>
        </div>
    </div>
</section>