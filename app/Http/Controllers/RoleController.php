<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\rolesRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class RoleController extends Controller
{



public function index(Request $request)
{
$roles = Role::orderBy('id','DESC')->paginate(5);
return view('roles.roles',compact('roles'));
}

public function create()
{
$permission = Permission::all();
return view('roles.create',compact('permission'));
}

public function store(rolesRequest $request)
{
    $validated = $request->validated();

    $role = Role::create([
        'name' => $validated['role_name'],
    ]);

    $role->syncPermissions($validated['roles']);


    
    $user = auth()->user();

    session()->flash('add_role');

    return redirect()->route('roles.index');
}

public function show($id)
{
$role = Role::findOrFail($id);
$rolepermissions=$role->permissions;
return view('roles.showroles',compact('role','rolepermissions'));
}

public function edit($id)
{
$role = Role::findOrFail($id);
    $permissions = Permission::all();
    $rolePermissions = $role->permissions->pluck('name')->toArray();

    return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));

}

public function update(Request $request, $id)
{
   $role = Role::findOrFail($id);
      $role->name = $request->role_name;
    $role->save();
       $role->syncPermissions($request->roles);
session()->flash('update');
    return redirect()->route('roles.index');
}

public function destroy($id)
{
$roles=Role::findOrFail($id);
$roles->delete();
session()->flash('delete_role');
return redirect()->route('roles.index');
}
}