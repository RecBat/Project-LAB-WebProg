<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\TransactionDetail;
use App\Models\TransactionHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function checkout(){
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        if($carts->isEmpty()){
            return redirect()->route('cart');
        }

        $total = $carts->sum(fn($cart) => $cart->qty * $cart->product->price);
        return view('cart.checkout', compact('carts', 'total'));
    }

    public function process(Request $request){
        $validator = Validator::make($request->all(), [
            'address' => ['required']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        if($carts->isEmpty()){
            return redirect()->route('cart');
        }

        foreach($carts as $cart){
            if($cart->qty > $cart->product->stock){
                return redirect()->route('cart')->withErrors([
                    'qty' => $cart->product->name." doesn't have enough stock."
                ]);
            }
        }

        $header = DB::transaction(function () use ($carts, $request){
            $header = TransactionHeader::create([
                'user_id' => Auth::id(),
                'date' => now(),
                'total_price' => $carts->sum(fn ($cart) => $cart->qty * $cart->product->price),
                'shipping_address' => $request->address
            ]);

            foreach($carts as $cart){
                TransactionDetail::create([
                    'transaction_header_id' => $header->id,
                    'product_id' => $cart->product->id,
                    'qty' => $cart->qty,
                    'price' => $cart->product->price
                ]);
                $cart->product->decrement('stock', $cart->qty);
            }

            Cart::where('user_id', Auth::id())->delete();
            return $header;
        });
        return redirect()->route('receipt', $header->id);
    }

    public function receipt($id){
        $transaction = TransactionHeader::with('transactionDetails.product')->where('user_id', Auth::id())->findOrFail($id);
        return view('transactions.receipt', compact('transaction'));
    }

    public function history(){
        $transactions = TransactionHeader::where('user_id', Auth::id())
            ->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(10);
        return view('transactions.history', compact('transactions'));
    }
}
