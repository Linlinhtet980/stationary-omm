@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @if ($banners->isNotEmpty())
        <section class="hero-slider" id="hero-slider">
            @foreach ($banners as $banner)
                <div class="hero-slide @if ($loop->first) hero-slide--active @endif">
                    <div class="hero-slide__background" style="background-image:url('{{ asset('storage/' . $banner->image) }}')"></div>
                    <div class="hero-slide__overlay"></div>
                    <div class="hero-slide__content">
                        <div class="hero-slide__inner">
                            <span class="hero-slide__badge">Featured Collection</span>
                            <h1 class="hero-slide__title">{!! nl2br(e($banner->title)) !!}</h1>
                            @if ($banner->subtitle)
                                <p class="hero-slide__subtitle">{{ $banner->subtitle }}</p>
                            @endif
                            @if ($banner->button_text)
                                <a href="{{ $banner->button_link ?? route('products.index') }}" class="btn btn--accent btn--lg hero-slide__cta">
                                    {{ $banner->button_text }}
                                    <span class="hero-slide__cta-arrow">→</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($banners->count() > 1)
                <div class="hero-slider__controls">
                    <div class="hero-slider__dots">
                        @foreach ($banners as $banner)
                            <button type="button" class="hero-slider__dot @if ($loop->first) hero-slider__dot--active @endif" data-slide="{{ $loop->index }}" title="Go to slide {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    @else
        <section class="hero">
            <div class="hero__content">
                <h1>Let's Make<br>Learning Fun! 🎨</h1>
                <p>Discover cute notebooks, pastel pens, and everything your school stash needs &mdash; all in one place.</p>
                <a href="{{ route('products.index') }}" class="btn btn--accent btn--lg">Shop Now</a>
            </div>
            <div class="hero__art" aria-hidden="true"></div>
        </section>
    @endif

    <section class="section">
        <h2 class="section__title">Shop by Category 💜</h2>
        <div class="category-row">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-chip">
                    <span class="category-chip__icon">{{ $category->icon ?? '🎁' }}</span>
                    <span>{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section__header">
            <h2 class="section__title">Featured Favorites 💜</h2>
            <a href="{{ route('products.index') }}" class="section__see-all">See all items &rarr;</a>
        </div>

        <div class="product-grid">
            @foreach ($featured as $item)
                @include('partials.product-card', ['item' => $item])
            @endforeach
        </div>
    </section>
@endsection
