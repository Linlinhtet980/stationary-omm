@extends('layouts.app')

@section('title', 'About Us - SchoolStash')

@section('content')
    <!-- Hero Section -->
    <div class="hero about-hero">
        <h1>More Than Just Stationery 💜</h1>
        <p>
            We believe that the tools you use should inspire your creativity. Discover the cutest, high-quality school essentials curated just for you.
        </p>
    </div>

    <!-- 3-Column Features -->
    <div class="about-features-grid">
        <!-- Card 1 -->
        <div class="about-feature-card">
            <div class="about-feature-icon">✨</div>
            <h3 class="about-feature-title">Curated with Love</h3>
            <p class="about-feature-text">
                Every pen, notebook, and bag in our store is hand-picked. If we wouldn't use it, we don't sell it.
            </p>
        </div>
        
        <!-- Card 2 -->
        <div class="about-feature-card">
            <div class="about-feature-icon">🏆</div>
            <h3 class="about-feature-title">Premium Quality</h3>
            <p class="about-feature-text">
                We partner directly with the best manufacturers to ensure smooth ink, thick paper, and durable materials.
            </p>
        </div>

        <!-- Card 3 -->
        <div class="about-feature-card">
            <div class="about-feature-icon">📦</div>
            <h3 class="about-feature-title">Fast Delivery</h3>
            <p class="about-feature-text">
                We know the excitement of getting new stationery. That's why we pack and ship your orders securely and swiftly.
            </p>
        </div>
    </div>

    <!-- Story Layout -->
    <div class="browse-layout about-story">
        <div class="about-story-img">
            🎨
        </div>
        <div>
            <h2 class="about-story-title">Our Story</h2>
            <p class="about-story-text">
                SchoolStash started in a small dorm room when we realized that local stores only sold boring, plain stationery. We wanted colors, pastel aesthetics, and adorable characters that make studying feel less like a chore and more like a hobby.
            </p>
            <p class="about-story-text">
                Today, we've grown into a community of stationery lovers. Whether you're a straight-A student, an artist, or a professional looking to brighten up your desk, we're here to fuel your creativity.
            </p>
            <a href="{{ route('products.index') }}" class="btn btn--primary btn--lg">Explore the Shop 🛍️</a>
        </div>
    </div>

    <!-- Banner -->
    <div class="promo-banner about-promo">
        <h2>Ready to upgrade your stash?</h2>
        <p>Join thousands of happy students and professionals.</p>
        <a href="{{ route('register') }}" class="btn btn--lg btn--dark">Create an Account ✨</a>
    </div>
@endsection
