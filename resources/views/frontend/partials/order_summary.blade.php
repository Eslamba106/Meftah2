<div class="col-xxl-6 col-xl-8 mx-auto">
    <div class="border bg-white p-3 p-lg-4 text-left">
        <div class="row border-bottom">
            <div class="col-sm-10 col-6">
                <h6>Items In your Cart</h6>
            </div>
            <div class="col-sm-2 text-right col-6">
                <a href="" class="fw-500">Empty Cart</a>
            </div>
        </div>
        <div class="mb-4">
            <!-- Headers -->
            <!-- <div class="row gutters-5 d-none d-lg-flex border-bottom mb-3 pb-3 text-secondary fs-12">
                <div class="col col-md-1 fw-600">{{ translate('Qty') }}</div>
                <div class="col-md-5 fw-600">{{ translate('Product') }}</div>
                <div class="col fw-600">{{ translate('Price') }}</div>
                <div class="col fw-600">{{ translate('Tax') }}</div>
                <div class="col fw-600">{{ translate('Total') }}</div>
                <div class="col-auto fw-600">{{ translate('Remove') }}</div>
            </div> -->
            <!-- Cart Items -->
            <ul class="list-group list-group-flush">
                @php
                    $subtotal = 0;
                    $product_shipping_cost = 0;
                    $shipping = 0;
                    $tax = 0;
                    $coupon_discount = 0;
                    $free_shipping_text = '';
                @endphp
                @php
                    foreach ($carts as $key => $cartItem) {
                        if (get_setting('coupon_system') == 1) {
                            $coupon_code = null;
                            $product = get_single_product($cartItem['product_id']);
                            if ($cartItem->coupon_applied == 1) {
                                $coupon_code = $cartItem->coupon_code;
                                break;
                            }
                        }
                    }
                @endphp
                @foreach ($carts as $key => $cartItem)
                    @php
                        $product = get_single_product($cartItem['product_id']);
                        $product_stock = $product->stocks->where('variant', $cartItem['variation'])->first();
                        // $subtotal = $subtotal + ($cartItem['price']  + $cartItem['tax']) * $cartItem['quantity'];
                        $subtotal += cart_product_price($cartItem, $product, false) * $cartItem['quantity'];

                        $product_shipping_cost = $cartItem['shipping_cost'];
                        $shipping += $product_shipping_cost;

                        $tax += cart_product_tax($cartItem, $product, false) * $cartItem['quantity'];

                        $product_name_with_choice = $product->getTranslation('name');
                        if ($cartItem['variation'] != null) {
                            $product_name_with_choice =
                                $product->getTranslation('name') . ' - ' . $cartItem['variation'];
                        }

                        //$free_shipping_val=100;
                        $free_shipping_val=(int)get_setting('free_shipping_price_admin');
                      
                        if($free_shipping_val!=0)
                        {
                            if($subtotal>=$free_shipping_val){
                                $free_shipping_text="Congratulations !! You have got free shipping. ";
                                $shipping =0;
                            }
                            else{
                                $free_shipping_val= $free_shipping_val-$subtotal;
                                $free_shipping_text="Spend ".single_price($free_shipping_val)." to get free shipping. ";
                            
                            }
                        }
                        

                    @endphp
                    <li class="list-group-item px-0">
                        <div class="row gutters-5 align-items-center">

                            <!-- Product Image & name -->
                            <div class="col-md-10 align-items-center mb-2 mb-md-0">
                                <div class="d-flex">
                                    <span class="mr-2 ml-0">
                                        <img src="{{ uploaded_asset($product->thumbnail_img) }}"
                                            class="img-fit size-70px" alt="{{ $product->getTranslation('name') }}"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    </span>
                                    <div class="right">
                                        <div class="fs-14">{{ $product_name_with_choice }}</div>
                                        <div class="fw-700 fs-16 text-primary">
                                            {{ single_price(cart_product_price($cartItem, $product, false) * $cartItem['quantity']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="price">
                                    <!-- <div class="opacity-60 fs-12 d-block d-md-none">{{ translate('Total') }}</div> -->
                                    <!-- Price -->
                                    <!-- <div class="col-md col-4 order-2 order-md-0 my-3 my-md-0">
                                    <span class="opacity-60 fs-12 d-block d-md-none">{{ translate('Price') }}</span>
                                    <span class="fw-700 fs-14">{{ cart_product_price($cartItem, $product, true, false) }}</span>
                                </div> -->
                                    <!-- Tax -->
                                    <!-- <div class="col-md col-4 order-3 order-md-0 my-3 my-md-0">
                                    <span class="opacity-60 fs-12 d-block d-md-none">{{ translate('Tax') }}</span>
                                    <span class="fw-700 fs-14">{{ cart_product_tax($cartItem, $product) }}</span>
                                </div> -->
                                    <!-- Total -->

                                </div>
                            </div>
                            <!-- Quantity -->
                            <div class="col-md-2 col order-1 order-md-0 text-right right_cart">

                                @if ($cartItem['digital'] != 1 && $product->auction_product == 0)
                                    <div
                                        class="d-flex flex-row align-items-start aiz-plus-minus mr-2 ml-0 cart_counter">

                                        <button class="btn btn-icon btn-sm" type="button" data-type="minus"
                                            data-field="quantity[{{ $cartItem['id'] }}]">
                                            <i class="las la-minus"></i>
                                        </button>
                                        <input type="number" name="quantity[{{ $cartItem['id'] }}]"
                                            class="col border-0 text-center px-0 flex-grow-1 fs-14 input-number"
                                            placeholder="1" value="{{ $cartItem['quantity'] }}"
                                            min="{{ $product->min_qty }}" max="{{ $product_stock->qty }}"
                                            onchange="updateQuantity({{ $cartItem['id'] }}, this)"
                                            style="padding-left:0.75rem !important;">
                                        <button class="btn btn-icon btn-sm" type="button" data-type="plus"
                                            data-field="quantity[{{ $cartItem['id'] }}]">
                                            <i class="las la-plus"></i>
                                        </button>

                                    </div>
                                @elseif($product->auction_product == 1)
                                    <span class="fw-700 fs-14">1</span>
                                @endif

                                <a href="javascript:void(0)" onclick="removeFromCartView(event, {{ $cartItem['id'] }})"
                                    class="btn-sm">
                                    <i class="las la-trash fs-16"></i> Delete
                                </a>
                            </div>


                        </div>
                    </li>
                @endforeach
                @php
                    $coupon_discount = carts_coupon_discount($coupon_code);
                @endphp
            </ul>
        </div>

        <!-- Subtotal -->
        <div class="px-0 py-2 mb-4 border-top d-flex justify-content-between">
            <span class="opacity-60 fs-14">{{ translate('Subtotal') }}</span>
            <span class="fw-700 fs-16">{{ single_price($subtotal) }}</span>
        </div>
        <div class="px-0 py-2 mb-4 border-top d-flex justify-content-between">
            <span class="opacity-60 fs-14">&nbsp;</span>
            <span class="fw-700 fs-16" style="color:red">{{ $free_shipping_text  }}</span>
        </div>
        <div class="row align-items-center">
            <!-- Return to shop -->
            <div class="col-md-6 text-center text-md-left order-1 order-md-0">
                <a href="{{ route('home') }}" class="btn btn-link fs-14 fw-700 px-0">
                    <i class="las la-arrow-left fs-16"></i>
                    {{ translate('Return to shop') }}
                </a>
            </div>
            <!-- Continue to Shipping -->
            {{-- <div class="col-md-6 text-center text-md-right">
                @if (Auth::check())
                    <a href="{{ route('checkout.shipping_info') }}"
                        class="btn btn-primary fs-14 fw-700 rounded-0 px-4">
                        {{ translate('Continue to Shipping') }}
                    </a>
                @else
                    <button class="btn btn-primary fs-14 fw-700 rounded-0 px-4"
                        onclick="showLoginModal()">{{ translate('Continue to Shipping') }}</button>
                @endif
            </div> --}}
        </div>
    </div>
</div>
<div class="col-xxl-6 col-xl-4 mx-auto">
    <div class="summary_box">
        <div class="title">
            <h5>{{ translate('Order Summary') }}</h5>

            <!-- Coupon System -->
            @if (get_setting('coupon_system') == 1)
                @if ($coupon_discount > 0 && $coupon_code)
                    <div class="promocode">
                        <div class="accordion" id="accordionExample">
                            <form class="card" id="remove-promocode-form" enctype="multipart/form-data">
                                @csrf
                                <div class="card-header" id="headingOne">
                                    <h2 class="mb-0">
                                        <button class="btn btn-link btn-block text-left" type="button"
                                            data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            {{ translate('Have Promocode?') }}
                                        </button>
                                    </h2>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordionExample">
                                    <div class="card-body">

                                        <div class="row gutters-10">
                                            <div class="col-sm-12 col-md-8 col-lg-8">
                                                <div class="form-control">
                                                    {{ $coupon_code }}
                                                </div>
                                            </div>
                                            <div class="col-sm-12 col-md-4 col-lg-4">
                                                <button type="button" class="btn btn-primary w-100"
                                                    id="promocode-remove">{{ translate('Change Coupon') }}</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="promocode">
                        <div class="accordion" id="accordionExample">
                            <form class="card" id="apply-promocode-form" enctype="multipart/form-data">
                                @csrf
                                <div class="card-header" id="headingOne">
                                    <h2 class="mb-0">
                                        <button class="btn btn-link btn-block text-left" type="button"
                                            data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            {{ translate('Have Promocode?') }}
                                        </button>
                                    </h2>
                                </div>

                                <div id="collapseOne" class="collapse" aria-labelledby="headingOne"
                                    data-parent="#accordionExample">
                                    <div class="card-body">

                                        <div class="row gutters-10">
                                            <div class="col-sm-12 col-md-8 col-lg-8">
                                                <input type="text" class="form-control"
                                                    placeholder="Enter Promocode" name="promocode">
                                            </div>
                                            <div class="col-sm-12 col-md-4 col-lg-4">
                                                <button type="button" class="btn btn-primary w-100"
                                                    id="promocode-apply">{{ translate('Apply Now') }}</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endif


            <div class="totalbox">
                <ul class="list-unstyled">
                    <li>{{ translate('Items Subtotal') }} <span>{{ single_price($subtotal) }}</span></li>
                    <li>{{ translate('Shipping Amount') }} <span>{{ single_price($shipping) }}</span></li>
                    <li>{{ translate('VAT') }} <span>{{ single_price($tax) }}</span></li>
                    @if ($coupon_discount > 0)
                        <li>{{ translate('Coupon Discount') }} <span>{{ single_price($coupon_discount) }}</span></li>
                    @endif
                </ul>

                @php
                    $total = $subtotal + $tax + $shipping;
                    if (Session::has('club_point')) {
                        $total -= Session::get('club_point');
                    }
                    if ($coupon_discount > 0) {
                        $total -= $coupon_discount;
                    }

                  
                
                @endphp

                <ul class="totalorder list-unstyled">
                    <li>{{ translate('Order Total') }} <span>{{ single_price($total) }}</span></li>
                </ul>
                <span id="free_Shipping_text" style="color:red"> {{ $free_shipping_text}}</span>
            </div>

            @if (Auth::check())
                <a href="{{ route('checkout.shipping_info') }}"
                    class="btn btn-block btn-primary fs-14 fw-700 rounded-0 px-4">
                    {{ translate('Proceed to Checkout') }}
                </a>
            @else
                <button class="btn btn-block btn-primary fs-14 fw-700 rounded-0 px-4" onclick="showLoginModal()">
                    {{ translate('Proceed to Checkout') }}
                </button>
            @endif


            <div class="chat_buttons" style="display: flex;justify-content: space-between;flex-wrap: wrap;gap: 15px;">
                <div class="chat">
                    <a href="https://wa.me/+252618005556" target="_blank"><img
                            src="https://meftah.techzone.so/public/assets/img/p_whatsapp.webp" alt="">
                        <span>Chat With Us</span></a>
                </div>

                <div class="call">
                    <a href="tel:+252618005556" target="_blank"><svg width="22" height="22" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4.614.18c.445.084.85.253 1.213.532L8.85 3.727c.56.71.703 1.627.205 2.42-.439.7-1.138.706-1.624 1.087-.78.611-.831 1.48-.556 2.359.623 1.98 4.355 5.848 6.601 4.942 1.158-.466.952-1.624 1.851-2.174.784-.48 1.688-.332 2.385.205l3.27 3.301c.469.762.36 1.76-.164 2.462l-2.283 2.276c-2.049 1.526-5.802-.34-7.69-1.518C7.522 17.016 3.818 13.25 1.9 9.838.914 8.086-.52 4.728.83 2.906L3.154.59C3.464.36 3.789.257 4.16.18h.453Z"
                                fill="#4F4F4F"></path>
                        </svg> <span>+252618005556</span></a>
                </div>


                <div class="mail">
                    <a href="mailto:Email"><svg width="22" height="17" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M21.63 1.888v.541c-.158.673-.413.965-.936 1.375l-8.487 5.667c-.79.477-1.415.553-2.247.125L1.1 3.679C-.325 2.523.34.471 2.096.18h17.765c.94.174 1.576.762 1.768 1.709Z"
                                fill="#4F4F4F"></path>
                            <path
                                d="M21.63 4.68v9.79c-.198.964-.845 1.56-1.81 1.71H2.096c-.879-.136-1.657-.822-1.768-1.73-.155-1.28.118-7.743 0-9.75l9.007 5.98c1.22.645 2.324.585 3.495-.126l8.8-5.874Z"
                                fill="#4F4F4F"></path>
                        </svg> <span>Support@meftah.so</span></a>
                </div>
            </div>
        </div>
    </div>
</div>
