<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderby('created_at','desc')->get();
        return view('products.index',['products'=>$products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'work' => 'required|string|max:255',
    ]);

    if ($validator->fails()) {
        return redirect()->route('products.create')
                         ->withErrors($validator)
                         ->withInput();
    }

    try {
        $product = new Product();
        $product->name = $request->name;
        $product->work = $request->work;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product created successfully');
    } catch (\Exception $e) {
        return redirect()->route('products.create')->with('error', 'Failed to create product: ' . $e->getMessage())->withInput();
    }
}

    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit',['product' => $product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'work' => 'required|string|max:255',
        ]);
    
        if ($validator->fails()) {
            return redirect()->route('products.create')
                             ->withErrors($validator)
                             ->withInput();
        }
    
        try {
            $product = Product::findOrFail($id);
            $product->name = $request->name;
            $product->work = $request->work;
            $product->save();

            return redirect()->route('products.index')->with('success', 'Product updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('products.edit',$id)->with('error', 'Failed to create product: ' . $e->getMessage())->withInput();
        }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();
        return redirect(route('products.index'))->with('success','Destroyed Successfully');
    }
}
