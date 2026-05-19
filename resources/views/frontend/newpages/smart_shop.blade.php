@extends('frontend.layouts.app')

@section('styles')
        <link rel="stylesheet" href="{{ static_asset('meftah/smart_shop.css') }}">
@endsection
@section('content')

<img class="sp" src="images/4.png" alt="">
    <!-- <img class="whatsapp" src="images/5.png" alt=""> -->
    <!-- <button class="bada"><div id="bada" class="bad"><i class="fa-sharp fa-solid fa-arrow-up"></i></div></button> -->

    <div class="container">
        <h1 class="header_title">Smart Shop</h1>

        <p class="header_description">Your ultimate gateway to hassle-free shopping for building materials and home
            improvement products.
            Discover a faster, smarter way to shop and get what you need for your projects with ease. </p>
    </div>
    <div class="first_section">
        <div class="cards">
            <div class="card">
                <img src="{{ static_asset('images/smart_shop/1.png') }}" alt="">
                <h1>Smart Platform</h1>
                <p>An extensive range of building materials is at your fingertips</p>
            </div>
            <div class="card">
                <img src="{{ static_asset('images/smart_shop/2.png') }}" alt="">
                <h1>Smart Quote</h1>
                <p>Get personalized quotations based on your business or personal requirements.</p>
            </div>
            <div class="card">
                <img src="{{ static_asset('images/smart_shop/3.png') }}" alt="">
                <h1>Smart Recomandation</h1>
                <p>Get customized product recommendations based on your search and FEPY usage</p>
            </div>
        </div>
    </div>

    <div class="container">
        <h1 class="header_title_tow">Smart Help</h1>
    </div>
    <div class="first_section">
        <div class="cards">
            <div class="second_card">
                <img src="{{ static_asset('images/smart_shop/4.png') }}" alt="">
                <h1>Chatbot</h1>
                <p>Interact with our intelligent chatbot. It can guide you through product choices and provide instant responses to your queries.</p>
            </div>
            <div class="second_card">
                <img src="{{ static_asset('images/smart_shop/5.png') }}" alt="">
                <h1>Whatsapp</h1>
                <p>Need assistance? Message us on WhatsApp for personalized support. Our team is ready to help you with your purchases</p>
            </div>
            <div class="second_card">
                <img src="{{ static_asset('images/smart_shop/6.png') }}" alt="">
                <h1>Call Center</h1>
                <p>Prefer a personal touch? Call our dedicated helpline for expert assistance in finding and ordering the right products.</p>
            </div>
        </div>
    </div>


    <section class="section-shopline pt-4">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
			 <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">{{ translate('Shop On Meftah') }}</h3>         
                    <div class="block-header__divider ml-3"></div>           
                </div>
			</div>
		</div>
		<div class="row">
		<div class="col-xl-2 col-lg-3 col-sm-4 col-6">
			<a target="_blank" href="{{ route('about_us') }}" class="link-box mb-4">
				<span class="bg-icon2"><img src="{{ static_asset('assets/img/icon/ic1.png') }}" class="img-fluid" alt="" /></span>
				About Us
			</a>
		</div>
		<!--<div class="col-xl-2 col-lg-3 col-sm-4 col-6">-->
		<!--	<a target="_blank" href="https://meftah.so/about-us" class="link-box mb-4">-->
		<!--		<span class="bg-icon2"><img src="{{ static_asset('assets/img/icon/ic1.png') }}" class="img-fluid" alt="" /></span>-->
		<!--		About Us-->
		<!--	</a>-->
		<!--</div>-->
		<div class="col-xl-2 col-lg-3 col-sm-4 col-6">
			<a target="_blank" href="https://meftah.so/create-account" class="link-box mb-4">
				<span class="bg-icon2"><img src="{{ static_asset('assets/img/icon/ic2.png') }}" class="img-fluid" alt="" /></span>
				Create Account
			</a>
		</div>
		<div class="col-xl-2 col-lg-3 col-sm-4 col-6">
			<a target="_blank" href="https://meftah.so/place-order" class="link-box mb-4">
				<span class="bg-icon2"><img src="{{ static_asset('assets/img/icon/ic3.png') }}" class="img-fluid" alt="" /></span>
				How to place an order
			</a>
		</div>
		<div class="col-xl-2 col-lg-3 col-sm-4 col-6">
			<a target="_blank" href="https://meftah.so/smart-shop" class="link-box mb-4">
				<span class="bg-icon2"><img src="{{ static_asset('assets/img/icon/ic4.png') }}" class="img-fluid" alt="" /></span>
				Smart Shop
			</a>
		</div>
		<div class="col-xl-2 col-lg-3 col-sm-4 col-6">
			<a target="_blank" href="https://meftah.so/refund-policy"class="link-box mb-4">
				<span class="bg-icon2"><img src="{{ static_asset('assets/img/icon/ic5.png') }}" class="img-fluid" alt="" /></span>
				Return & Refund Policy
			</a>
		</div>
		<div class="col-xl-2 col-lg-3 col-sm-4 col-6">
			<a target="_blank" href="https://meftah.so/delivery" class="link-box mb-4">
				<span class="bg-icon2"><img src="{{ static_asset('assets/img/icon/ic6.png') }}" class="img-fluid" alt="" /></span>
				Delivery
			</a>
		</div>
		</div>
	</div>
</section>


@endsection