<x-Layout title="Order Details">
        <div class="orderItemsReturnBackFlex">
        <a href="{{route('orders')}}">
            <img class="orderReturnBackImage" src="{{asset('assets/images/back.jpg')}}">
        </a>

        <h1>Order #{{$order->id}}</h1>
        <h2></h2>
    </div>

    <h3>Order Information</h3>

    <table class="adminTables">
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
                <tr>
                    <td>{{$order->created_at->format('d M Y')}}</td>

                    <td>{{$order->status}}</td>

                    <td>${{$order->total}}</td>
                </tr>
        </tbody>
    </table>

    <h3>Shipping Information</h3>

    <table class="adminTables">
        <thead>
            <tr>
                <th>Phone</th>
                <th>Address</th>
            </tr>
        </thead>

        <tbody>
                <tr>
                    <td>{{$order->phone}}</td>

                    <td>{{$order->shipping_address}}</td>
                </tr>
        </tbody>
    </table>

    <h3>Products</h3>

    <table class="adminTables">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{$item->product_name}}</td>

                    <td>${{$item->price}}</td>

                    <td>{{$item->quantity}}</td>

                    <td>${{$item->price * $item->quantity}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>


</x-Layout>