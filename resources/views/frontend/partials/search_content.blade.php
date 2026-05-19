<div class="search_box">
    <div class="left_box">
    <div class="">
        @if (sizeof($keywords) > 0)
            <div class="px-2 py-1 text-uppercase fs-16 text-left">{{translate('Popular Suggestions')}}</div>
            <ul class="list-group list-group-raw">
                @foreach ($keywords as $key => $keyword)
                    <li class="list-group-item py-1">
                        <a class="text-reset hov-text-primary" href="{{ route('suggestion.search', $keyword) }}">{{ $keyword }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="">
        @if (count($categories) > 0)
            <div class="px-2 py-1 text-uppercase fs-16 text-left">{{translate('Category Suggestions')}}</div>
            <ul class="list-group list-group-raw category_list">
                @foreach ($categories as $key => $category)
                    <li class="list-group-item py-1">
                        <a class="text-reset hov-text-primary" href="{{ route('products.category', $category->slug) }}">{{ $category->getTranslation('name') }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    </div>
    
    <div class="right_box">
    <div class="results">
        @if (count($products) > 0)
            <div class="px-2 py-1 text-uppercase fs-16 text-left">{{translate('Products')}}</div>
            <ul class="list-group list-group-raw">
                @foreach ($products as $key => $product)
                    <li class="list-group-item">
                        <div class="product_box">
                            <a class="text-reset" href="{{ route('product', $product->slug) }}">
                                <div class="d-flex search-product align-items-center">
                                    <div class="mr-3">
                                        <img class="size-90px img-fit rounded" src="{{ uploaded_asset($product->thumbnail_img) }}">
                                    </div>
                                    <div class="flex-grow-1 overflow--hidden minw-0">
                                        <div class="product-name text-truncate fs-14 mb-5px">
                                            {{  $product->getTranslation('name')  }}
                                        </div>
                                        <div class="">
                                            @if(home_base_price($product) != home_discounted_base_price($product))
                                                <del class="opacity-60 fs-15">{{ home_base_price($product) }}</del>
                                            @endif
                                            <span class="fw-600 fs-16 text-primary">{{ home_discounted_base_price($product) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>

                            <div class="cart_btn">
                                   <a href="javascript:void(0)"  @if (Auth::check()) onclick="addToCart({{ $product->id }})" @else onclick="showLoginModal()" @endif class="btn btn-warning add-to-cart fw-600 w-100 rounded-5 text-white mb-3 text-uppercase" type="button"><i class="la la-shopping-cart"></i> Add</a>
                                   {{-- <div class="added_cart">
                                        <div class="row no-gutters align-items-center aiz-plus-minus mr-3" style="width: 130px;">
                                            <button class="btn col-auto btn-icon btn-sm btn-light rounded-0" type="button" data-type="minus" data-field="quantity" disabled="disabled">
                                                <i class="las la-minus"></i>
                                            </button>
                                            <input type="number" name="quantity" class="col border-0 text-center flex-grow-1 fs-16 input-number" placeholder="1" value="1" min="1" max="9977" lang="en">
                                            <button class="btn col-auto btn-icon btn-sm btn-light rounded-0" type="button" data-type="plus" data-field="quantity">
                                                <i class="las la-plus"></i>
                                            </button>
                                        </div>
                                        <button class="bg-success text-gray-50 uppercase font-semibold text-base flex items-center gap-x-2 justify-center w-8 h-8 rounded-full whitespace-nowrap">
                                            <i class="la la-check"></i>
                                        </button>
                                   </div>  --}}
                            </div>
<!-- 
                            <div class="cart_btn">
                                   <a href="javascript:void(0)"  @if (Auth::check()) onclick="showAddToCartModal({{ $product->id }})" @else onclick="showLoginModal()" @endif class="btn btn-warning add-to-cart fw-600 w-100 rounded-5 text-white mb-3 text-uppercase" type="button"><i class="la la-shopping-cart"></i> Add</a>
                                   {{-- <div class="added_cart">
                                        <div class="row no-gutters align-items-center aiz-plus-minus mr-3" style="width: 130px;">
                                            <button class="btn col-auto btn-icon btn-sm btn-light rounded-0" type="button" data-type="minus" data-field="quantity" disabled="disabled">
                                                <i class="las la-minus"></i>
                                            </button>
                                            <input type="number" name="quantity" class="col border-0 text-center flex-grow-1 fs-16 input-number" placeholder="1" value="1" min="1" max="9977" lang="en">
                                            <button class="btn col-auto btn-icon btn-sm btn-light rounded-0" type="button" data-type="plus" data-field="quantity">
                                                <i class="las la-plus"></i>
                                            </button>
                                        </div>
                                        <button class="bg-success text-gray-50 uppercase font-semibold text-base flex items-center gap-x-2 justify-center w-8 h-8 rounded-full whitespace-nowrap">
                                            <i class="la la-check"></i>
                                        </button>
                                   </div>  --}}
                            </div> -->
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    @if(get_setting('vendor_system_activation') == 1)
        <div class="">
            @if (count($shops) > 0)
                <div class="px-2 py-1 text-uppercase fs-16 text-left">{{translate('Shops')}}</div>
                <ul class="list-group list-group-raw">
                    @foreach ($shops as $key => $shop)
                        <li class="list-group-item">
                            <a class="text-reset" href="{{ route('shop.visit', $shop->slug) }}">
                                <div class="d-flex search-product align-items-center">
                                    <div class="mr-3">
                                        <img class="size-40px img-fit rounded" src="{{ uploaded_asset($shop->logo) }}">
                                    </div>
                                    <div class="flex-grow-1 overflow--hidden">
                                        <div class="product-name text-truncate fs-14 mb-5px">
                                            {{ $shop->name }}
                                        </div>
                                        <div class="opacity-60">
                                            {{ $shop->address }}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    </div>

</div>
