<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //
    public $fields = [
        'name' => '',
        'email' => '',
        'password' => '',
        'password2' => '',
    ];

    public function login(Request $request) {
 
        if (Auth::id()) {
            return redirect('tasks');
        }

        $errors = [];
        $fields = $this->fields;
        if ($request->isMethod('post')) {
            $errors = $this->validateFields($request);
            if (!$errors) {
                if (Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')])) {
                    $request->session()->regenerate();        
                    return redirect('tasks');
                } else {
                    $errors[] = "Błedne dane logowania";
                }  
            }
            $fields = $this->saveInFields($request, ['email'], ['password']);
        }
        return view('login', ['errors' => $errors, 'fields' => $fields, 'type' => 'login' ]);
    }

    public function register(Request $request) {
        $errors = [];
        $fields = $this->fields;
        if ($request->isMethod('post')) {
            $errors = $this->validateFields($request, "register");
            if (!$errors) {
                $user = new User();
                $user->password = Hash::make($request->input('password'));
                $user->email = $request->input('email');
                $user->name = $request->input('name');
                $user->save();
                return redirect('/');
            }
            $fields = $this->saveInFields($request, ['email', 'password', 'password2', 'name']);
 
        }
        return view('login', ['errors' => $errors, 'fields' => $fields, 'type' => 'register']);
    }
 
    private function validateFields(Request $request, $type="login") {
        $errors = [];
        if (!$request->input('email')) {
            $errors[] = "Nie podano Emaila";
        } elseif (!filter_var($request->input('email'), FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Błędny email";
        }
        if (!$request->input('password')) {
            $errors[] = "Nie podano Hasła";
        }
        if ($type == "register") {
            if ($request->input('password') != $request->input('password2')) {
                $errors[] = "Hasła się niezgadzają";
            }   
            $checkIsUser = User::where("email", $request->input('email'))->count();
            if ($checkIsUser) {
                $errors[] = "Podany email jest już w systemie";
            } 

        }
        return $errors;
    }

    private function saveInFields(Request $request, $tab, $empty = []) {
        $fields = [];
        foreach ($tab AS $name) {
            $fields[$name] = $request->input($name);
        }
        foreach ($empty AS $name) {
            $fields[$name] = '';
        }    
        return $fields;
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }    

}
