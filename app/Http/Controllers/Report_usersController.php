<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\invoices;
use App\Models\sections;
use Illuminate\Http\Request;

class Report_usersController extends Controller
{
    public function index(){
        $sections=sections::all();
        return view('Reports.user',compact('sections'));
    }


    public function search(Request $request){
if($request->Section&&$request->product && empty($request->start_at) && empty($request->end_at)){
    $sectioon=$request->Section;
    $prooduct=$request->product;
    $invoices=invoices::select('*')->where('section_id','=',$sectioon)->where('product','=',$prooduct)->get();
     $sections=sections::all();
        return view('Reports.user',compact('sections','invoices'));
}else{
    $start_at=$request->start_at;
    
    $end_at=$request->end_at;
$sections=sections::all();
$invoices=invoices::whereBetween('invoice_Date',[$start_at,$end_at])->where('section_id','=',$request->Section)->where('product','=',$request->product)->get();
   return view('Reports.user',compact('sections','invoices'));
}


    }
}
