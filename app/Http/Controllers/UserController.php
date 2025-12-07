<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    //register user
    public function register(Request $request) {
        $incomingData = $request->validate([
            "name" => ["required", "string", "max:255"],
            "email" => ["required", "string"],
            "password" => ["required", "string", "min:3"]
        ]);
        $incomingData["password"] = bcrypt($incomingData["password"]);
        $user = User::create($incomingData);
        auth()->login($user);
        return redirect("/");
    }

    public function login(Request $request){
        $credentials = $request->validate([
            "loginName" => ["required", "string" ],
            "loginPassword" => ["required", "string"]
        ]);

        if(auth()->attempt([
            "name" => $credentials["loginName"],
            "password" => $credentials["loginPassword"],
        ])) {
            $request->session()->regenerate();
            return redirect()->intended("/page1");
        }
        return redirect("/")->withErrors([
            "loginError" => "Incorrect username and password"
        ]);
    }

    public function logout(Request $request){
        auth()->logout();
        return redirect("/");
    }
}
