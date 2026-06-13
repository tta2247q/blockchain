<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diploma;
use App\Services\BlockchainService;

class DiplomaController extends Controller
{

    public function index()
    {
        $diplomas = Diploma::all();
        return view('dashboard', compact('diplomas'));
    }

    public function create()
    {
        return view('add_diploma');
    }

    public function store(Request $request)
    {

        $data = [
            "student_name" => $request->student_name,
            "student_id" => $request->student_id,
            "degree" => $request->degree,
            "issue_date" => $request->issue_date
        ];

        $blockchain = new BlockchainService();

        $hash = $blockchain->createBlock($data);

        Diploma::create([
            "student_name" => $request->student_name,
            "student_id" => $request->student_id,
            "degree" => $request->degree,
            "issue_date" => $request->issue_date,
            "hash" => $hash
        ]);

        return redirect('/');
    }

    public function getLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // Handle login logic here
    }

    public function getRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'agree' => 'accepted'
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        return redirect('/login')->with('success', 'Account created successfully! Please login.');
    }

    public function search(Request $request)
    {

        $diploma = Diploma::where(
            'student_id',
            $request->student_id
        )->first();

        return view('search', compact('diploma'));
    }
}
