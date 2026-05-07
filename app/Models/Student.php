<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Menentukan kolom yang dapat diisi secara massal [cite: 174]
    protected $fillable = ['name', 'email', 'password'];
}