<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Inertia\Inertia;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();

        return Inertia::render('Teacher/Index', [
            'teachers' => $teachers
        ]);
    }
}