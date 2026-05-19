@php
    $total = 0;
    $carts = get_user_cart();
    if (count($carts) > 0) {
        foreach ($carts as $key => $cartItem) {
            $product = get_single_product($cartItem['product_id']);
            $total = $total + cart_product_price($cartItem, $product, false) * $cartItem['quantity'];
        }
    }
@endphp
<style>
    /* #open_cart_btn{
        position: absolute;
        top: 10px;
        right: 10px;
        border: none;
        background-color: var(--accent-color);
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        cursor: pointer;

    } */
    /* Items  */

    .items {
        padding: 2rem;
        width: 100%;
        max-width: 1000px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 2rem;
    }

    .items .item {
        width: 180px;
        position: relative;
        border-radius: 10px;
        overflow: hidden;
    }

    .items .item img {
        width: 100%;
    }

    .items .item button {
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        padding: 5px;
        background-color: #000;
        font-size: 1rem;
        cursor: pointer;
        color: #fff;
    }

    /* Backdrop  */

    .backdrop {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1;
        display: none;
        opacity: 0;
        transition: opacity 0.5s ease;
    }




    .backdrop.show {
        display: block;
        opacity: 1;
    }

    button:hover {
        opacity: 0.8;
    }

    /* Side Cart */

    .sidemycart {
        position: fixed;
        top: 0;
        right: 0;
        height: 100vh;
        background-color: #fff;
        width: 350px;
        display: none;

        box-shadow: -10px 0 15px var(--light-gray);
        transform: translateX(110%);
        transition: transform 0.5s ease;
        z-index: 1000;
    }

    .sidemycart.open {
        display: block;
        transform: translateX(0);

    }

    /* Cart Content */

    .mycart_content {
        height: 100%;
        display: flex;
        flex-direction: column;

    }

    /* Cart Header */

    .mycart_header {
        padding: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--light-gray);
    }

    .mycart_header img {
        width: 50%
    }


    /* Cart Title */

    .header_title {
        position: relative;
    }

    .header_title span {
        position: absolute;
        top: -5px;
        right: -20px;
        width: 20px;
        height: 20px;
        background-color: var(--accent-color);
        border-radius: 50%;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .mycart_header .close_btn {
        font-size: 2rem;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .mycart_header .close_btn:hover {
        transform: scale(1.1)
    }

    /* Cart Items */

    .mycart_items {
        flex: 1;
        overflow-x: hidden;
    }


    .mycart_item {
        position: relative;
        padding: 1rem;
        width: 100%;
        min-height: 150px;
        display: flex;
        border-bottom: 1px solid var(--light-gray);
    }

    .remove_item {
        position: absolute;
        /* top: 10px;*/
        right: 20px;
        width: 20px;
        height: 20px;
        background-color: #ccc;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }

    .remove_item span {
        color: #fff;
        font-size: 20px;
        user-select: none;
    }

    /* .mycart_items .item_img {
        flex: 1;
    } */
    .cart_item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .item_img {
        margin-right: 10px;
    }

    .item_img img {
        width: 50px;
        /* تحديد حجم الصورة حسب الحاجة */
        height: auto;
    }

    .item_details {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .mycart_items .item_img img {
        width: 80px;
        height: 100%;
        object-fit: contain;
    }

    .item_details {
        display: flex;
        flex-direction: column;
        justify-content: center;
        width: 100%;
    }

    .price_qyt {
        display: flex;
        align-items: center;
        justify-content: space-around;
        /* أو space-around حسب الحاجة */
        margin-top: 5px;
    }

    .qyt {
        display: flex;
        align-items: center;
    }

    .qyt span {
        padding: 0 10px;
        width: 30px;
        height: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #fff;
        border-radius: 50%;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        box-shadow: 3px 3px 5px var(--light-gray), -1px -1px 2px var(--light-gray);
        user-select: none;
        transition: scale 0.2s ease;
    }

    .qyt strong {
        margin: 0 5px;
    }

    .item_details {
        flex: 2;
        padding-left: 1rem;
        padding-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .item_details p {
        color: #666;

    }

    .item_details .qyt {
        align-self: flex-start;
        display: flex;
        align-items: center;
        gap: 0.1rem;
    }

    .item_details .qyt span {
        width: 30px;
        height: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #fff;
        border-radius: 50%;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        box-shadow: 3px 3px 5px var(--light-gray), -1px -1px 2px var(--light-gray);
        user-select: none;
        transition: scale 0.2s ease;
    }

    .item_details .price_qyt .qyt span:hover {
        scale: 1.1;
    }

    .item_details .price_qyt .qyt span:active {
        scale: 1;
    }

    .item_details .price_qyt .qyt span:first-of-type {
        font-size: 2rem;
        padding-bottom: 5px;
    }

    /* mycart Actions */

    .mycart_actions {
        padding: 1rem 2rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        border-top: 1px solid var(--light-gray);
        box-shadow: 0 -5px 10px var(--light-gray);
    }

    .mycart_actions .subtotal {
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .mycart_actions a {
        text-align: center;
        border: none;
        background-color: #46b457;
        color: #fff;
        border-radius: 15px;
        padding: 10px;
        text-transform: uppercase;
        letter-spacing: 2px;
        cursor: pointer;
    }

    .mycart_actions a:nth-of-type(2) {
        background-color: #000;
    }
/
</style>
<!-- Cart button with cart count -->
<a href="/cart" class="d-flex align-items-center text-dark px-3 h-100 my_open_cart_btn" data-display="static"
    id="my_open_cart_btn" title="{{ translate('Cart') }}">
    <span class="mr-2">
        <i class="la la-shopping-cart"></i>
    </span>
    <span class="d-none d-xl-block fs-14 fw-700 text-white">{{ single_price($total) }}</span>
    <span class="nav-box-text d-none d-xl-block ml-2 text-white fs-12">

        (<span class="cart-count">{{ count($carts) > 0 ? count($carts) : 0 }}</span> {{ translate('Items') }})

    </span>
</a>


<!-- Cart Items -->

<!-- Side Cart -->

<!-- Side Cart -->
<div id="sidemycart" class="sidemycart">
    <div class="mycart_content">

        <!-- Cart Header -->
        <div class="mycart_header">
            <div class="header_title">
                <h5>My Shopping Cart ({{ count($carts) > 0 ? count($carts) : 0 }})</h5>
                <span id="item_num">0</span>

            </div>
            <span onclick="closeCart()" class="close_btn" id="my_close_btn">&times;</span>
        </div>
        <!-- Cart Items -->
        @if (isset($carts) && count($carts) > 0)

            <div class="mycart_items">
                @foreach ($carts as $key => $cartItem)
                    @php
                        $product = get_single_product($cartItem['product_id']);
                    @endphp
                    @if ($product != null)
                        <div class="cart_item">

                            <div class="remove_item" onclick="removeFromCartView(event, {{ $cartItem['id'] }})">
                                <span>&times;</span>
                            </div>

                            <div class="item_img"><img src="{{ uploaded_asset($product->thumbnail_img) }}"
                                    alt="">
                            </div>

                            <div class="item_details">
                                <p>{{ $product->getTranslation('name') }}</p>
                                <div class="price_qyt">
                                    <strong>{{ cart_product_price($cartItem, $product) }}</strong>
                                    <div class="qyt">
                                        <span onclick="decreaseQyt('{{ $cartItem['id'] }}')">-</span>

                                        <input type="number" id="quantity-{{ $cartItem['id'] }}"
                                            name="quantity[{{ $cartItem['id'] }}]"
                                            class="col border-0 text-center px-0 flex-grow-1 fs-14 input-number"
                                            placeholder="1" value="{{ $cartItem['quantity'] }}"
                                            min="{{ $product->min_qty }}" max="1000"
                                            onchange="updateQuantity('{{ $cartItem['id'] }}', this)"
                                            style="padding-left:0.75rem !important;">

                                        <span onclick="increaseQyt('{{ $cartItem['id'] }}')">+</span>
                                    </div>

                                </div>

                            </div>
                        </div>
                    @endif
                    <hr>
                @endforeach
            </div>
        @endif
        <!-- End Cart Items -->
        <!-- Cart Actions -->
        <div class="mycart_actions">
            <div class="subtotal">
                <p>Subtotal:</p>
                <p><span id="subtotal_price">{{ single_price($total) }}</span></p>
            </div>
            <a  class="myviewcartbtnbtn" href="/cart">View Cart</a>
            <a href="/checkout">Checkout</a>
        </div>
    </div>
</div>


<!--<div class="dropdown-menu dropdown-menu-right dropdown-menu-lg p-0 stop-propagation rounded-0" >
    @if (isset($carts) && count($carts) > 0)
            {{ translate('Cart Items') }}

            @foreach ($carts as $key => $cartItem)
@php
    $product = get_single_product($cartItem['product_id']);
@endphp
                @if ($product != null)
<li class="list-group-item border-0 hov-scale-img">
                        <span class="d-flex align-items-center">
                            <a href="{{ route('product', $product->slug) }}"
                                class="text-reset d-flex align-items-center flex-grow-1">
                                <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                    data-src="{{ uploaded_asset($product->thumbnail_img) }}"
                                    class="img-fit lazyload size-60px has-transition"
                                    alt="{{ $product->getTranslation('name') }}"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                <span class="minw-0 pl-2 flex-grow-1">
                                    <span class="fw-700 fs-13 text-dark mb-2 text-truncate-2" title="{{ $product->getTranslation('name') }}">
                                        {{ $product->getTranslation('name') }}
                                    </span>
                                    <span class="fs-14 fw-400 text-secondary">{{ $cartItem['quantity'] }}x</span>
                                    <span class="fs-14 fw-400 text-secondary">{{ cart_product_price($cartItem, $product) }}</span>
                                </span>
                            </a>
                            <span class="">
                                <button onclick="removeFromCart({{ $cartItem['id'] }})"
                                    class="btn btn-sm btn-icon stop-propagation">
                                    <i class="la la-close fs-18 fw-600 text-secondary"></i>
                                </button>
                            </span>
                        </span>
                    </li>
@endif
@endforeach
        </ul>
         Subtotal
        <div class="px-3 py-2 fs-15 border-top d-flex justify-content-between mx-4" style="border-color: #e5e5e5 !important;">
            <span class="fs-14 fw-400 text-secondary">{{ translate('Subtotal') }}</span>
            <span class="fs-16 fw-700 text-dark">{{ single_price($total) }}</span>
        </div>
        View cart & Checkout Buttons
        <div class="py-3 text-center border-top mx-4" style="border-color: #e5e5e5 !important;">
            <div class="row gutters-10 justify-content-center">
                <div class="col-sm-6 mb-2">
                    <a href="{{ route('cart') }}" class="btn btn-warning btn-sm btn-block rounded-4 text-white">
                        {{ translate('View cart') }}
                    </a>
                </div>
                @if (Auth::check())
<div class="col-sm-6">
                    <a href="{{ route('checkout.shipping_info') }}" class="btn btn-primary btn-sm btn-block rounded-4">
                        {{ translate('Checkout') }}
                    </a>
                </div>
@endif
            </div>
        </div>
@else
<div class="text-center p-3">
            <i class="las la-frown la-3x opacity-60 mb-3"></i>
            <h3 class="h6 fw-700">{{ translate('Your Cart is empty') }}</h3>
        </div>
@endif
</div>
 -->

<script>
    // const ITEMS = []



    // console.log(price);
    // const myopencartBtn = document.querySelector('.my_open_cart_btn');
    // let mynewcart = document.querySelector('.sidemycart');
    // const itemsEl = document.querySelector('.items');
    // const cartItems = document.querySelector('.mycart_items');
    // const itemsNum = document.getElementById('item_num');
    // const subtotalPrice = document.getElementById('subtotal_price');

    // console.log(opentBtn + "Eslam" );
    // if(myopencartBtn){

    //     myopencartBtn.addEventListener('click', openCart);
    // }


    // renderItems()
    // Check if the variable is already declared
    if (typeof mycartcloseBtn === 'undefined') {
        const mycartcloseBtn = document.getElementById('my_close_btn');
        const mynewcart = document.getElementById('sidemycart');
    }



    // renderCartItems()
    // mycartcloseBtn.addEventListener('click', closeCart);
    // backdrop.addEventListener('click', closeCart);



    function openmyCart() {
        let mynewcart = document.getElementById('sidemycart'); // Ensure it's declared here if needed
        let itemsNum = document.getElementById('item_num');
        let subtotalPrice = document.getElementById('subtotal_price');


        itemsNum.innerHTML = "{{ count($carts) > 0 ? count($carts) : 0 }}";
        subtotalPrice.innerHTML = "{{ single_price($total) }}";
        mynewcart.classList.add('open');

        // backdrop.style.display = 'block';

        // setTimeout(() => {
        //     backdrop.classList.add('show');
        // }, 0);
    }

    function closeCart() {
        let mynewcart = document.getElementById('sidemycart'); // Ensure it's declared here if needed

        mynewcart.classList.remove('open');

        // setTimeout(() => {
        //     backdrop.style.display = 'none';
        // }, 500);
    }

    function updateQuantity(key, element) {
        $.post('{{ route('cart.updateQuantity') }}', {
            _token: AIZ.data.csrf,
            id: key,
            quantity: element.value
        }, function(data) {
            updateNavCart(data.nav_cart_view, data.cart_count);
        });
    }
    function removeFromCartView(e, key) {
            e.preventDefault();
            removeFromCart(key);
        }
    // function openmyCart() {

    //     itemsNum.innerHTML = "{{ count($carts) > 0 ? count($carts) : 0 }}";

    //     subtotalPrice.innerHTML = "{{ single_price($total) }}";
    //     mynewcart.classList.add('open');

    //     backdrop.style.display = 'block'

    //     setTimeout(() => {
    //         backdrop.classList.add('show')
    //     }, 0)
    // }

    // function closeCart() {
    //     mynewcart.classList.remove('open');
    //     backdrop.classList.remove('show');


    //     setTimeout(() => {
    //         backdrop.style.display = 'none'
    //     }, 500)
    // }


    // function addItemToCart(idx, itemId) {
    //     const foundItem = cart_data.find(
    //         (item) => item.id.toString() === itemId.toString()
    //     )
    //     if (foundItem) {
    //         increaseQyt(foundItem.id)
    //     } else {
    //         cart_data.push(ITEMS[idx])
    //     }
    //     // cart_data.push(ITEMS[idx]);
    //     updateCart();
    //     openCart()
    // }

    // function removeCartItem(itemId) {
    //     cart_data = cart_data.filter((item) => item.id != itemId);
    //     updateCart();
    // }

    // function renderItems() {
    //     ITEMS.forEach((item, idx) => {
    //         const itemEl = document.createElement('div')
    //         itemEl.classList.add('item')
    //         // itemEl.onclick = () => addItemToCart(idx, item.id);
    //         itemEl.innerHTML = `
    //             <img src="${item.image}" alt="">
    //             <button onclick="addItemToCart(${idx}, ${item.id})">Add To Cart</button> `
    //         itemsEl.appendChild(itemEl)
    //     });
    // }

    // // disply render cart item 





    function increaseQyt(itemId) {
        let inputField = document.getElementById('quantity-' + itemId);
        let currentValue = parseInt(inputField.value);

        if (!isNaN(currentValue) && currentValue < inputField.max) {
            inputField.value = currentValue + 1;
            updateQuantity(itemId, inputField);
        }
    }

    function decreaseQyt(itemId) {
        let inputField = document.getElementById('quantity-' + itemId);
        let currentValue = parseInt(inputField.value);

        if (!isNaN(currentValue) && currentValue > inputField.min) {
            inputField.value = currentValue - 1;
            updateQuantity(itemId, inputField);
        }
    }

    // function calcItemNum() {
    //     let itemCount = 0;
    //     cart_data.forEach(item => itemCount += item.qyt);
    //     itemsNum.innerHTML = itemCount;
    // }

    // function calcSubtotalPrice() {
    //     let sub_total_price = 0;
    //     cart_data.forEach(item => sub_total_price += (item.price * item.qyt));
    //     subtotalPrice.innerHTML = sub_total_price;

    // }

    // function renderCartItems() {
    //     cartItems.innerHTML = '';
    //     let product = get_single_product($cart_data['product_id']);
    //     console.log(cart_data)
    //     cart_data.forEach(item => {
    //         const cartItem = document.createElement('div');
    //         cartItem.classList.add('cart_item');
    //         cartItem.innerHTML = `
    //      <div class="remove_item" onclick="removeCartItem(${item.product_id})">
    //                     <span>&times;</span>
    //                 </div>
    //                 <div class="item_img"><img src="${item.image}" alt=""></div>

    //                 <div class="item_details">
    //                     <p>${item.name}</p>
    //                     <strong></strong>
    //                     <div class="qyt">
    //                         <span onclick="decreaseQyt(${item.product_id})">-</span>
    //                         <strong>${item.quantity}</strong>
    //                         <span onclick="increaseQyt(${item.product_id})">+</span>
    //                     </div>
    //                 </div>
    //     `;
    //         console.log(cart_data)

    //         cartItems.appendChild(cartItem);
    //     })
    // }

    // function updateCart() {
    //     renderCartItems();
    //     calcItemNum();
    //     calcSubtotalPrice();
    // }
</script>
{{-- <script type="text/javascript">
    AIZ.extra.plusMinus();
</script> --}}
