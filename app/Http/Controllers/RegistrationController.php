<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function create(){
        return view("registration");
    }

    //kontrola údajů (ne zapsaní usera do db)
    public function processRegisterForm(Request $request){
        $validatedData = $request->validate([
            "first_name"=>["required"],
            "surname"=>["required"],
            "email"=>["required", "email","unique:users,email"],
            "phone_number"=>["required"],
            "personal_id"=>["required","min:9"],
            "password"=>["required", "min:8", "confirmed"]],
        [
        // FIRST NAME
        "first_name.required" => "First name is required.",

        // SURNAME
        "surname.required" => "Surname is required.",

        // EMAIL
        "email.required" => "Email is required.",
        "email.email"    => "Please enter a valid email address.",

        // PHONE
        "phone_number.required" => "Phone number is required.",

        // PERSONAL ID
        "personal_id.required" => "Personal ID is required.",
        "personal_id.min"      => "Personal ID must have at least 9 characters.",

        // PASSWORD
        "password.required"   => "Password is required.",
        "password.min"        => "The password must be at least 8 characters long.",
        "password.confirmed"  => "Passwords do not match.",
        ]);

        //zapsání usera do db
        $user = User::create([
            "first_name"=>$validatedData["first_name"],
            "surname"=>$validatedData["surname"],
            "email"=>$validatedData["email"],
            "phone_number"=>$validatedData["phone_number"],
            "personal_id"=>$validatedData["personal_id"],
            "password"=>Hash::make($validatedData["password"])
        ]);

        return redirect('/login')->with('success', 'Successfull registration! Now you can log in.');
    }
}
