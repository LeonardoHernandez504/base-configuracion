<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Inertia\Inertia;

class CourseController extends Controller
{
    //
     public function index()
    {
        //

        $courses = course::all();

        return Inertia::render('Course/Index', [
            'course' => $courses
        ]);
    }
}
