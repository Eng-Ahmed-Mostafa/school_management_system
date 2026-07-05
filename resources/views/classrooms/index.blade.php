<x-app-layout>
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="page-title p-1">
            {{ __('classroom.list_classrooms') }}
        </h2>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addClassroom">
                {{ __('classroom.add_classroom') }}
            </button>
        </div>
    </div>

    @include('classrooms.create')

    <div class="p-1 mt-3">

        <form method="GET" action="{{ route('classrooms.search') }}" class="mb-4 d-flex align-items-center">
            @csrf

            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('public.search') }}"
                class="form-control me-2">

            <select name="order_by" class="form-select me-2">
                <option>{{ __('public.sort_by') }}</option>

                <option value="classroom_name->ar" {{ request('order_by') == 'classroom_name->ar' ? 'selected' : '' }}>
                    {{ __('public.name_ar') }}
                </option>

                <option value="classroom_name->en" {{ request('order_by') == 'classroom_name->en' ? 'selected' : '' }}>
                    {{ __('public.name_en') }}
                </option>

                <option value="created_at" {{ request('order_by') == 'created_at' ? 'selected' : '' }}>
                    {{ __('public.created_at') }}
                </option>
            </select>

            <select name="order_direction" class="form-select me-2">
                <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>
                    {{ __('public.ascending') }}
                </option>

                <option value="desc" {{ request('order_direction') == 'desc' ? 'selected' : '' }}>
                    {{ __('public.descending') }}
                </option>
            </select>

            <button type="submit" class="btn btn-primary">
                {{ __('public.submit') }}
            </button>
        </form>

        @foreach ($grades as $grade)
            @php
                $tableId = 'table-' . $grade->id;
                $formId = 'deleteSelectedForm-' . $grade->id;
            @endphp

            <form id="{{ $formId }}" action="{{ route('classrooms.deleteAllSelected') }}" method="POST">
                @csrf
                @method('DELETE')
            </form>

            <div class="accordion accordion-flush" id="accordionFlushExample">

                <div class="accordion-item">

                    <h2 class="accordion-header justify-content-between">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#flush-collapse{{ $grade->id }}" aria-expanded="false">

                            {{ $grade->getNameTranslate() }}

                        </button>

                    </h2>

                    <div id="flush-collapse{{ $grade->id }}" class="accordion-collapse collapse"
                        data-bs-parent="#accordionFlushExample">

                        @if ($grade->classrooms->isEmpty())
                            <p class="text-center mt-3">{{ __('public.no_data_found') }}</p>
                        @else
                            <div class="d-flex justify-content-end mt-4 mb-2">
                                <button type="submit" class="btn btn-danger" form="{{ $formId }}"
                                    onclick="return confirm('{{ __('public.delete_confirm') }}')">

                                    {{ __('public.delete_all') }}

                                </button>

                            </div>
                            <table id="{{ $tableId }}" class="table">

                                <thead>

                                    <tr>

                                        <th>
                                            <input type="checkbox" onclick="toggleSelectAll('{{ $tableId }}', this)">
                                        </th>

                                        <th>#</th>

                                        <th>{{ __('classroom.classroom_name') }}</th>

                                        <th>{{ __('classroom.level_name') }}</th>

                                        <th>{{ __('classroom.status') }}</th>

                                        <th>{{ __('public.actions') }}</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach ($grade->classrooms as $classroom)
                                        <tr>

                                            <td>

                                                <input type="checkbox" name="selected_items[]" value="{{ $classroom->id }}"
                                                    form="{{ $formId }}">

                                            </td>

                                            <td>{{ $loop->iteration }}</td>

                                            <td>{{ $classroom->getNameTranslate() }}</td>

                                            <td>{{ $classroom->level->getNameTranslate() }}</td>

                                            <td>{{ $classroom->status }}</td>

                                            <td class="d-flex gap-2">

                                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                                    data-bs-target="#editClassroom{{ $classroom->id }}">

                                                    {{ __('public.edit') }}

                                                </button>

                                                <form action="{{ route('classrooms.destroy', $classroom->id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger"
                                                        onclick="return confirm('{{ __('public.delete_confirm') }}')">

                                                        {{ __('public.delete') }}

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                        @include('classrooms.edit', ['classroom' => $classroom])
                                    @endforeach

                                </tbody>

                            </table>
                        @endif

                    </div>

                </div>

            </div>
        @endforeach

    </div>

    @push('scripts')
        <script src="{{ asset('assets/js/selectAll.js') }}"></script>
    @endpush

</x-app-layout>
