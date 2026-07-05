<div class="modal fade" id="editGrade{{ $grade->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{ __('grade.edit_grade') }}</h1>
            </div>
            <form action="{{ route('grades.update', $grade->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="name_en" class="form-label">{{ __('grade.stage_name_en') }}</label>
                                <input type="text" class="form-control" value="{{ $grade->getTranslation('name', 'en') }}" id="name_en" name="name_en" required>
                            </div>
                            @error('name_en')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="name_ar" class="form-label">{{ __('grade.stage_name_ar') }}</label>
                                <input type="text" class="form-control" value="{{ $grade->getTranslation('name', 'ar') }}" id="name_ar" name="name_ar">
                            </div>
                            @error('name_ar')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">{{ __('grade.grade_note') }}</label>
                        <textarea class="form-control" id="notes" name="notes">{{ $grade->notes }}</textarea>
                    </div>
                    @error('notes')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('public.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('public.update') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
