<x-Layout title="Shipping Cart">
    <h1>Shopping Cart</h1>
    <x-form-errors/>
    <table class="adminTables">
                <h1>Total: ${{collect($cart)->sum(fn($item) => $item['price'] * $item['quantity'])}}</h1>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>SubTotal</th>
            <th>Actions</th>
        </tr>

        @forelse ($cart as $id => $item)
            <tr>
                <td><img src="{{asset('assets/images/' . $item['image'])}}"></td>
                <td>{{$item['name']}}</td>
                <td>{{$item['price']}}</td>
                <td>{{$item['quantity']}}</td>
                <td>${{$item['price'] * $item['quantity']}}</td>
                <td class="tdForms">
                    <form method="POST" action="{{route('cart.increase', $id)}}">
                        <button type="submit">+</button>
                    </form>

                    <form method="POST" action="{{route('cart.decrease', $id)}}">
                        <button type="submit">-</button>
                    </form>

                    <form method="POST" action="{{route('cart.remove', $id)}}">
                        <button type="submit">🗑️</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Your cart is empty!</td>
            </tr>
        @endforelse
    </table>
</x-Layout>