<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
class PermissionController extends Controller
{
    public function index()
    {
        $peermissions = Permission::orderBy('created_at', 'DESC')->paginate(5);
        return view('permissions.list',['permissions' => $peermissions ]);
    }
    public function create()
    {
        return view('permissions.create');
    }
    public function store(Request $request)
    {
        $varidator = Validator::make($request->all(), ['name' => 'required|string|max:255|unique:permissions,name',]);
        if ($varidator->passes()) {
            Permission::create(['name' => $request->name]);

            return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
        } else {
            return redirect()->route('permissions.create')->withErrors($varidator)->withInput();
        }
    }
    public function edit($id)
    {
        $permission = Permission::findorfail($id);
      return view('permissions.edit', ['permission' => $permission]);
    }
    public function update(Request $request, $id)

    {
        $varidator = Validator::make($request->all(), ['name' => 'required|string|max:255|unique:permissions,name,'.$id,]);
        if ($varidator->passes()) {
            $permission = Permission::findorfail($id);
            $permission->name = $request->name;
            $permission->save();
            return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
        } else {
            return redirect()->route('permissions.edit', $id)->withErrors($varidator)->withInput();
        }
        
    }
    public function destroy($id)
    {
        $permission = Permission::findorfail($id);
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
         
    }
}