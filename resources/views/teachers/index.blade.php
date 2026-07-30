<x-app-layout>
    {{-- changeallstyletobootstrap5 --}}
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="page-title p-1">
            {{ __('teacher.list_my_teachers') }}
        </h2>
        <a href="{{ route('teachers.create') }}" class="btn btn-success">
            {{ __('teacher.add_teacher') }}
        </a>
    </div>

    <div class="p-1 mt-3">
        {{-- search and sort functionality  --}}
        <form method="GET" action="{{ route('teachers.search') }}" class="mb-4 d-flex align-items-center">
            @csrf
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('public.search') }}"
                class="form-control me-2">
            <select name="order_by" class="form-select me-2">
                <option>{{ __('public.sort_by') }}</option>
                <option value="name->ar" {{ request('order_by') == 'name->ar' ? 'selected' : '' }}>
                    {{ __('public.name_ar') }}
                </option>
                <option value="name->en" {{ request('order_by') == 'name->en' ? 'selected' : '' }}>
                    {{ __('public.name_en') }}
                </option>
                <option value="email" {{ request('order_by') == 'email' ? 'selected' : '' }}>
                    {{ __('public.email') }}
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

        <table class="table">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">#</th>
                    <th class="py-2 px-4 border-b">{{ __('teacher.teacher_name') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('teacher.email') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('teacher.joining_date') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('teacher.address') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('teacher.specialization') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('teacher.gender') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('public.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($teachers as $teacher)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $loop->iteration }}</td>
                        <td class="py-2 px-4 border-b">{{ $teacher->getNameTranslate() }}</td>
                        <td class="py-2 px-4 border-b">{{ $teacher->email }}</td>
                        <td class="py-2 px-4 border-b">{{ $teacher->joining_date }}</td>
                        <td class="py-2 px-4 border-b">{{ $teacher->address }}</td>
                        <td class="py-2 px-4 border-b">{{ $teacher->specialization->getNameTranslate() }}</td>
                        <td class="py-2 px-4 border-b">{{ $teacher->gender->getNameTranslate() }}</td>
                        <td class="py-2 px-4 border-b">
                            <div class="d-flex gap-2">
                                <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-primary">
                                    {{ __('public.edit') }}
                                </a>
                                <a href="{{ route('teachers.show', $teacher->id) }}" class="btn btn-info">
                                    {{ __('public.view') }}
                                </a>
                                <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('{{ __('public.delete_confirm') }}')">{{ __('public.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $teachers->links('pagination::bootstrap-5') }}
    </div>

</x-app-layout>
