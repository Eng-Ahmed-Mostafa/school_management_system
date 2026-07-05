<div class="modal fade" id="editLevel{{ $level->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{ __('level.edit_level') }}</h1>
            </div>
            <form action="{{ route('levels.update', $level->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    <div class="items-container">

                        {{-- First Row --}}
                        <div class="row level-item border rounded p-3 mb-3" id="level-field-0">

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    {{ __('level.level_name_en') }}
                                </label>

                                <input type="text" class="form-control" value="{{ $level->getTranslation('level_name', 'en') }}" name="name_en" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    {{ __('level.level_name_ar') }}
                                </label>

                                <input type="text" class="form-control" value="{{ $level->getTranslation('level_name', 'ar') }}" name="name_ar">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">
                                    {{ __('level.grade_name') }}
                                </label>

                                <select name="grade_id" class="form-select" required>

                                    <option value="" selected disabled>
                                        {{ __('level.select_grade') }}
                                    </option>

                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}" {{ $level->grade_id == $grade->id ? 'selected' : '' }}>
                                            {{ $grade->getNameTranslate() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-1 d-flex align-items-end mb-3">
                                <button type="button" class="btn btn-danger remove-level">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>

                        </div>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ __('public.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('public.update') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
