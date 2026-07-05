<div class="modal fade" id="addLevel" tabindex="-1" aria-labelledby="addLevelLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addLevelLabel">
                    {{ __('level.add_level') }}
                </h1>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('levels.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="items-container">

                        {{-- First Row --}}
                        <div class="row level-item border rounded p-3 mb-3" id="level-field-0">

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    {{ __('level.level_name_en') }}
                                </label>

                                <input type="text" class="form-control" name="level[0][name_en]" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    {{ __('level.level_name_ar') }}
                                </label>

                                <input type="text" class="form-control" name="level[0][name_ar]">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">
                                    {{ __('level.grade_name') }}
                                </label>

                                <select name="level[0][grade_id]" class="form-select" required>

                                    <option value="" selected disabled>
                                        {{ __('level.select_grade') }}
                                    </option>

                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}">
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

                    <div class="text-center">
                        <button type="button" class="btn btn-primary" id="addLevelField">
                            <i class="fas fa-plus"></i>
                            {{ __('public.add_more') }}
                        </button>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('public.close') }}
                    </button>

                    <button type="submit" class="btn btn-success">
                        {{ __('public.add') }}
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@push('scripts')
    <script>
        let levelIndex = 1;

        document.getElementById('addLevelField').addEventListener('click', function() {

            let html = `
            <div class="row level-item border rounded p-3 mb-3" id="level-field-${levelIndex}">

                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        {{ __('level.level_name_en') }}
                    </label>

                    <input type="text"
                        class="form-control"
                        name="level[${levelIndex}][name_en]"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        {{ __('level.level_name_ar') }}
                    </label>

                    <input type="text"
                        class="form-control"
                        name="level[${levelIndex}][name_ar]">
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">
                        {{ __('level.grade_name') }}
                    </label>

                    <select name="level[${levelIndex}][grade_id]"
                        class="form-select"
                        required>

                        <option value="" selected disabled>
                            {{ __('level.select_grade') }}
                        </option>

                        @foreach ($grades as $grade)
                            <option value="{{ $grade->id }}">
                                {{ $grade->getNameTranslate() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1 d-flex align-items-end mb-3">
                    <button type="button"
                        class="btn btn-danger remove-level">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>

            </div>
        `;

            document.querySelector('.items-container').insertAdjacentHTML(
                'beforeend',
                html
            );

            levelIndex++;
        });

        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('remove-level')) {

                let allRows = document.querySelectorAll('.level-item');

                // Prevent deleting the last remaining row
                if (allRows.length === 1) {
                    alert('{{ __('level.cannot_delete_last_row') }}');
                    return;
                }

                e.target.closest('.level-item').remove();
            }
        });
    </script>
@endpush
