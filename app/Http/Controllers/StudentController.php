<?php

namespace App\Http\Controllers;

use App\Models\Student; // Memanggil model Student [cite: 184]
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Mengambil semua data dan mengirim ke view [cite: 187, 191, 207]
    public function index()
    {
        $students = Student::all(); 
        return view('students.index', compact('students'));
    }

    // Menampilkan form pendaftaran [cite: 193, 208]
    public function create()
    {
        return view('students.create');
    }

    // Menyimpan data ke database [cite: 199, 202, 209]
    public function store(Request $request)
    {
        Student::create($request->all());
        return redirect()->route('students.index');
    }
}