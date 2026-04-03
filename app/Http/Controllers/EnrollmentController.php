<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        // Lấy danh sách sinh viên kèm theo các môn đã đăng ký
        $students = Student::with('courses')->get();
        return view('enrollments.index', compact('students'));
    }

    public function createData()
    {
        // View này dùng để thêm sinh viên và môn học cho nhanh
        return view('enrollments.create_data');
    }

    public function storeStudent(Request $request)
    {
        $request->validate(['name' => 'required']);
        Student::create($request->all());
        return redirect()->route('enrollments.create_data')->with('success', 'Thêm sinh viên thành công!');
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'credits' => 'required|integer|min:1'
        ]);
        Course::create($request->all());
        return redirect()->route('enrollments.create_data')->with('success', 'Thêm môn học thành công!');
    }

    public function createEnrollment()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollments.create', compact('students', 'courses'));
    }

    public function storeEnrollment(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'course_id' => 'required'
        ]);

        $student = Student::findOrFail($request->student_id);
        $course = Course::findOrFail($request->course_id);

        // Quy tắc 1: Không cho đăng ký trùng
        $isEnrolled = Enrollment::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->exists();
        if ($isEnrolled) {
            return back()->with('error', 'Sinh viên đã đăng ký môn học này!');
        }

        // Quy tắc 2: Giới hạn tối đa 18 tín chỉ
        $currentCredits = $student->courses->sum('credits');
        if ($currentCredits + $course->credits > 18) {
            return back()->with('error', 'Vượt quá 18 tín chỉ! (Hiện tại: ' . $currentCredits . ' tín chỉ)');
        }

        // Lưu đăng ký
        Enrollment::create($request->all());
        return redirect()->route('enrollments.index')->with('success', 'Đăng ký môn học thành công!');
    }
}
