<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use Inertia\Inertia;

class EnrollmentsController extends Controller
{
    //
     public function index()
    {
        //
    $Enrollments = Enrollment::all();

        return Inertia::render('Enrollment/Index', [
            'Enrollment' => $Enrollments
        ]);
    }
}
