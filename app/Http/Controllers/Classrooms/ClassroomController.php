<?php

namespace App\Http\Controllers\Classrooms;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClassroomRequest;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Teacher;
use Illuminate\Http\Request;

use function Pest\Laravel\json;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::with(['levels', 'classrooms'])->get();
        $teachers = Teacher::all();
        return view('classrooms.index', compact('grades', 'teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClassroomRequest $request)
    {
        try {
            $validated = $request->validated();

            if (Classroom::where(function ($query) use ($validated) {
                $query->where('classroom_name->ar', $validated['name_ar'])
                    ->orWhere('classroom_name->en', $validated['name_en']);
                })
                ->where('grade_id', $validated['grade_id'])
                ->where('level_id', $validated['level_id'])
                ->exists()) {
                throw new \Exception(__('classroom.classroom_exists'));
            }
            $classroom = new Classroom;
            $classroom->classroom_name = json_encode([
                'ar' => $request['name_ar'],
                'en' => $request['name_en'],
            ]);
            $classroom->grade_id = $request['grade_id'];
            $classroom->level_id = $request['level_id'];
            $classroom->status = $request['status'];
            $classroom->save();
            $classroom->teachers()->attach($request->input('teachers', []));
            flash()->success(__('public.added'), ['title' => __('public.success')]);
            return redirect()->route('classrooms.index');
        } catch (\Exception $e) {
            flash()->error($e->getMessage(), ['title' => __('public.error')]);
            return redirect()->back()->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClassroomRequest $request, string $id)
    {
        try {
            $validated = $request->validated();
            if (Classroom::where('id', '!=', $id)
                ->where(function ($query) use ($validated) {
                    $query->where('classroom_name->ar', $validated['name_ar'])
                        ->orWhere('classroom_name->en', $validated['name_en'])
                        ->where('grade_id', $validated['grade_id'])
                        ->where('level_id', $validated['level_id']);
                })->exists()) {
                flash()->error(__('classroom.classroom_exists'), ['title' => __('public.error')]);
                return redirect()->back()->withInput();
            }
            $classroom = Classroom::findOrFail($id);
            $classroom->classroom_name = json_encode([
                'ar' => $validated['name_ar'],
                'en' => $validated['name_en'],
            ]);
            $classroom->grade_id = $validated['grade_id'];
            $classroom->level_id = $validated['level_id'];
            $classroom->status = $validated['status'];
            $classroom->save();
            $classroom->teachers()->sync($request->input('teachers', []));

            flash()->success(__('public.updated'), ['title' => __('public.success')]);
            return redirect()->route('classrooms.index');
        } catch (\Exception $e) {
            flash()->error($e->getMessage(), ['title' => __('public.error')]);
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $classroom = Classroom::findOrFail($id);
            $classroom->teachers()->detach();
            $classroom->delete();

            flash()->success(__('public.deleted'), ['title' => __('public.success')]);
            return redirect()->route('classrooms.index');
        } catch (\Exception $e) {
            flash()->error($e->getMessage(), ['title' => __('public.error')]);
            return redirect()->back();
        }
    }

    public function deleteAllSelected(Request $request)
    {
        $classroomIds = $request->input('selected_items', []);

        if (empty($classroomIds)) {
            flash()->error(__('public.no_items_selected'), ['title' => __('public.error')]);
            return redirect()->back();
        }

        try {
            Classroom::whereIn('id', $classroomIds)->get()->each(function ($classroom) {
                $classroom->teachers()->detach();
                $classroom->delete();
            });

            flash()->success(__('public.deleted'), ['title' => __('public.success')]);
            return redirect()->route('classrooms.index');
        } catch (\Exception $e) {
            flash()->error($e->getMessage(), ['title' => __('public.error')]);
            return redirect()->back();
        }
    }

    public function search(Request $request)
    {
        $search = $request->search;
        $orderDirection = $request->order_direction ?? 'asc';
        $orderBy = $request->order_by ?? 'created_at';


        $grades = Grade::with(['levels', 'classrooms' => function ($query) use ($search, $orderBy, $orderDirection) {
            $query->where('classroom_name->ar', 'like', "%$search%")
                ->orWhere('classroom_name->en', 'like', "%$search%")
                ->orderBy($orderBy, $orderDirection);
        }])->get();

        $teachers = Teacher::all();

        return view('classrooms.index', compact('grades', 'teachers'));
    }
}
