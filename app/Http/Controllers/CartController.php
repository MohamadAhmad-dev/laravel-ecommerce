<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $request, Product $product){
        $request->validate([
            'quantity' => ['required' , 'integer' , 'min:1'],
        ]);

        $quantity = $request->quantity;

        $cart = session()->get('cart', []);

        $currentQuantity = $cart[$product->id]['quantity'] ?? 0;

        if($currentQuantity + $quantity > $product->quantity){
            return back()->withErrors(['quantity' => 'Not enough stock available!'
        ]);
        }

        if(isset($cart[$product->id])){
            $cart[$product->id]['quantity'] += $quantity;
        }
        else{
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $quantity
            ];
        }

        session()->put('cart', $cart);
    
    return back()->with('success', 'Product added to cart successfully!');
    }

    public function cartPage(){
        $cart = session()->get('cart', []);
        
        return view('cart.cart', compact('cart'));
    }

    public function increase($id){
        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            $product = Product::find($id);

            if(!$product){
                unset($cart[$id]);
            }elseif($cart[$id]['quantity'] < $product->quantity){
                $cart[$id]['quantity']++;
            }else{
                return back()->withErrors(['quantity' => 'Not enough stock available!'
            ]);
            }
        }

        session()->put('cart', $cart);

        return back();
    }

    public function decrease($id){
        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['quantity'] --;

            if($cart[$id]['quantity'] <=0){
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);

        return back();
    }

    public function remove($id){
        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return back();

    }



    public function checkout(){
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.page');
        }

        $total = collect($cart)->sum(
            fn($item) => $item['price'] * $item['quantity']
        );

        return view('cart.checkout', compact('cart', 'total'));
    }




    public function placeOrder(Request $request){

        $request->validate([
            'phone' => ['required', 'regex:/^\+?[0-9 ]+$/', 'string','max:20'],
            'shipping_address' => ['required','string','max:1000'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.page');
        }

        DB::transaction(function () use ($request, $cart) {
            $products = [];
            $total = 0;

            foreach ($cart as $id => $item){

                $product = Product::where('id', $id)->lockForUpdate()->first();

                if (!$product){
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'cart' => 'One of the products in your cart no longer exists.'
                    ]);
                }

                if ($product->quantity < $item['quantity']){
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'cart' => 'Not enough stock available for ' . $product->name
                    ]);
                }

                $products[$id] = $product;

                $total += $product->price * $item['quantity'];
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending',
                'phone' => $request->phone,
                'shipping_address' => $request->shipping_address,
            ]);

            foreach ($cart as $id => $item){

                $product = $products[$id];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                ]);

                $product->decrement('quantity', $item['quantity']);
            }
        });

            session()->forget('cart');

            return redirect()->route('cart.page')->with('success', 'Your order has been placed successfully!');
}


    public function orders(){
    $orders = Order::where('user_id', Auth::id())->latest()->get();

    return view('orders.orders', compact('orders'));
    }

    public function orderDetails(Order $order){
        if($order->user_id != Auth::id()){
            abort(403);
        }

        $order->load('items');

        return view('orders.details', compact('order'));
    }

}