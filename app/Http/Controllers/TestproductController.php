<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestproductModel;

class TestproductController extends Controller
{
    // Display a listing of the data.
    public function index(){
        $products = TestproductModel::all();
        return view('products.index', compact('products'));
    }
    

    // create a new product
    public function create(){
        return view('products.create');
    }
    // // Store a newly created product in storage.
    public function store(Request $request){
      $data = $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
         'quantity' => 'required|integer',
        'description' => '',
        'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

          if ($request->hasFile('image')) {
        $filename = time().'_'.$request->image->getClientOriginalName();
        $path = $request->image->storeAs('products', $filename, 'public');
        $data['image'] = $path;
    }
           
        TestproductModel::create($data);
    // 3. After saving, go to the product list page or after saving it link automatically goes to the product list page.
    //    ->route('products.index') means go to the route named 'products.index'
    //    ->with('success', 'Product created successfully.') means send a message
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }


    
    // Show the form for editing the specified product.
    public function edit($id){
        //findOrFail means finds a record in the database with this ID.if it not it will throw a 404 error.
        $product = TestproductModel::findOrFail($id);
        return view('products.edit', compact('product'));
    }
    // Update the specified product in storage.
    //Request $request means it will get all the data from the form submission.
    public function update(Request $request,$id){
       $data=$request->validate([
          'name' => 'required',
          'price' => 'required|numeric',
          'quantity' => 'required|integer',
          'description' => '',
          'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
       ]);
       if($request->hasFile('image')){
             $filename = time().'_'.$request->image->getClientOriginalName();
             $path = $request->image->storeAs('products',$filename,'public');
             $data['image'] = $path;
       }
        $product = TestproductModel::findOrFail($id);
        $product->update($data);
       return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }



    // Remove the specified product from storage.
    public function destroy($id){
        TestproductModel::findOrFail($id)->delete();
        return redirect()->route('products.index')->with('success','Product deleted successfully.');
    }
}
