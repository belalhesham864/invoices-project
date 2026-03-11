<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\invoices;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(){
        return view('Reports.show');
    }
    public function search(Request $request){
      
    $rdio=$request->rdio;
    if($rdio==1){
        if($request->type && empty($request->start_at) && empty($request->end_at)){
            $invoices=invoices::select('*')->where('Status','=',$request->type)->get();
            
           $type=$request->type ;
             return view('Reports.show',compact('type','invoices'));
        }else{
    // dd($request);
    $start_at=$request->start_at;
    
    $end_at=$request->end_at;
$type=$request->type;
$invoices=invoices::whereBetween('invoice_Date',[$start_at,$end_at])->where('Status','=',$request->type)->get();


return view('Reports.show',compact('type','invoices'));
        }
    }
    else{
        $invoices_number=$request->invoice_number;
       $invoices=invoices::select('*')->where('invoice_number','=',$invoices_number)->get();
       $rdio=$request->rdio;
   return view('Reports.show',compact('invoices','rdio','invoices_number'));    }
    }
}
