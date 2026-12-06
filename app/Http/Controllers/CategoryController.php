<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => ['required']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        Category::create([
            'name' => $request->name
        ]);
        return redirect()->route('categories')->with('success', 'Category created successfully.');
    }

    public function update(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'name' => ['required']
        ]);

        if($validator->fails()){
            return back()->withErrors($validator);
        }

        Category::findOrFail($id)->update([
            'name' => $request->name
        ]);
        return redirect()->route('categories')->with('success', 'Category updated successfully.');
    }
}
