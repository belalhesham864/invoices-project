<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\invoicesRequest;
use App\Models\invoices_attachments;
use App\Models\invoices_details;
use App\Models\invoices;
use App\Models\products;
use App\Models\sections;
use App\Models\User;
use App\Notifications\AddInvoices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Exports\InvoicesExport;
use App\Notifications\AddInvoices_admin;
use Maatwebsite\Excel\Facades\Excel;
class InvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices=invoices::all();
        return view('invoices.invoices',compact('invoices'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products=products::all();
        $sections=sections::all();
        return view('invoices.add_invoices',compact('sections','products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(invoicesRequest $request)
    {
        // dd($request->all());
     $valdited=$request->validated();
    $invoices= invoices::create([
        'invoice_number'=>$valdited['invoice_number'],
        'invoice_Date'=>$valdited['invoice_Date'],
        'Due_date'=>$valdited['Due_date'],
      
        'product'=>$valdited['product'],
        'section_id'=>$valdited['Section'],
        'Amount_collection'=>$valdited['Amount_collection'],
        'Amount_Commission'=>$valdited['Amount_Commission'],
        'Discount'=>$request->Discount,
        'Value_VAT'=>$request->Value_VAT,
        'Rate_VAT'=>$request->Rate_VAT,
    
        'Total'=>$request->Total,
     'Status'=>'غير مدفوعه',
     'Value_Status'=>2,
     'note'=>$request->note
     ]);
     $invoices_id=$invoices->id;
invoices_details::create([
    'id_Invoices'=>$invoices_id,
    'invoice_number'=>$request->invoice_number,
            'product'=>$valdited['product'],
        'Section'=>$valdited['Section'],
             'Status'=>'غير مدفوعه',
     'Value_Status'=>2,
         'note'=>$request->note,
         'user'=>Auth()->user()->name,

]);
if($request->hasFile('pic')){
         
$image=$request->file('pic');
$file_name=$image->getClientOriginalName();
$invoices_number=$valdited['invoice_number'];
$attachment=new invoices_attachments();
$attachment->file_name=$file_name;
$attachment->invoice_number	=$invoices_number;
$attachment->Created_by=Auth()->user()->name;
$attachment->invoice_id=$invoices_id;
$attachment->save();

// move in serever
$imageName = $request->pic->getClientOriginalName();
$request->file('pic')->storeAs(
    'attachments/'.$invoices_number,
    $imageName,
    'public'
);
};
  $user=User::first();
     
  Notification::send($user, new AddInvoices($invoices_id));

// dd($user);



// $invoices=invoices::latest()->first();
//  $user->notify(new AddInvoices_admin(($invoices)));
  Notification::send($user, new AddInvoices_admin($invoices));


session()->flash('Add','تمت اضافه الفاتوره بنجاح');
return redirect()->route('invoices.index');




    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
          $invoices=invoices::findOrFail($id);
          $details=invoices_details::where('id_Invoices',$id)->get();
          $attachments=invoices_attachments::where('invoice_id',$id)->get();
            if (request()->notification_id) {
        auth()->user()->notifications()->where('id', request()->notification_id)->first()?->markAsRead();
    }
        //   $invoice_attachment=invoices_attachments::all();
return view('invoices.invoices_details',compact('invoices','details','attachments')); 
   }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $invoices=invoices::findOrFail($id);
        $sections=sections::all();
        return view('invoices.edit_invoices',compact('invoices','sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoices $invoices,$id)
    {
     $invoices=invoices::findOrFail($id);
$invoices->update([
    'invoice_Date'=>$request->invoice_Date,
    'Due_date'=>$request->Due_date,
    'product'=>$request->product,
    'section_id'=>$request->Section,
    'Amount_collection'=>$request->Amount_collection,
    'Amount_Commission'=>$request->Amount_Commission,
    'Discount'=>$request->Discount,
    'Value_VAT'=>$request->Value_VAT,
    'Rate_VAT'=>$request->Rate_VAT,
    'Total'=>$request->Total,
    'note'=>$request->note,

]);


session()->flash('edit','تم تعديل الفاتوره بنجاح');
return redirect()->route('invoices.index');
       }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $invoices=invoices::findOrFail($id);
  $attachment=invoices_attachments::where('invoice_id',$id)->first();
if($attachment){
    
       $folderPath = 'attachments/'.$attachment->invoice_number;

    Storage::disk('public')->deleteDirectory($folderPath);
    }
$invoices->forcedelete();

  session()->flash('delete_invoice','تمت حذف الفاتوره بنجاح');
      return redirect()->route('invoices.index');

        }
    public function getproducts($id){
        $products=DB::table('products')->where('section_id',$id)->pluck('product_name','id');
return response()->json($products);    }



    public function export() 
    {
        
        return Excel::download(new InvoicesExport, 'invoices.xlsx');
    }
    public function MarkAsReadAll(){
        $notifaictionUnRead=Auth()->user()->unreadNotifications;
        if($notifaictionUnRead){
            $notifaictionUnRead->markAsRead();
            return back();
        }
    }

}




