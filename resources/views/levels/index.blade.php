<x-app-layout>
    {{-- change all style to bootstrap 5 --}}
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="page-title p-1">
            {{ __('level.list_levels') }}
        </h2>
        <div class="d-flex gap-2">
            <form id="deleteSelectedForm" action="{{ route('levels.deleteAllSelected') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('public.delete_confirm') }}')" form="deleteSelectedForm">
                    {{ __('public.delete_all') }}
                </button>
            </form>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addLevel">
                {{ __('level.add_level') }}
            </button>
        </div>
    </div>

    @include('levels.create')

    <div class="p-1 mt-3">
        {{-- search and sort functionality  --}}
        <form method="GET" action="{{ route('levels.search') }}" class="mb-4 d-flex align-items-center">
            @csrf

            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('public.search') }}"
                class="form-control me-2">
            <select name="order_by" class="form-select me-2">
                <option>{{ __('public.sort_by') }}</option>
                <option value="level_name->ar" {{ request('order_by') == 'level_name->ar' ? 'selected' : '' }}>
                    {{ __('public.name_ar') }}
                </option>
                <option value="level_name->en" {{ request('order_by') == 'level_name->en' ? 'selected' : '' }}>
                    {{ __('public.name_en') }}
                </option>
                <option value="created_at" {{ request('order_by') == 'created_at' ? 'selected' : '' }}>
                    {{ __('public.created_at') }}</option>
            </select>
            {{-- sort name or date --}}
            <select name="order_direction" class="form-select me-2">
                <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>
                    {{ __('public.ascending') }}
                </option>
                <option value="desc" {{ request('order_direction') == 'desc' ? 'selected' : '' }}>
                    {{ __('public.descending') }}
                </option>
            </select>
            <button type="submit" class="btn btn-primary">{{ __('public.submit') }}</button>
        </form>

        <table id="table-0" class="table">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">
                        <input type="checkbox" id="selectAll" onclick="toggleSelectAll(0,this)">
                    </th>
                    <th class="py-2 px-4 border-b">#</th>
                    <th class="py-2 px-4 border-b">{{ __('level.level_name') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('level.grade_name') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('public.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($levels as $level)
                    <tr>
                        <td class="py-2 px-4 border-b">
                            <input type="checkbox" name="selected_items[]" value="{{ $level->id }}" form="deleteSelectedForm">
                        </td>
                        <td class="py-2 px-4 border-b">{{ $loop->iteration }}</td>
                        <td class="py-2 px-4 border-b">{{ $level->getNameTranslate() }}</td>
                        <td class="py-2 px-4 border-b">{{ $level->grade->getNameTranslate() }}</td>
                        <td class="py-2 px-4 border-b d-flex gap-2">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#editLevel{{ $level->id }}">
                                {{ __('public.edit') }}
                            </button>
                            <form action="{{ route('levels.destroy', $level->id) }}" method="POST"
                                class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('{{ __('public.delete_confirm') }}')">{{ __('public.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                    @include('levels.edit', ['level' => $level])
                @endforeach
            </tbody>
        </table>

        {{ $levels->links('pagination::bootstrap-5') }}
    </div>


    @push('scripts')
        <script src="{{ asset('assets/js/selectAll.js') }}"></script>
    @endpush
</x-app-layout>
