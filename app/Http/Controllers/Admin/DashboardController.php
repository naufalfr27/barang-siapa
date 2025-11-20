<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::all();
        
        return view("admin.dashboard", compact("users"));
    }

    public function destroyUser(User $user)
    {
        if($user->id == auth()->id()) {
            return redirect()->route('admin.dashboard')->with("error","Error, anda tidak bisa menghapus akun ADMIN");
        }

        $user->delete();

        return redirect()->route("admin.dashboard")->with("success","User berhasil dihapus");
    }

}
