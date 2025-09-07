<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function getLogin()
    {
        return view('login');
    }

    public function postLogin(Request $request)
    {
        $rules = [
            'name' => 'required',
            'password' => 'required|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::route('login')
                ->withErrors($validator)
                ->withInput();
        }

      // Find student by username
        $student = Student::where('name', $request->name)->first();

       if ($student && Hash::check($request->password, $student->password)) {
        Auth::login($student);
        return redirect()->route('home');
        } elseif (!$student) {
            return redirect()->route('signup')->with('error', 'User not found, please sign up.');
        } else {
            return Redirect::route('login')->with('error', 'Invalid credentials');
        }
    }

            public function getSignup()
        {
            return view('signup');
        }

        public function postSignup(Request $request)
        {
           $rules = [
            'name' => 'required|unique:students,name|min:3|max:255',
            'email' => 'required|email|unique:students,email',
            'password' => 'required|min:5|max:255|confirmed',
        ];


            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return Redirect::route('signup')
                    ->withErrors($validator)
                    ->withInput();
            }

            // Create and save new student
            $student = new Student;
            $student->name = $request->name;
            $student->email = $request->email;
            $student->password = Hash::make($request->password);
            $student->save();

            // Log them in immediately after signup
            Auth::login($student);

            return redirect()->route('home')->with('success', 'Account created successfully!');
        }

}
