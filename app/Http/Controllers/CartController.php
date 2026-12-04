<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    public function index(){
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $carts->sum(fn($cart) => $cart->qty * $cart->product->price);
        return view('cart.index', compact('carts', 'total'));
    }

    public function add(Request $request, Product $product){
        $qty = $request->filled('qty') ? $request->qty : 1;
        $validator = Validator::make(['qty' => $qty], [
            'qty' => ['required', 'integer', 'min:1', 'max:'.$product->stock]
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        $cart = Cart::where('user_id', Auth::id())->where('product_id', $product->id)->first();

        if($cart){
            if($cart->qty + $qty > $product->stock){
                return back()->withErrors(['qty' => "Total quantity in cart can't exceed available stock."]);
            }
            $cart->update(['qty' => $cart->qty + $qty]);
        }else{
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'qty' => $qty
            ]);
        }

        return redirect()->route('cart')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, $id){
        $cart = Cart::with('product')->where('user_id', Auth::id())->findOrFail($id);
        $validator = Validator::make($request->all(), [
            'qty' => ['required', 'integer', 'min:1', 'max:'.$cart->product->stock]
        ]);

        if($validator->fails()){
            return back()->withErrors($validator);
        }

        $cart->update(['qty' => $request->qty]);
        return redirect()->route('cart')->with('success', 'Cart updated.');
    }

    public function delete($id){
        Cart::where('user_id', Auth::id())->findOrFail($id)->delete();
        return redirect()->route('cart')->with('success', 'Product removed from cart.');
    }
}
