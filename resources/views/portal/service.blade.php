@extends('layouts.app')

@section('content')

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-3 text-white mb-4 animated slideInDown">Our Services</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Services</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Services Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <p class="section-title bg-white text-center text-primary px-3">What We Offer</p>
            <h1 class="mb-4">Explore Melbourne with Our Services</h1>
            <p class="text-muted">We provide comprehensive information and guidance to make your Melbourne experience unforgettable</p>
        </div>

        <div class="row g-4">
            <!-- Service 1: Place Information -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item bg-white rounded h-100 p-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 65px; height: 65px;">
                        <i class="fa fa-map-marker-alt text-white fs-4"></i>
                    </div>
                    <h4 class="mb-3">Place Information</h4>
                    <p class="mb-4">Comprehensive details about Melbourne's best tourism spots, restaurants, and shopping centers with verified reviews and ratings.</p>
                    <a class="btn btn-outline-primary rounded-pill px-4" href="{{ route('places') }}">
                        Explore Places <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Service 2: Reviews & Ratings -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item bg-white rounded h-100 p-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 65px; height: 65px;">
                        <i class="fa fa-star text-white fs-4"></i>
                    </div>
                    <h4 class="mb-3">Reviews & Ratings</h4>
                    <p class="mb-4">Read authentic reviews from real visitors and share your own experiences to help others discover Melbourne.</p>
                    <a class="btn btn-outline-primary rounded-pill px-4" href="{{ route('places') }}">
                        Read Reviews <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Service 3: Photo Gallery -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item bg-white rounded h-100 p-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 65px; height: 65px;">
                        <i class="fa fa-images text-white fs-4"></i>
                    </div>
                    <h4 class="mb-3">Photo Gallery</h4>
                    <p class="mb-4">Browse through stunning photos shared by our community and upload your own to inspire others.</p>
                    <a class="btn btn-outline-primary rounded-pill px-4" href="{{ route('places') }}">
                        View Photos <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Service 4: Wishlist -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item bg-white rounded h-100 p-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 65px; height: 65px;">
                        <i class="fa fa-heart text-white fs-4"></i>
                    </div>
                    <h4 class="mb-3">Save Your Favorites</h4>
                    <p class="mb-4">Create personalized wishlists and organize places you want to visit for your perfect Melbourne itinerary.</p>
                    @auth
                    <a class="btn btn-outline-primary rounded-pill px-4" href="{{ route('wishlist.index') }}">
                        My Wishlist <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                    @else
                    <a class="btn btn-outline-primary rounded-pill px-4" href="{{ route('login') }}">
                        Login to Save <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                    @endauth
                </div>
            </div>

            <!-- Service 5: Category Browsing -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item bg-white rounded h-100 p-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 65px; height: 65px;">
                        <i class="fa fa-list text-white fs-4"></i>
                    </div>
                    <h4 class="mb-3">Category Browsing</h4>
                    <p class="mb-4">Filter and discover places by categories: Tourism, Culinary, and Shopping to find exactly what you're looking for.</p>
                    <a class="btn btn-outline-primary rounded-pill px-4" href="{{ route('places') }}">
                        Browse Categories <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Service 6: Travel Planning -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item bg-white rounded h-100 p-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 65px; height: 65px;">
                        <i class="fa fa-route text-white fs-4"></i>
                    </div>
                    <h4 class="mb-3">Trip Planning</h4>
                    <p class="mb-4">Get location details, prices, and contact information to plan your perfect Melbourne adventure efficiently.</p>
                    <a class="btn btn-outline-primary rounded-pill px-4" href="{{ route('places') }}">
                        Plan Your Trip <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Services End -->

<!-- Why Choose Us Start -->
<div class="container-xxl py-5 bg-light">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <img class="img-fluid rounded" src="{{ asset('img/service-1.jpg') }}" alt="Why Choose Us">
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <p class="section-title bg-white text-start text-primary pe-3">Why Choose Us</p>
                <h1 class="mb-4">Your Trusted Melbourne Guide</h1>
                <p class="mb-4">UrbanEscape is your comprehensive portal for exploring Melbourne's vibrant urban scene. We provide curated information, verified reviews, and stunning photos to help you discover the best of Melbourne.</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <h6 class="mb-3"><i class="fa fa-check text-primary me-2"></i>Verified Information</h6>
                        <h6 class="mb-3"><i class="fa fa-check text-primary me-2"></i>Community Reviews</h6>
                    </div>
                    <div class="col-sm-6">
                        <h6 class="mb-3"><i class="fa fa-check text-primary me-2"></i>Photo Galleries</h6>
                        <h6 class="mb-3"><i class="fa fa-check text-primary me-2"></i>Easy Navigation</h6>
                    </div>
                </div>
                <a class="btn btn-primary rounded-pill py-3 px-5 mt-3" href="{{ route('places') }}">Start Exploring</a>
            </div>
        </div>
    </div>
</div>
<!-- Why Choose Us End -->

<!-- Call to Action Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="bg-primary rounded p-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <h1 class="text-white mb-3">Ready to Explore Melbourne?</h1>
                    <p class="text-white mb-0">Discover amazing places, share your experiences, and plan your perfect Melbourne adventure with UrbanEscape.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-secondary rounded-pill py-3 px-5" href="{{ route('places') }}">
                        Get Started <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Call to Action End -->

@endsection
