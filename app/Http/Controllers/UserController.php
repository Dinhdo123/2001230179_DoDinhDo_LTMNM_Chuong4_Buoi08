<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    // Bài tập 5: Hiển thị danh sách người dùng kèm thông tin Profile (One to One)
    public function index(): View
    {
        // Dùng with('profile') để Eager Loading quan hệ hasOne
        $users = User::with('profile')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('users.index', compact('users'));
    }
}

