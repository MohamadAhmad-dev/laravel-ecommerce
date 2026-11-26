<x-Layout title="Checkout">

    <h1>Checkout</h1>

    <h2>Order Summary</h2>

    <table class="adminTables">
        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>

        @foreach ($cart as $item)
            <tr>
                <td><img src="{{asset('assets/images/' . $item['image'])}}"></td>
                <td>{{$item['name']}}</td>
                <td>${{$item['price']}}</td>
                <td>{{$item['quantity']}}</td>
                <td>${{$item['price'] * $item['quantity']}}</td>
            </tr>
        @endforeach
    </table>

    <h2>Total: ${{$total}}</h2>

    <div class="shippingInfo">

        <h2>Shipping Information</h2>

        <x-form-errors/>
        
        <form method="POST" action="{{route('checkout.place')}}">
            <div>
                <label for="phone">Phone Number</label>
                <input type="text" name="phone" id="phone" value="{{old('phone')}}" placeholder="+961 12345678" required>
            </div>

            <div>
                <label for="shipping_address">Shipping Address</label>
                <input type="text" name="shipping_address" id="shipping_address" required value="{{old('shipping_address')}}">
            </div>

            <button class="placeOrderButton" type="submit">Place Order</button>
        </form>

    </div>

</x-Layout>