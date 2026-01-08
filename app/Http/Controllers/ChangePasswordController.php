<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChangePasswordController extends Controller
{
    public function change_password(Request $request)
    {
        $this->authorize('change-password');

        $request->validate([
            'current_password' => 'current_password',
            'new_password' => 'required|confirmed'
        ]);

        $user = User::find(auth()->id());
        $user->password = $request->input('new_password');
        $user->save();

        return redirect()->back()->with('success', 'Senha alterada com sucesso!');
    }
}
