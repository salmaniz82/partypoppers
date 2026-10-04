@extends('layouts.store')
@section('title', 'Party Poppers — Gifts for every celebration')
@section('body-class', 'home-page')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush
@section('content')
@php
    $categoryUrl = fn (string $slug) => isset($categoryMap[$slug]) ? route('category.show', $categoryMap[$slug]) : route('shop');
    $tiles = [
        ['Birthday decorations', 'birthday-decorations', 'prod-arch', 'birthday'],
        ['Balloons', 'balloons', 'prod-balloon-set', 'balloons'],
        ['Gift baskets', 'gift-baskets', 'img-gift-basket', 'basket'],
        ['Flower bouquets', 'flowers', 'prod-lily', 'flowers'],
        ['Chocolate bouquets', 'chocolate-bouquets', 'prod-ferrero', 'chocolate'],
        ['Cakes & sweets', 'cakes', 'prod-birthday-cake', 'cake'],
    ];
@endphp
<section class="home-hero">
    <div class="home-container home-hero__inner">
        <div class="home-hero__copy">
            <span class="home-eyebrow">A little joy. A lasting memory.</span>
            <h1>Make every celebration <em>memorable.</em></h1>
            <p>Thoughtful gifts, beautiful flowers and party essentials. All the little things that make their day.</p>
            <a class="home-button" href="{{ route('shop') }}">Shop the collection <span aria-hidden="true">↗</span></a>
            <span class="home-hero__note">Made for your moments, delivered with care.</span>
        </div>
        <img class="home-hero__image" src="{{ asset('images/celebration-hero-1600.webp') }}" srcset="{{ asset('images/celebration-hero-800.webp') }} 800w, {{ asset('images/celebration-hero-1600.webp') }} 1600w" sizes="(max-width: 700px) 100vw, 65vw" width="1600" height="1067" alt="Pink celebration cake, a fresh flower bouquet and a beautifully wrapped gift" fetchpriority="high">
    </div>
</section>
<section class="home-section" aria-labelledby="category-title">
    <div class="home-container">
        <div class="home-section-intro"><span class="home-eyebrow">Something for every moment</span><h2 id="category-title">Shop by category</h2><p>A thoughtful surprise starts here.</p></div>
        <div class="home-categories">
            @foreach($tiles as [$name, $slug, $image, $style])
                <a class="home-category home-category--{{ $style }}" href="{{ $categoryUrl($slug) }}" aria-label="Shop {{ $name }}">
                    <img src="{{ asset('images/category-'.$style.'.webp') }}" width="640" height="640" alt="" loading="lazy">
                    <span class="home-category__label"><span>{{ $name }}</span><span aria-hidden="true">↗</span></span>
                </a>
            @endforeach
        </div>
        <div class="home-category-links">
            <a href="{{ $categoryUrl('party-supplies') }}"><span aria-hidden="true">✧</span> Party supplies <span aria-hidden="true">→</span></a>
            <a href="{{ route('shop') }}"><span aria-hidden="true">♡</span> Occasion gifts <span aria-hidden="true">→</span></a>
            <a href="{{ $categoryUrl('customized-items') }}"><span aria-hidden="true">✦</span> Personalized gifts <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>
@if($birthdayProducts->isNotEmpty())
<section class="home-section home-birthday" aria-labelledby="birthday-title">
    <div class="home-container">
        <div class="home-section-head"><div><span class="home-eyebrow">Let’s make it a celebration</span><h2 id="birthday-title">Birthday decorations</h2></div><a class="home-view-all" href="{{ $categoryUrl('birthday-decorations') }}">View all <span aria-hidden="true">→</span></a></div>
        <div class="home-products">
            @foreach($birthdayProducts as $product)
                <a class="home-product" href="{{ route('products.show', $product) }}">
                    <div class="home-product__photo"><img src="{{ asset($product->display_image) }}" width="640" height="640" alt="{{ $product->name }}" loading="lazy"></div>
                    <h3>{{ $product->name }}</h3><p>{{ $product->formatted_price }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
<section class="home-section home-collections" aria-label="Flowers, chocolates and cakes">
    <div class="home-container home-collection-columns">
        @foreach([['Flower bouquets', $flowerProducts, 'flowers'], ['Chocolate bouquets', $chocolateProducts, 'chocolate-bouquets'], ['Cakes & sweets', $cakeProducts, 'cakes']] as [$title, $items, $slug])
            @if($items->isNotEmpty())
            <div class="home-collection">
                <div class="home-section-head"><h2>{{ $title }}</h2><a class="home-view-all" href="{{ $categoryUrl($slug) }}" aria-label="View all {{ $title }}">View all <span aria-hidden="true">→</span></a></div>
                <div class="home-product-list">
                    @foreach($items as $product)
                    <a class="home-list-item" href="{{ route('products.show', $product) }}"><img src="{{ asset($product->thumbnail_image) }}" width="240" height="240" alt="{{ $product->name }}" loading="lazy"><div><h3>{{ $product->name }}</h3><p>{{ $product->formatted_price }}</p></div><span class="home-list-arrow" aria-hidden="true">↗</span></a>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>
</section>
<section class="home-benefits" aria-label="Our promise">
    <div class="home-container">
        <div><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h11v12H3zM14 9h4l3 4v4h-7M6 17a2 2 0 1 0 0 4 2 2 0 0 0 0-4M18 17a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/></svg><div><h3>Same-day delivery</h3><p>In Lahore, Karachi & Islamabad</p></div></div>
        <div><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5v10l-9 5-9-5V7l9-5ZM3 7l9 5 9-5M12 12v10M7.5 4.5l9 5"/></svg><div><h3>Carefully packaged</h3><p>A little care in every detail</p></div></div>
        <div><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4a5 5 0 0 0-8 2 5 5 0 0 0-8-2c-5 5 2 11 8 16 6-5 13-11 8-16Z"/></svg><div><h3>Personal touches</h3><p>Made to feel a little more special</p></div></div>
    </div>
</section>
@endsection
