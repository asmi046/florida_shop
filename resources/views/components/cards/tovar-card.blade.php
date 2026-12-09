<div data-prodid="{{ $tovar['sku'] }}" class="tovar_card_new">
    <a href="{{ route('tovar', $tovar->slug) }}" @class([
        'img_wrapper',
        'has-second' => $tovar->product_images && count($tovar->product_images) > 0,
    ])>
        <div class="t_label_wrapper">
            {{-- Временно убираем плашку «без замен» для эксперимента
            @if ($tovar['skladCount'] > 0)
                <div class="t_label no_change">без замен</div>
            @endif
            --}}

            @if ($tovar['old_price'])
                <div class="t_label sale">распродажа</div>
            @endif

            @if ($tovar['hit'])
                <div class="t_label hit">хит</div>
            @endif

            @if ($tovar['new'])
                <div class="t_label new">новинка</div>
            @endif

        </div>
        <img class="tovar_img tovar_img_first" loading="lazy" src="{{ $tovar->img }}" alt="{{ $tovar->title }}">
        @if ($tovar->product_images && count($tovar->product_images) > 0)
            <img class="tovar_img tovar_img_second" loading="lazy" src="{{ $tovar->product_images[0]->link }}"
                alt="{{ $tovar->title }}">
        @endif
    </a>
    @if (!empty($tovar->video_review))
        <a class="video_rew_icon glightbox" href="{{ asset($tovar->video_review) }}"
            aria-label="Смотреть видеообзор товара">
            <svg class="sprite_icon" aria-hidden="true" focusable="false">
                <use xlink:href="#video-rew-icon"></use>
            </svg>
        </a>
    @endif
    <p>{{ $tovar->title }}</p>
    <div class="price">
        <div class="price_digit">
            {{ $tovar->price }}₽
            @if ($tovar->old_price)
                <span class="old">
                    {{ $tovar->old_price }}₽
                </span>
            @endif
        </div>

        <to-bascet-btn-page sku="{{ $tovar['sku'] }}" :bascet="'/bascet'"></to-bascet-btn-page>
    </div>
</div>
