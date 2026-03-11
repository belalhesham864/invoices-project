<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Spatie\Permission\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Facades\Hash as FacadesHash;

class UserController extends Controller
{
/**
* Display a listing of the resource.
*
* @return \Illuminate\Http\Response
*/
public function index(Request $request)
{
$data = User::orderBy('id','DESC')->paginate(10);
return view('users.show_users',compact('data'));
}


/**
* Show the form for creating a new resource.
*
* @return \Illuminate\Http\Response
*/
public function create()
{
$roles = Role::all();

return view('users.add_user',compact('roles'));

}
/**
* Store a newly created resource in storage.
*
* @param  \Illuminate\Http\Request  $request
* @return \Illuminate\Http\Response
*/
public function store(UserRequest $request)
{
    $validated = $request->validated();
    $email=$validated['email'];
    $file_name=null;
    if($request->hasFile('imageUser')){
      
        $image=$request->file('imageUser');
        $file_name=time()."_".$image->getClientOriginalName();
 
       $image->storeAs(
        'users',$file_name,'public'
    );

        }
    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'Status' => $validated['Status'],
        'image'=>$file_name
    ]);
  
    $user->syncRoles($validated['roles']); 

    session()->flash('add_user');
    return redirect()->route('users.index');
}

/**
* Display the specified resource.
*
* @param  int  $id
* @return \Illuminate\Http\Response
*/
public function show($id)
{
$user = User::find($id);
return view('users.show',compact('user'));
}
/**
* Show the form for editing the specified resource.
*
* @param  int  $id
* @return \Illuminate\Http\Response
*/
public function edit($id)
{
$user = User::findOrFail($id);
$roles = Role::all();
$userRole = $user->getRoleNames();


return view('users.edituser',compact('user','roles','userRole'));
}
/**
* Update the specified resource in storage.
*
* @param  \Illuminate\Http\Request  $request
* @param  int  $id
* @return \Illuminate\Http\Response
*/
public function update(Request $request, $id)
{
$validated=$request->all();


    $user = User::findOrFail($id);
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->Status = $validated['Status'];
    $user->save();
      $user->syncRoles($validated['roles']);
        session()->flash('edit_user');
    return redirect()->route('users.index');
}
/**
* Remove the specified resource from storage.
*
* @param  int  $id
* @return \Illuminate\Http\Response
*/
public function destroy(Request $request,$id)
{
$user=User::findOrFail($id);
$user->delete();
session()->flash('delete');
return redirect()->route('users.index');

}
}