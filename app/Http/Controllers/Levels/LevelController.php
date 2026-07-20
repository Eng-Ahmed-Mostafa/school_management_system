<?php

namespace App\Http\Controllers\Levels;

use App\Http\Controllers\Controller;
use App\Http\Requests\LevelRequest;
use App\Models\Level;
use App\Models\Grade;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $levels = Level::paginate(10);
        $grades = Grade::all();
        return view('levels.index', compact('levels', 'grades'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(LevelRequest $request)
    {
        try {
            $validated = $request->validated();

            foreach ($validated['level'] as $levelData) {
                if (Level::where('level_name->ar', $levelData['name_ar'])->orWhere('level_name->en', $levelData['name_en'])->exists() && Level::where('grade_id', $levelData['grade_id'])->exists()) {
                    flash()->error(__('level.level_exists'), ['title' => __('public.error')]);
                    return redirect()->back()->withInput();
                }

                $level = new Level;
                $level->level_name = json_encode([
                    'ar' => $levelData['name_ar'],
                    'en' => $levelData['name_en'],
                ]);
                $level->grade_id = $levelData['grade_id'];
                $level->save();
            }

            flash()->success(__('public.added'), ['title' => __('public.success')]);

            return redirect()->route('levels.index');
        } catch (\Exception $e) {
            flash()->error($e->getMessage(), ['title' => __('public.error')]);

            return redirect()->back()->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LevelRequest $request, string $id)
    {
        try {
            $level = Level::findOrFail($id);

            $validated = $request->validated();

            if (Level::where('id', '!=', $id)
                ->where(function ($query) use ($validated) {
                    $query->where('level_name->ar', $validated['name_ar'])
                        ->orWhere('level_name->en', $validated['name_en'])
                        ->where('grade_id', $validated['grade_id']);
                })->exists()) {
                throw new \Exception(__('level.level_exists'));
            }

            $level->level_name = json_encode([
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ]);
            $level->grade_id = $request->grade_id;
            $level->save();

            flash()->success(__('public.updated'), ['title' => __('public.success')]);

            return redirect()->route('levels.index');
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
            $level = Level::findOrFail($id);

            $level->delete();

            flash()->success(__('public.deleted'), ['title' => __('public.success')]);

            return redirect()->route('levels.index');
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
        $grades = Grade::all();
        $levels = Level::where('level_name->ar', 'like', "%$search%")
            ->orWhere('level_name->en', 'like', "%$search%")
            ->orderBy($orderBy, $orderDirection)
            ->paginate(10);

        return view('levels.index', compact('levels', 'grades'));
    }

    public function deleteAllSelected(Request $request)
    {
        try {
            $selectedItems = $request->input('selected_items', []);

            if (empty($selectedItems)) {
                flash()->error(__('public.no_items_selected'), ['title' => __('public.error')]);
                return redirect()->back();
            }

            Level::whereIn('id', $selectedItems)->delete();

            flash()->success(__('public.deleted'), ['title' => __('public.success')]);

            return redirect()->route('levels.index');
        } catch (\Exception $e) {
            flash()->error($e->getMessage(), ['title' => __('public.error')]);

            return redirect()->back();
        }
    }

}
