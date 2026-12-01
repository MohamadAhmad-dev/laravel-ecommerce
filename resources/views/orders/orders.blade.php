<x-Layout title="My Orders">

    <h1>My Orders</h1>

    @if($orders->isEmpty())
        <p>You haven't placed any orders yet.</p>
    @else

        <table class="adminTables">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>#{{$order->id}}</td>

                        <td>{{$order->created_at->format('d M Y')}}</td>

                        <td>${{$order->total}}</td>

                        <td>{{$order->status}}</td>

                        <td>
                            
                            <a href="{{route('orders.details', $order)}}">
                                <img src="{{asset('assets/images/view_order_item.png')}}">
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

</x-Layout>