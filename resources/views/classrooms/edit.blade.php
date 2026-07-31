<div class="modal fade" id="editClassroom{{ $classroom->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{ __('classroom.edit_classroom') }}</h1>
            </div>
            <form action="{{ route('classrooms.update', $classroom->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="name_en" class="form-label">{{ __('classroom.classroom_name_en') }}</label>
                                <input type="text" class="form-control"
                                    value="{{ $classroom->getTranslation('classroom_name', 'en') }}" id="name_en"
                                    name="name_en" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="name_ar" class="form-label">{{ __('classroom.classroom_name_ar') }}</label>
                                <input type="text" class="form-control"
                                    value="{{ $classroom->getTranslation('classroom_name', 'ar') }}" id="name_ar"
                                    name="name_ar">
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div>
                                <label for="status" class="form-label">{{ __('classroom.status') }}</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="" selected disabled>{{ __('classroom.select_status') }}
                                    </option>
                                    <option value="active" {{ $classroom->status == 'active' ? 'selected' : '' }}>
                                        {{ __('public.active') }}</option>
                                    <option value="inactive" {{ $classroom->status == 'inactive' ? 'selected' : '' }}>
                                        {{ __('public.inactive') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="grade_id" class="form-label">{{ __('classroom.grade_name') }}</label>
                                <select class="form-select" id="grade_id_{{ $classroom->id }}" name="grade_id"
                                    required>
                                    <option value="" selected disabled>{{ __('classroom.select_grade') }}
                                    </option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}"
                                            {{ $classroom->grade_id == $grade->id ? 'selected' : '' }}>
                                            {{ $grade->getNameTranslate() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- select level --}}
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="level_id_{{ $classroom->id }}"
                                    class="form-label">{{ __('classroom.level_name') }}</label>
                                <select class="form-select" id="level_id_{{ $classroom->id }}" name="level_id"
                                    required>

                                </select>
                            </div>
                        </div>

                        {{-- select teachers --}}
                        <div class="col-md-12 mb-3">
                            <div>
                                <label for="teachers" class="form-label">{{ __('classroom.teachers') }}</label>
                                <select class="form-select" id="teachers" name="teachers[]" multiple required>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}"
                                            {{ $classroom->teachers->contains($teacher->id) ? 'selected' : '' }}>
                                            {{ $teacher->getNameTranslate() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('public.close') }}</button>
                    <button type="submit" class="btn btn-success">{{ __('public.add') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {

        const gradeSelect = document.getElementById('grade_id_{{ $classroom->id }}');
        const levelSelect = document.getElementById('level_id_{{ $classroom->id }}');

        function loadLevels(gradeId) {

            fetch(`/grades/${gradeId}/levels`)
                .then(response => response.json())
                .then(data => {

                    levelSelect.innerHTML =
                        '<option value="" disabled>{{ __('classroom.select_level') }}</option>';

                    data.forEach(level => {

                        let option = document.createElement("option");

                        option.value = level.id;
                        option.textContent = level.level_name;

                        if (level.id == {{ $classroom->level_id }}) {
                            option.selected = true;
                        }

                        levelSelect.appendChild(option);

                    });

                });

        }

        gradeSelect.addEventListener("change", function() {

            loadLevels(this.value);

        });

        // تحميل المستويات عند فتح الصفحة
        if (gradeSelect.value) {
            loadLevels(gradeSelect.value);
        }

    });
</script>
