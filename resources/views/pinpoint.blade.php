{{-- Markup and base styles follow weareframework/pinpoint-image (MIT, (c) 2022 Framework Design Limited), which this package replaces. --}}
<section class="pinpoint-image">
    <img class="pinpoint-image__image" src="{{ $image->url() }}" alt="{{ $image->get('alt') }}">
    @foreach($points as $point)
        <div class="pinpoint-image__annotation" style="top: {{ $point['y'] }}%; left: {{ $point['x'] }}%;">
            <a href="#" class="pinpoint-image__annotationKey">
                <div class="pinpoint-image__annotationKeyInner">
                    {{ $point['number'] }}
                </div>
            </a>
            <div class="pinpoint-image__annotationHover">
                {{ $point['heading'] ?? '' }}
                @if(! empty($point['text']))
                    <div class="mb-4">{!! nl2br(e($point['text'])) !!}</div>
                @endif
            </div>
        </div>
    @endforeach
</section>

@once
<style>
    .pinpoint-image {
        position: relative;
    }
    .pinpoint-image__image {
        position: relative;
        width: 100%;
    }
    .pinpoint-image__annotation {
        position: absolute;
    }
    .pinpoint-image__annotationKey {
        position: absolute;
        z-index: 1;
        border-radius: 50% 50% 0;
        transform: rotate(45deg);
        background-color: #303750;
        color: #fff;
        height: 30px;
        width: 30px;
        text-align: center;
        line-height: 30px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
    }
    .pinpoint-image__annotationKeyInner {
        transform: rotate(-45deg);
    }
    .pinpoint-image__annotationHover {
        position: relative;
        z-index: 5;
        padding: 8px;
        background-color: #303750;
        color: #fff;
        line-height: 1.1;
        font-weight: 700;
        font-size: 12px;
        pointer-events: none;
        display: none;
    }
    .pinpoint-image__annotationKey:hover + .pinpoint-image__annotationHover,
    .pinpoint-image__annotationKey:focus ~ .pinpoint-image__annotationHover,
    .pinpoint-image__annotationKey:active + .pinpoint-image__annotationHover {
        display: block;
    }
</style>
@endonce
