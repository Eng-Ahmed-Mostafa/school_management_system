<?php

namespace App\Interface;

interface TeacherInterface
{
    public function getAllTeachers();

    public function getAllSpecialization();

    public function getAllGenders();

    public function storeTeacher($request);

    public function getTeacherById($id);

    public function updateTeacher($request, $id);

    public function deleteTeacher($teacher);

    public function searchTeachers(?string $string,string $order_by = 'name->en',string $order_direction = 'asc');
}
