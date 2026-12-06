<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function search(Request $request){
        $products = null;
        if($request->has('search')){
            $validator = Validator::make($request->all(), [
                'search' => ['required']
            ]);

            if($validator->fails()){
                return redirect()->route('search')->withErrors($validator);
            }

            Cookie::queue('last_search', $request->search, 60*24*30);
            $products = Product::with('category')->where('name', 'like', '%'.$request->search.'%')
                ->paginate(10)->withQueryString();
        }
        
        return view('products.search', compact('products'));
    }

    public function show(Product $product){
        $product->load('category');
        return view('products.detail', compact('product'));
    }

    public function manage(){
        $products = Product::with('category')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create(){
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'description' => ['required'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'image' => ['required', 'image', 'max:2048']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        $path = $request->file('image')->store('products', 'public');
        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $path
        ]);
        return redirect()->route('products.manage')->with('success', 'Product created successfully.');
    }

    public function edit($id){
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'description' => ['required'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'max:2048']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        $product = Product::findOrFail($id);
        $data = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock
        ];

        if($request->hasFile('image')){
            Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('products.manage')->with('success', 'Product updated successfully.');
    }
}
