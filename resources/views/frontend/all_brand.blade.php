@extends('frontend.layouts.app')

@section('content')
    <!-- Breadcrumb -->
    <section class="mb-4 pt-4 brands_slider">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="fw-700 fs-20 fs-md-24 text-dark">{{ translate('Featured Brands') }}</h3>
                </div>

                <div class="col-sm-12">
                    <div class="brands">
                        @foreach ($featured_brands as $brand)
                            <div class="col text-center hov-scale-img has-transition hov-shadow-out z-1">
                                <a href="{{ route('products.brand', $brand->slug) }}" class="d-block p-sm-3">
                                    <img src="{{ uploaded_asset($brand->logo) }}"
                                        class="lazyload h-md-100px mx-auto has-transition  mw-100"
                                        alt="{{ $brand->getTranslation('name') }}">
                                    <p class="text-center text-dark fs-14 fw-700 mt-2">{{ $brand->getTranslation('name') }}
                                    </p>
                                </a>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="search_brand">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <input type="text" class="form-control" id="brand_search" placeholder="Search Brand Here">
                </div>
                <div class="col-sm-12">
                    <div class="search_alphabet">
                        <div class="sbox" data-value="all" style="border:1px solid #333333">
                            All Brands
                        </div>
                        <div class="sbox" data-value="A">
                            A
                        </div>
                        <div class="sbox" data-value="B">
                            B
                        </div>

                        <div class="sbox" data-value="C">
                            C
                        </div>
                        <div class="sbox" data-value="D">
                            D
                        </div>
                        <div class="sbox" data-value="E">
                            E
                        </div>
                        <div class="sbox" data-value="F">
                            F
                        </div>
                        <div class="sbox" data-value="G">
                            G
                        </div>
                        <div class="sbox" data-value="H">
                            H
                        </div>
                        <div class="sbox" data-value="I">
                            I
                        </div>
                        <div class="sbox" data-value="J">
                            J
                        </div>
                        <div class="sbox" data-value="K">
                            K
                        </div>
                        <div class="sbox" data-value="L">
                            L
                        </div>
                        <div class="sbox" data-value="M">
                            M
                        </div>
                        <div class="sbox" data-value="N">
                            N
                        </div>
                        <div class="sbox" data-value="O">
                            O
                        </div>
                        <div class="sbox" data-value="P">
                            P
                        </div>
                        <div class="sbox" data-value="Q">
                            Q
                        </div>
                        <div class="sbox" data-value="R">
                            R
                        </div>
                        <div class="sbox" data-value="S">
                            S
                        </div>
                        <div class="sbox" data-value="T">
                            T
                        </div>
                        <div class="sbox" data-value="U">
                            U
                        </div>
                        <div class="sbox" data-value="V">
                            V
                        </div>
                        <div class="sbox" data-value="W">
                            W
                        </div>
                        <div class="sbox" data-value="X">
                            X
                        </div>
                        <div class="sbox" data-value="Y">
                            Y
                        </div>
                        <div class="sbox" data-value="Z">
                            Z
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="mb-4 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-lg-left text-center">
                    <h1 class="fw-700 fs-20 fs-md-24 text-dark">{{ translate('All Brands') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb justify-content-center justify-content-lg-end bg-transparent p-0">
                        <li class="breadcrumb-item has-transition opacity-60 hov-opacity-100">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            "{{ translate('All Brands') }}"
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- All Brands -->
    <section class="mb-4">
        <div class="container">
            <div class="bg-white px-3 pt-3">
                <div class="row row-cols-xxl-6 row-cols-xl-6 row-cols-lg-4 row-cols-md-4 row-cols-3 gutters-16 border-top border-left"
                    id="brand-content">
                    @foreach ($brands as $brand)
                        <div
                            class="col text-center border-right border-bottom hov-scale-img has-transition hov-shadow-out z-1">
                            <a href="{{ route('products.brand', $brand->slug) }}" class="d-block p-sm-3">
                                <img src="{{ uploaded_asset($brand->logo) }}"
                                    class="lazyload h-md-100px mx-auto has-transition  mw-100"
                                    alt="{{ $brand->getTranslation('name') }}">
                                <p class="text-center text-dark fs-14 fw-700 mt-2">{{ $brand->getTranslation('name') }}
                                </p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            var search = '';
            var alphabet = '';
            $("#brand_search").on('keyup', function(e) {
                e.preventDefault();
                search = $(this).val();
                allBrands(search, alphabet)
            });
            $(".sbox").on('click', function(e) {
                e.preventDefault();
                alphabet = $(this).data('value');
                $(".sbox").css("border", "")
                $(this).css("border", "1px solid #333333");
                allBrands(search, alphabet)
            });
        });

        function allBrands(search, alphabet) {
            $.ajax({
                type: "GET",
                url: "{{ route('brands.all') }}?search=" + search + "&alphabet=" + alphabet,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response);
                    $("#brand-content").html('');
                    $("#brand-content").append(response);
                }
            });
        }
    </script>
@endsection
