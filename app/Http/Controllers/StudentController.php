<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class StudentController extends Controller
{
    // Bài tập 4: Hiển thị danh sách sinh viên kèm các môn học đã đăng ký
    public function index(): View
    {
        // Dùng with('courses') để Eager Loading, tránh N+1 query
        $students = Student::with('courses')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('students.index', compact('students'));
    }
}

