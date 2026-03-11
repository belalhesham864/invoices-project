<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectionRequest;
use App\Models\sections;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class SectionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=sections::all();
        return view('sections.sections',compact('data'));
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
    public function store(SectionRequest $request)
    {
$valdiate=$request->validated();
    sections::create([
        'section_name'=>$valdiate['section_name'],
        'description'=>$valdiate['description'],
        'Created_by'=>Auth()->user()->name,

    ]);
      session()->flash('Add', 'تم اضافة القسم بنجاح ');
    return Redirect()->route('sections.index');

    }

    public function show(sections $sections)
    {
        //
    }


    public function edit(sections $sections)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( Request $request,$id)
    {
        
        $valdiate=$request->validate([
            'section_name'=>'required',
            'description'=>'nullable|string'
        ],[
            'section_name.required'=>'يجب ادخال اسم القسم'
        ]);
        $data=sections::findOrFail($id);
        $data->update([
            'section_name'=>$valdiate['section_name'],
            'description'=>$valdiate['description'],
        ]);
        session()->flash('update','تم تحديث البيانات بنجاح');
        return Redirect()->route('sections.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(sections $sections,$id)
    {
    $section=sections::findOrFail($id);
    $section->delete();
     session()->flash('delete','تم حذف البيانات بنجاح');
        return Redirect()->route('sections.index');
    }
}
