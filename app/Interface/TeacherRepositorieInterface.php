<?php

namespace App\Interface;

use App\Models\Gender;
use App\Models\Specialization;
use App\Models\Teacher;

class TeacherRepositorieInterface implements TeacherInterface
{
    public function getAllTeachers()
    {
        return Teacher::paginate(10);
    }

    public function getAllSpecialization()
    {
        return Specialization::all();
    }

    public function getAllGenders()
    {
        return Gender::all();
    }

    public function storeTeacher($request)
    {
        $teacher = new Teacher;
        $teacher->name = [
            'ar' => $request->name_ar,
            'en' => $request->name_en,
        ];
        $teacher->email = $request->email;
        $teacher->password = bcrypt($request->password);
        $teacher->joining_date = $request->joining_date;
        $teacher->address = $request->address;
        $teacher->specialization_id = $request->specialization_id;
        $teacher->gender_id = $request->gender_id;
        $teacher->save();

        return $teacher;
    }

    public function getTeacherById($id)
    {
        return Teacher::findOrFail($id);
    }

    public function updateTeacher($request, $id)
    {
        $teacher = $this->getTeacherById($id);
        $teacher->name = [
            'ar' => $request->name_ar,
            'en' => $request->name_en,
        ];
        $teacher->email = $request->email;
        if ($request->filled('password')) {
            $teacher->password = bcrypt($request->password);
        }
        $teacher->joining_date = $request->joining_date;
        $teacher->address = $request->address;
        $teacher->specialization_id = $request->specialization_id;
        $teacher->gender_id = $request->gender_id;
        $teacher->save();

        return $teacher;
    }

    public function deleteTeacher($teacher)
    {
        $teacher->delete();
    }

    public function searchTeachers($string, $order_by = 'name->en', $order_direction = 'asc')
    {
        return Teacher::where('name->ar', 'like', "%{$string}%")
            ->orWhere('name->en', 'like', "%{$string}%")
            ->orWhere('email', 'like', "%{$string}%")
            ->orderBy($order_by, $order_direction)
            ->paginate(10);
    }
}
