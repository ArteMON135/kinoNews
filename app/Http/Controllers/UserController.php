<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function userList()
    {
        return User::all();
    }

    public function userСreate(Request $request)
    {
        return User::create($request->all());
    }
}
