<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use HasFactory;
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }
    public function show(User $user)
    {
        $posts = $user->posts()->paginate(10);
        return view('users.show', compact('user', 'posts'));
    }
}
