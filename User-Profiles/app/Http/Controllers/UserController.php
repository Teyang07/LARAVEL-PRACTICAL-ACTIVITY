<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Dummy users
        $users = [
            (object)[
                'id' => 1,
                'name' => 'Thea Tirambulo',
                'email' => 'thea@example.com',
                'bio' => 'BSIT - 3E',
                'active' => true
            ],
            (object)[
                'id' => 2,
                'name' => 'Teyang',
                'email' => 'yang@example.com',
                'bio' => null,
                'active' => false
            ],
        ];

        return view('users.index', compact('users'));
    }

    public function show($id)
    {
        // demo 
        $users = [
            (object)[
                'id' => 1,
                'name' => 'Thea Tirambulo',
                'email' => 'thea@example.com',
                'bio' => 'BSIT - 3E',
                'active' => true
            ],
            (object)[
                'id' => 2,
                'name' => 'Teyang',
                'email' => 'yang@example.com',
                'bio' => null,
                'active' => false
            ],
        ];

        $user = collect($users)->firstWhere('id', $id);

        return view('users.show', compact('user'));
    }
}
