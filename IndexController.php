<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort');
        $query = Student::query();
        
        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }
        if ($sort === 'asc' || $sort === 'desc') {
            $query->orderBy('grade', $sort);
        }
        $students = $query->get();
        if ($request->ajax()) {
            return response()->json([
                'students' => $students
            ]);
        }

        return view('student.index', compact('students'));
    }
}
