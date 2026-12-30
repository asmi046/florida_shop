<div class="marquee_section">
    <div class="marquee">
        <div class="marquee__content">
            @for ($half = 0; $half < 2; $half++)
                <div class="marquee__group">
                    @for ($i = 0; $i < 2; $i++)
                        <p>Бесплатная доставка 📦</p>
                        <p class="separator">/</p>
                        <p>В каждом заказе открытка 🎁</p>
                        <p class="separator">/</p>
                        <p>Программа лояльности - оплата до 30% ✨</p>
                        <p class="separator">/</p>
                        @foreach ($bannerItems as $item)
                            <p>{{ $item['title'] }} {{ $item['emoji'] }}</p>
                            <p class="separator">/</p>
                        @endforeach
                    @endfor
                </div>
            @endfor
        </div>
    </div>
</div>
