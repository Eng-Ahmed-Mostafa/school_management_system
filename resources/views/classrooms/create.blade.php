<div class="modal fade" id="addClassroom" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{ __('classroom.add_classroom') }}</h1>
            </div>
            <form action="{{ route('classrooms.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="name_en" class="form-label">{{ __('classroom.classroom_name_en') }}</label>
                                <input type="text" class="form-control" id="name_en" name="name_en" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="name_ar" class="form-label">{{ __('classroom.classroom_name_ar') }}</label>
                                <input type="text" class="form-control" id="name_ar" name="name_ar">
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div>
                                <label for="status" class="form-label">{{ __('classroom.status') }}</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="" selected disabled>{{ __('classroom.select_status') }}</option>
                                    <option value="active">{{ __('public.active') }}</option>
                                    <option value="inactive">{{ __('public.inactive') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="grade_id" class="form-label">{{ __('classroom.grade_name') }}</label>
                                <select class="form-select" id="grade_id" name="grade_id" required>
                                    <option value="" selected disabled>{{ __('classroom.select_grade') }}</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}">{{ $grade->getNameTranslate() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- select level --}}
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="level_id" class="form-label">{{ __('classroom.level_name') }}</label>
                                <select class="form-select" id="level_id" name="level_id" required>

                                </select>
                            </div>
                        </div>

                        {{-- select teachers --}}
                        <div class="col-md-12 mb-3">
                            <div>
                                <label for="teachers" class="form-label">{{ __('classroom.teachers') }}</label>
                                <select class="form-select" id="teachers" name="teachers[]" multiple required>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->getNameTranslate() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('public.close') }}</button>
                    <button type="submit" class="btn btn-success">{{ __('public.add') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    // Get the grade select element
    const gradeSelect = document.getElementById('grade_id');
    // Get the level select element
    const levelSelect = document.getElementById('level_id');

    // Add an event listener to the grade select element
    gradeSelect.addEventListener('change', function() {
        // Get the selected grade ID
        const selectedGradeId = this.value;

        // Make an AJAX request to get the levels for the selected grade
        fetch(`/grades/${selectedGradeId}/levels`)
            .then(response => response.json())
            .then(data => {
                // Clear the level select options
                levelSelect.innerHTML = '<option value="" selected disabled>{{ __('classroom.select_level') }}</option>';

                // Populate the level select with the new options
                data.forEach(level => {
                    const option = document.createElement('option');
                    option.value = level.id;
                    option.textContent = level.level_name;
                    levelSelect.appendChild(option);
                });

                console.log(data);
            })
            .catch(error => console.error('Error fetching levels:', error));
    });
</script>
