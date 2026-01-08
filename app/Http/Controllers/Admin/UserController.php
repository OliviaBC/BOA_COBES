<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request){
        $query = User::with(['secretaria','unidade']);
        if($request->filled('secretaria_id')) $query->where('secretaria_id',$request->secretaria_id);
        $users = $query->paginate(20);
        return view('admin.users', compact('users'));
    }
    public function update(Request $request, User $user){
        $user->update($request->only(['name','email','rf','telefone','secretaria_id','unidade_id']));
        if($request->filled('role')){ $user->syncRoles([$request->role]); }
        return back()->with('success','Usuário atualizado');
    }
    public function destroy(User $user){
        $user->delete();
        return back()->with('success','Usuário excluído');
    }
}
