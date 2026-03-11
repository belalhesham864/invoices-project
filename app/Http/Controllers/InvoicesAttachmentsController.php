<?php

namespace App\Http\Controllers;

use App\Models\invoices_attachments;
use App\Models\invoices_details;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoicesAttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file_name'=>'required|mimes:png,jpg,pdf,jpeg',
        ],[
            'file_name.mimes'=>'يجب ان تكون صيغه الملف png.jpg,pdf,jpeg'
        ]
        );

        $invoice_number=$request->invoice_number;
        $invoice_id=$request->invoice_id;
    //   $file_name=$request->file_name;
    $image=$request->file('file_name');
    $file_name=$image->getClientOriginalName();
    $attachments=new invoices_attachments();
    $attachments->file_name=$file_name;
    $attachments->invoice_number=$invoice_number;
    $attachments->invoice_id=$invoice_id;
    $attachments->Created_by=Auth()->user()->name;
      $attachments->save();



      ///// file server////////
Storage::disk('public')->makeDirectory('attachments/'.$invoice_number);
      $request->file('file_name')->storeAs(
        'attachments/'.$invoice_number,$file_name,'public'
      );
        session()->flash('Add','تمت اضافه المرفق بنجاح');
        return view('invoices.invoices_details');
    }

    /**
     * Display the specified resource.
     */
    public function show(invoices_attachments $invoices_attachments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(invoices_attachments $invoices_attachments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoices_attachments $invoices_attachments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(invoices_attachments $invoices_attachments)
    {
        //
    }
}
