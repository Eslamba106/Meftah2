@extends('frontend.layouts.app')

@section('content')

    <!-- Steps -->
    <section class="pt-5 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <div class="row gutters-5 sm-gutters-10">
                        <div class="col done">
                            <div class="text-center border border-bottom-6px p-2 text-success">
                                <i class="la-3x mb-2 las la-shopping-cart"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block">{{ translate('1. My Cart') }}</h3>
                            </div>
                        </div>
                        <div class="col done">
                            <div class="text-center border border-bottom-6px p-2 text-success">
                                <i class="la-3x mb-2 las la-map"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block">{{ translate('2. Shipping info') }}
                                </h3>
                            </div>
                        </div>
                        <div class="col done">
                            <div class="text-center border border-bottom-6px p-2 text-success">
                                <i class="la-3x mb-2 las la-truck"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block">{{ translate('3. Delivery info') }}
                                </h3>
                            </div>
                        </div>
                        <div class="col active">
                            <div class="text-center border border-bottom-6px p-2 text-primary">
                                <i class="la-3x mb-2 las la-credit-card cart-animate"
                                    style="margin-right: -100px; transition: 2s;"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block">{{ translate('4. Payment') }}</h3>
                            </div>
                        </div>
                        <div class="col">
                            <div class="text-center border border-bottom-6px p-2">
                                <i class="la-3x mb-2 opacity-50 las la-check-circle"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block opacity-50">{{ translate('5. Confirmation') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Info -->
    <section class="mb-4">
        <div class="container text-left">
            <div class="row">
                <div class="col-lg-8">
                    <form action="{{ route('payment.checkout') }}" class="form-default" role="form" method="POST"
                        id="checkout-form">
                        @csrf
                        <input type="hidden" name="owner_id" value="{{ $carts[0]['owner_id'] }}">

                        <div class="card rounded-0 border shadow-none">
                            <!-- Additional Info -->
                            <div class="card-header p-4 border-bottom-0">
                                <h3 class="fs-16 fw-700 text-dark mb-0">
                                    {{ translate('Any additional info?') }}
                                </h3>
                            </div>
                            <div class="form-group px-4">
                                <textarea name="additional_info" rows="5" class="form-control rounded-0"
                                    placeholder="{{ translate('Type your text...') }}"></textarea>
                            </div>
                            <div class="form-group px-4">
                                <label for="">{{ __('Phone Number') }}</label>
                                <input class="form-control" required type="text" name="phone">
                            </div>

                            <div class="card-header p-4 border-bottom-0">
                                <h3 class="fs-16 fw-700 text-dark mb-0">
                                    {{ translate('Select a payment option') }}
                                </h3>
                            </div>
                            <!-- Payment Options -->
                            @if (get_setting('cash_payment') == 1)
                            @php
                                $digital = 0;
                                $cod_on = 1;
                                foreach ($carts as $cartItem) {
                                    $product = get_single_product($cartItem['product_id']);
                                    if ($product['digital'] == 1) {
                                        $digital = 1;
                                    }
                                    if ($product['cash_on_delivery'] == 0) {
                                        $cod_on = 0;
                                    }
                                }
                            @endphp
                            
                            @if ($digital != 1 && $cod_on == 1)
                                <div class="col-12 mb-4">
                                    <label class="aiz-megabox d-block">
                                        <input value="cash_on_delivery" class="online_payment" type="radio" name="payment_option" checked>
                                        <span class="d-block mr-5">
                                            <img width="80px" src="{{ static_asset('images/cash.png') }}">
                                        </span>
                                    </label>
                                </div>
                            @endif
                    
                            @if ($digital != 1 && $cod_on == 1)
                                <div class="col-12 mb-4" id="openPopupBtn">
                                    <label class="aiz-megabox d-block">
                                        <input value="bankSalaam" class="online_payment" type="radio" name="payment_option" checked>
                                        <span class="d-block aiz-megabox-elem">
                                            <img src="{{ static_asset('images/bank.png') }}" width="90px">
                                        </span>
                                    </label>
                                </div>
                            @endif
                    
                            @if ($digital != 1 && $cod_on == 1)
                                <div class="col-12 mb-4" id="openDAHABSHIILBtn">
                                    <label class="aiz-megabox d-block">
                                        <input value="DAHABSHIIL" class="online_payment" type="radio" name="payment_option" checked>
                                        <span class="d-block aiz-megabox-elem">
                                            <img src="{{ static_asset('images/DAHABSHIIL.png') }}" width="100px">
                                        </span>
                                    </label>
                                </div>
                            @endif
                    
                            @if ($digital != 1 && $cod_on == 1)
                                <div class="col-12 mb-4" id="openEVCBtn">
                                    <label class="aiz-megabox d-block">
                                        <input value="EVC" class="online_payment" type="radio" name="payment_option" checked>
                                        <span class="d-block aiz-megabox-elem">
                                            <img src="{{ static_asset('images/evc.png') }}" width="100px">
                                        </span>
                                    </label>
                                </div>
                            @endif
                        @endif
                            <!-- Agree Box -->
                            <div class="pt-3 px-4 fs-14" style="display: none">
                                <label class="aiz-checkbox">
                                    <input type="checkbox" checked style="display:none" required id="agree_checkbox"
                                        checked>
                                    <span style="display:none" class="aiz-square-check"></span>
                                    <span>{{ translate('I agree to the') }}</span>
                                </label>
                                <a href="{{ route('terms') }}"
                                    class="fw-700">{{ translate('terms and conditions') }}</a>,
                                <a href="{{ route('returnpolicy') }}"
                                    class="fw-700">{{ translate('return policy') }}</a> &
                                <a href="{{ route('privacypolicy') }}"
                                    class="fw-700">{{ translate('privacy policy') }}</a>
                            </div>

                            <div class="row align-items-center pt-3 px-4 mb-4">
                                <!-- Return to shop -->
                                <div class="col-6">
                                    <a href="{{ route('home') }}" class="btn btn-link fs-14 fw-700 px-0">
                                        <i class="las la-arrow-left fs-16"></i>
                                        {{ translate('Return to shop') }}
                                    </a>
                                </div>
                                <!-- Complete Ordert -->
                                <div class="col-6 text-right">
                                    <button type="button" onclick="submitOrder(this)"
                                        class="btn btn-primary fs-14 fw-700 rounded-0 px-4">{{ translate('Complete Order') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4 mt-lg-0 mt-4" id="cart_summary">
                    @include('frontend.partials.cart_summary')
                </div>
            </div>
        </div>
    </section>

     {{-- <button style="display: none;" type="button" id="collectMobileNumberButton" class="btn btn-info btn-lg" --}}
     {{--   data-toggle="modal" data-target="#collectMobileNumber"></button>
    <div class="modal fade" id="collectMobileNumber" tabindex="-1" aria-labelledby="collectMobileNumberLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ translate('phone') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control mobile_code" name="payment_phone_popup"
                            id="phone-code" required>
                        <input type="hidden" name="country_code" id="country_code" value="252">
                        {{-- <input type="number" class="form-control" name="payment_phone_popup"  id="payment_phone_popup" required> 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" id="confirm_number"
                        data-dismiss="modal">Proceed</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
@section('script')
    <script type="text/javascript">
        // $(document).ready(function() {
        //     $(".online_payment").click(function() {
        //         $('#manual_payment_description').parent().addClass('d-none');
        //     });
        //     toggleManualPaymentData($('input[name=payment_option]:checked').data('id'));


        //     $('#confirm_number').on('click', function() {

        //         //let checked_button_id = $('input[type="radio"]:checked').attr('id');
        //         let checked_button_id = 'waafipay';
        //         $('#' + checked_button_id + '_payment_phone').val($('#country_code').val() + $(
        //             '#phone-code').val());
        //         setTimeout(function() {

        //             $('#checkout-form').submit();
        //         }, 1000);
        //     });
        // });

        var minimum_order_amount_check = {{ get_setting('minimum_order_amount_check') == 1 ? 1 : 0 }};
        var minimum_order_amount =
            {{ get_setting('minimum_order_amount_check') == 1 ? get_setting('minimum_order_amount') : 0 }};

        function use_wallet() {
            $('input[name=payment_option]').val('wallet');
            if ($('#agree_checkbox').is(":checked")) {

                if (minimum_order_amount_check && $('#sub_total').val() < minimum_order_amount) {
                    AIZ.plugins.notify('danger',
                        '{{ translate('You order amount is less then the minimum order amount') }}');
                } else {
                    $('#checkout-form').submit();
                }
            } else {
                AIZ.plugins.notify('danger', '{{ translate('You need to agree with our policies') }}');
            }
        }

        function submitOrder(el) {
            //  $(el).prop('disabled', true);
            if ($('#agree_checkbox').is(":checked")) {
                if (minimum_order_amount_check && $('#sub_total').val() < minimum_order_amount) {
                    AIZ.plugins.notify('danger',
                        '{{ translate('You order amount is less then the minimum order amount') }}');
                } else {
                    var offline_payment_active = '{{ addon_is_activated('offline_payment') }}';
                    if (offline_payment_active == '1' && $('.offline_payment_option').is(":checked") && $('#trx_id')
                    .val() == '') {
                        AIZ.plugins.notify('danger', '{{ translate('You need to put Transaction id') }}');
                        // $(el).prop('disabled', false);
                    } else {


                        let checked_button_id = $('input[type="radio"]:checked').attr('id');

                        // if (checked_button_id != 'waafipay' && checked_button_id != 'edahab') {

                        //     $('#checkout-form').submit();
                        // } else {
                        //     $('#collectMobileNumberButton').trigger('click');
                        // }
                        $('#checkout-form').submit();
                    }
                }
            } else {
                AIZ.plugins.notify('danger', '{{ translate('You need to agree with our policies') }}');
                // $(el).prop('disabled', false);
            }
        }

        function toggleManualPaymentData(id) {
            if (typeof id != 'undefined') {
                $('#manual_payment_description').parent().removeClass('d-none');
                $('#manual_payment_description').html($('#manual_payment_info_' + id).html());
            }
        }

        $(document).on("click", "#coupon-apply", function() {
            var data = new FormData($('#apply-coupon-form')[0]);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: "POST",
                url: "{{ route('checkout.apply_coupon_code') }}",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data, textStatus, jqXHR) {
                    AIZ.plugins.notify(data.response_message.response, data.response_message.message);
                    $("#cart_summary").html(data.html);
                }
            })
        });

        $(document).on("click", "#coupon-remove", function() {
            var data = new FormData($('#remove-coupon-form')[0]);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: "POST",
                url: "{{ route('checkout.remove_coupon_code') }}",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data, textStatus, jqXHR) {
                    $("#cart_summary").html(data);
                }
            })
        })
    </script>
@endsection

