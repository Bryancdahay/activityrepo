<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Hasfactory;
use App\Models\Student;
use Illuminate\Http\Request;


class Student extends Model
{
    Use Hasfactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];
}
