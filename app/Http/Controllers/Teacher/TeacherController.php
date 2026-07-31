<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherRequest;
use App\Interface\TeacherInterface;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public $teacherInterface;

    public function __construct(TeacherInterface $teacherInterface)
    {
        $this->teacherInterface = $teacherInterface;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $teachers = $this->teacherInterface->getAllTeachers();
            return view('teachers.index', compact('teachers'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_not_found'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $specializations = $this->teacherInterface->getAllSpecialization();
            $genders = $this->teacherInterface->getAllGenders();
            return view('teachers.create', compact('specializations', 'genders'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_creation_failed'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TeacherRequest $request)
    {
        try {
            $this->teacherInterface->storeTeacher($request);
            return redirect()->route('teachers.index')->with('success', __('teacher.teacher_created_successfully'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_creation_failed'));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $teacher = $this->teacherInterface->getTeacherById($id);
            $classrooms = $teacher->classrooms()->get();
            return view('teachers.show', compact('teacher', 'classrooms'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_not_found'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $teacher = $this->teacherInterface->getTeacherById($id);
            $specializations = $this->teacherInterface->getAllSpecialization();
            $genders = $this->teacherInterface->getAllGenders();
            return view('teachers.edit', compact('teacher', 'specializations', 'genders'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_not_found'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TeacherRequest $request, string $id)
    {
        try {
            $this->teacherInterface->updateTeacher($request, $id);
            return redirect()->route('teachers.index')->with('success', __('teacher.teacher_updated_successfully'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_update_failed'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $teacher = $this->teacherInterface->getTeacherById($id);
            $this->teacherInterface->deleteTeacher($teacher);
            return redirect()->route('teachers.index')->with('success', __('teacher.teacher_deleted_successfully'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_delete_failed'));
        }
    }

    public function search(Request $request)
    {
        try {
            $teachers = $this->teacherInterface->searchTeachers(
                $request->input('search'),
                $request->input('order_by','name->en'),
                $request->input('order_direction','asc')
            );
            return view('teachers.index', compact('teachers'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('teacher.teacher_not_found'));
        }
    }
}
