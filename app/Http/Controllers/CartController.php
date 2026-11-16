<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use PHPUnit\Framework\MockObject\Stub\ReturnReference;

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
}
