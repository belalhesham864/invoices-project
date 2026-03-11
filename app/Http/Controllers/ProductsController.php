<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\products;
use App\Models\sections;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections=sections::all();
        $products=products::with('sections')->get();
        return view('products.products',compact('sections','products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $exists=products::where('product_name','=',$request->product_name)->where('section_id','=',$request->section_name)->exists();
if($exists){
    session()->flash('errorrr','هذا القسم مسجل بالفعل');
            return redirect()->route('products.index');

    }else{

        $valdited=$request->validated();
        products::create([

            'product_name' => $valdited['product_name'],
            'description'=>$valdited['description'],
            'section_id'=>$valdited['section_name']
            ]


        );
        session()->flash('Add','تمت اضافه المنتج بنجاح');
        return redirect()->route('products.index');
    }
        }


    /**
     * Display the specified resource.
     */
    public function show(products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(products $products)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
          $exists=products::where('product_name','=',$request->product_name)->where('section_id','=',$request->section_name)->exists();
if($exists){
    session()->flash('errorrr','هذا القسم مسجل بالفعل');
            return redirect()->route('products.index');

    }else{
       $valdited=$request->validate([
        'product_name'=>'required|string',
        'description'=>'nullable|string',
        'section_name'=>'required'
       ]);
       $product=products::findOrFail($id);
       $product->update([
        'product_name'=>$valdited['product_name'],
        'description'=>$valdited['description'],
        'section_id'=>$valdited['section_name'],
       ]);
        session()->flash('update','تمت تحديث المنتج بنجاح');
        return redirect()->route('products.index');
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(products $products,$id)
    {
               $product=products::findOrFail($id);
               $product->delete();
 session()->flash('delete','تم حذف المنتج بنجاح');
        return Redirect()->route('products.index');
    }
}
