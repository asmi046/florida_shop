<div class="header-slider main-banner-slider">
    <div class="swiper">
        <div class="swiper-wrapper">
            @foreach ($slides as $index => $slide)
                <div class="swiper-slide">
                    <div class="slide-background" style="background-image: url('{{ asset($slide['image']) }}')"></div>
                    <div class="slide-overlay"></div>
                    <div class="slide-content">
                        <x-headers.reiting></x-headers.reiting>
                        @if ($index === 0)
                            <h1 class="slide-title">{{ $slide['title'] }}</h1>
                        @else
                            <h2 class="slide-title">{{ $slide['title'] }}</h2>
                        @endif
                        <p class="slide-subtitle">{{ $slide['subtitle'] }}</p>
                        <a href="{{ $slide['url'] ?? route('catalog') }}" class="slide-button">Заказать букет <span class="slide-button-arrow">→</span></a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>
