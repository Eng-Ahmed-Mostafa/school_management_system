<?php

namespace App\Livewire\Parent;

use App\Models\Blood;
use App\Models\MyParent;
use App\Models\Nationalitie;
use App\Models\Religion;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithFileUploads, WithPagination;

    // modes
    public $displayMode = 1;

    public $updateMode = false;

    public $step = 1;

    public $parentId;

    public $parentUpdate;

    public $search = '';

    public $orderBy = 'created_at';

    public $orderDirection = 'desc';

    // properties for the component
    public $religions;

    public $blood_types;

    public $nationalities;

    public $parentShow;

    public $selectedParents = [];

    // fields for parent information
    public $email;

    public $password;

    public $password_confirmation;

    public $father_name_en;

    public $father_name_ar;

    public $father_national_id;

    public $father_national_id_file;

    public $father_passport_id;

    public $father_passport_id_file;

    public $father_phone;

    public $father_job;

    public $father_nationality_id;

    public $father_blood_type_id;

    public $father_religion_id;

    public $father_address;

    public $mother_name_en;

    public $mother_name_ar;

    public $mother_national_id;

    public $mother_national_id_file;

    public $mother_passport_id;

    public $mother_passport_id_file;

    public $mother_phone;

    public $mother_job;

    public $mother_nationality_id;

    public $mother_blood_type_id;

    public $mother_religion_id;

    public $mother_address;

    public function mount()
    {
        $this->loadDropdwon();
    }

    public function loadDropdwon()
    {
        $this->nationalities = Nationalitie::all();
        $this->blood_types = Blood::all();
        $this->religions = Religion::all();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules());
    }

    public function render()
    {
        $myParents = MyParent::query()
            ->when($this->search, function ($query) {
                $query->where('father_name->en', 'like', "%{$this->search}%")
                    ->orWhere('father_name->ar', 'like', "%{$this->search}%")
                    ->orWhere('mother_name->en', 'like', "%{$this->search}%")
                    ->orWhere('mother_name->ar', 'like', "%{$this->search}%");
            })
            ->orderBy($this->orderBy, $this->orderDirection)
            ->paginate(10);

        return view('livewire.parent.index', compact('myParents'));
    }

    public function nextStep()
    {
        $this->validate($this->stepForm());

        if ($this->step < 4) {
            $this->step++;
        }
    }

    public function previousStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function uploadFile($file, $path, $column = null)
    {
        if (! $file instanceof TemporaryUploadedFile) {
            return $this->updateMode
                ? $this->parentUpdate->$column
                : null;
        }

        if ($this->updateMode && $this->parentUpdate->$column) {
            Storage::disk('public')->delete($this->parentUpdate->$column);
        }

        return $file->store($path, 'public');
    }

    public function parentData()
    {
        $fatherPassportIdFilePath = $this->uploadFile($this->father_passport_id_file, 'parents/father_passport_ids', 'father_passport_id_file');
        $motherPassportIdFilePath = $this->uploadFile($this->mother_passport_id_file, 'parents/mother_passport_ids', 'mother_passport_id_file');
        $fatherNationalIdFilePath = $this->uploadFile($this->father_national_id_file, 'parents/father_national_ids', 'father_national_id_file');
        $motherNationalIdFilePath = $this->uploadFile($this->mother_national_id_file, 'parents/mother_national_ids', 'mother_national_id_file');

        $data = [
            'email' => $this->email,
            'father_name' => [
                'en' => $this->father_name_en,
                'ar' => $this->father_name_ar,
            ],
            'father_national_id' => $this->father_national_id,
            'father_nationality_id' => $this->father_nationality_id,
            'father_national_id_file' => $fatherNationalIdFilePath,
            'father_passport_id' => $this->father_passport_id,
            'father_passport_id_file' => $fatherPassportIdFilePath,
            'father_phone' => $this->father_phone,
            'father_job' => $this->father_job,
            'father_blood_type_id' => $this->father_blood_type_id,
            'father_religion_id' => $this->father_religion_id,
            'father_address' => $this->father_address,
            'mother_name' => [
                'en' => $this->mother_name_en,
                'ar' => $this->mother_name_ar,
            ],
            'mother_national_id' => $this->mother_national_id,
            'mother_national_id_file' => $motherNationalIdFilePath,
            'mother_passport_id' => $this->mother_passport_id,
            'mother_passport_id_file' => $motherPassportIdFilePath,
            'mother_phone' => $this->mother_phone,
            'mother_job' => $this->mother_job,
            'mother_nationality_id' => $this->mother_nationality_id,
            'mother_blood_type_id' => $this->mother_blood_type_id,
            'mother_religion_id' => $this->mother_religion_id,
            'mother_address' => $this->mother_address,
        ];
        if (! $this->updateMode || ! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        return $data;
    }

    public function submitForm()
    {
        $this->validate($this->rules());
        $parentData = $this->parentData();

        $parent = MyParent::create($parentData);
        $this->resetForm();
        $this->displayMode = 1;
        // Optionally, you can redirect to a success page or show a success message
        session()->flash('success', 'Parent information submitted successfully!');
    }

    public function submitFormUpdate()
    {
        $this->validate($this->rules());

        $this->parentUpdate = MyParent::findOrFail($this->parentId);

        $parentData = $this->parentData();

        $this->parentUpdate->update($parentData);

        $this->resetForm();
        $this->displayMode = 1;
        session()->flash('success', 'Parent information updated successfully!');
    }

    public function stepForm()
    {
        $required = $this->updateMode ? 'nullable' : 'required';

        return match ($this->step) {
            1 => [
                'email' => ['required', 'email', Rule::unique('my_parents', 'email')->ignore($this->parentId)],
                'password' => "$required|min:8|confirmed",
            ],
            2 => [
                'father_name_en' => 'required|string|max:255',
                'father_name_ar' => 'required|string|max:255',
                'father_national_id' => 'required|string|max:20',
                'father_passport_id' => 'nullable|string|max:20',
                'father_phone' => 'required|string|max:15',
                'father_job' => 'nullable|string|max:255',
                'father_nationality_id' => 'required|exists:nationalities,id',
                'father_blood_type_id' => 'required|exists:bloods,id',
                'father_passport_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'father_national_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'father_religion_id' => 'required|exists:religions,id',
                'father_address' => 'nullable|string|max:255',
            ],
            3 => [
                'mother_name_en' => 'required|string|max:255',
                'mother_name_ar' => 'required|string|max:255',
                'mother_national_id' => 'required|string|max:20',
                'mother_passport_id' => 'nullable|string|max:20',
                'mother_passport_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'mother_national_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'mother_phone' => 'required|string|max:15',
                'mother_job' => 'nullable|string|max:255',
                'mother_nationality_id' => 'required|exists:nationalities,id',
                'mother_blood_type_id' => 'required|exists:bloods,id',
                'mother_religion_id' => 'required|exists:religions,id',
                'mother_address' => 'nullable|string|max:255',
            ],
            default => [],
        };
    }

    public function rules()
    {
        return [
            'email' => ['required', 'email', Rule::unique('my_parents', 'email')->ignore($this->parentId)],
            'password' => ($this->updateMode ? 'nullable' : 'required').'|min:8|confirmed',
            'father_name_en' => 'required|string|max:255',
            'father_name_ar' => 'required|string|max:255',
            'father_national_id' => 'required|string|max:20',
            'father_passport_id' => 'nullable|string|max:20',
            'father_phone' => 'required|string|max:15',
            'father_job' => 'nullable|string|max:255',
            'father_nationality_id' => 'required|exists:nationalities,id',
            'father_blood_type_id' => 'required|exists:bloods,id',
            'father_passport_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'father_national_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'father_religion_id' => 'required|exists:religions,id',
            'father_address' => 'nullable|string|max:255',
            'mother_name_en' => 'required|string|max:255',
            'mother_name_ar' => 'required|string|max:255',
            'mother_national_id' => 'required|string|max:20',
            'mother_passport_id' => 'nullable|string|max:20',
            'mother_passport_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'mother_national_id_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'mother_phone' => 'required|string|max:15',
            'mother_job' => 'nullable|string|max:255',
            'mother_nationality_id' => 'required|exists:nationalities,id',
            'mother_blood_type_id' => 'required|exists:bloods,id',
            'mother_religion_id' => 'required|exists:religions,id',
            'mother_address' => 'nullable|string|max:255',
        ];
    }

    public function create()
    {
        $this->resetForm();
        $this->displayMode = 2;
        $this->updateMode = false;
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->displayMode = 2;
        $this->updateMode = true;
        $parent = MyParent::findOrFail($id);
        $this->parentId = $id;
        $this->email = $parent->email;
        $this->father_name_en = $parent->father_name['en'] ?? null;
        $this->father_name_ar = $parent->father_name['ar'] ?? null;
        $this->father_national_id = $parent->father_national_id;
        $this->father_passport_id = $parent->father_passport_id;
        $this->father_phone = $parent->father_phone;
        $this->father_job = $parent->father_job;
        $this->father_nationality_id = $parent->father_nationality_id;
        $this->father_blood_type_id = $parent->father_blood_type_id;
        $this->father_religion_id = $parent->father_religion_id;
        $this->father_address = $parent->father_address;
        $this->mother_name_en = $parent->mother_name['en'] ?? null;
        $this->mother_name_ar = $parent->mother_name['ar'] ?? null;
        $this->mother_national_id = $parent->mother_national_id;
        $this->mother_passport_id = $parent->mother_passport_id;
        $this->mother_phone = $parent->mother_phone;
        $this->mother_job = $parent->mother_job;
        $this->mother_nationality_id = $parent->mother_nationality_id;
        $this->mother_blood_type_id = $parent->mother_blood_type_id;
        $this->mother_religion_id = $parent->mother_religion_id;
        $this->mother_address = $parent->mother_address;
    }

    public function show($id)
    {
        $this->parentShow = MyParent::findOrFail($id);
        $this->displayMode = 3;
    }

    public function delete($id)
    {
        $parent = MyParent::findOrFail($id);

        Storage::disk('public')->delete([
            $parent->father_passport_id_file,
            $parent->father_national_id_file,
            $parent->mother_passport_id_file,
            $parent->mother_national_id_file,
        ]);

        $parent->delete();
        session()->flash('success', 'Parent information deleted successfully!');
    }

    public function deleteSelected()
    {
        MyParent::whereIn('id', $this->selectedParents)->each(function ($parent) {
            Storage::disk('public')->delete([
                $parent->father_passport_id_file,
                $parent->father_national_id_file,
                $parent->mother_passport_id_file,
                $parent->mother_national_id_file,
            ]);
            $parent->delete();
        });
        $this->selectedParents = [];
        session()->flash('success', 'Selected parents deleted successfully!');
    }

    public function list()
    {
        $this->resetForm();
        $this->displayMode = 1;
    }

    public function resetForm()
    {
        $this->resetExcept([
            'religions',
            'blood_types',
            'nationalities',
        ]);
        $this->step = 1;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedOrderBy()
    {
        $this->resetPage();
    }

    public function updatedOrderDirection()
    {
        $this->resetPage();
    }
}
