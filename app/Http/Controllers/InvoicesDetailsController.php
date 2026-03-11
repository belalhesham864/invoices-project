<?php

namespace App\Http\Controllers;

use App\Models\invoices_details;
use App\Models\invoices_attachments;
use App\Models\invoices;
use App\Models\sections;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Redirect;

class InvoicesDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $invoices=invoices::where('id',$id)->first();
         $sections=sections::all();
        return view('invoices.statusInvoices',compact('invoices','sections'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($invoice_number ,$file_name)
    {
        // $path=public_path('attachments/'.$invoice_number.'/'.$file_name);
        $path=storage_path('app/public/attachments/'.$invoice_number.'/'.$file_name);
        
    return response()->file($path);    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request,$id  )
    {
   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
          $invoices=invoices::findOrFail($id);
          if($request->Status=='مدفوعه'){
$invoices->update([
    'Value_Status'=>1,
    'Status'=>$request->Status,
    'Payment_Date'=>$request->payment_Date
]);
invoices_details::create([
    'id_Invoices'=>$id,
    'invoice_number'=>$request->invoice_number,
    'Section'=>$request->Section,
    'product'=>$request->product,
    'Status'=>$request->Status,
    'Value_status'=>1,
    'note'=>$request->note,
    'payment_Date'=>$request->payment_Date,
    'user'=>Auth()->user()->name
]);
          }else{


$invoices->update([
    'Value_Status'=>3,
    'Status'=>$request->Status,
    'Payment_Date'=>$request->payment_Date
]);
invoices_details::create([
    'id_Invoices'=>$id,
    'invoice_number'=>$request->invoice_number,
    'Section'=>$request->Section,
    'product'=>$request->product,
    'Status'=>$request->Status,
    'Value_status'=>3,
    'note'=>$request->note,
    'payment_Date'=>$request->payment_Date,
    'user'=>Auth()->user()->name
]);


          }

              session()->flash('Status_Update');
        return redirect()->route('invoices.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
     $invoices=invoices::findOrFail($id);
   $invoices->delete();
   session()->flash('archive');
   return redirect()->route('invoices.index');
}
    public function upload($invoice_number ,$file_name)
    {
$path=storage_path('app/public/attachments/'.$invoice_number.'/'.$file_name);
        
    return response()->download($path);        }


public function paid(){
    $invoices=invoices::where('Value_Status',1)->get();
 return view('invoices.invoices_paid',compact('invoices'));
}
public function unpaid(){
   $invoices=invoices::where('Value_Status',2)->get();
 return view('invoices.invoices_unpaid',compact('invoices'));
}
public function partial(){
  $invoices=invoices::where('Value_Status',3)->get();
 return view('invoices.invoices_partial',compact('invoices'));
}
public function archive(){
  $invoices=invoices::onlyTrashed()->get();
 return view('invoices.invoices_archive',compact('invoices'));
}
public function back($id){
    $invoices=invoices::withTrashed()->findOrFail($id);
    $invoices->restore();
    session()->flash('back');
    return Redirect()->route('invoices.index');
}
public function deletee($id){
    $invoices=invoices::withTrashed()->findOrFail($id);
     $attachment=invoices_attachments::where('invoice_id',$id)->first();
if($attachment){
    
       $folderPath = 'attachments/'.$attachment->invoice_number;

    Storage::disk('public')->deleteDirectory($folderPath);
    }
$invoices->forceDelete();
session()->flash('deletee');
return redirect()->route('invoices.index');
}
public function prints($id){
$invoices=invoices::findOrFail($id);
return view('invoices.print_invoice',compact('invoices'));
}
}