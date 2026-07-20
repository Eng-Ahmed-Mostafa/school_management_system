<div class="d-flex justify-content-between align-items-center">
    <h2 class="page-title p-1">
        {{ __('parent.list_parents') }}
    </h2>
    <div class="d-flex gap-2">
        <button class="btn btn-danger" onclick="return confirm('{{ __('public.delete_confirm') }}')"
            wire:click="deleteSelected()">
            {{ __('public.delete_all') }}
        </button>
        <button class="btn btn-success" wire:click="create()">
            {{ __('public.create') }}
        </button>
    </div>
</div>

<div class="p-1 mt-3">
    {{-- search and sort functionality  --}}


    <div class="d-flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('public.search') }}"
            class="form-control me-2" wire:model.live="search">
        <select name="order_by" class="form-select me-2" wire:model.live="orderBy">
            <option>{{ __('public.sort_by') }}</option>
            <option value="parent_name->ar" {{ request('order_by') == 'parent_name->ar' ? 'selected' : '' }}>
                {{ __('public.name_ar') }}
            </option>
            <option value="parent_name->en" {{ request('order_by') == 'parent_name->en' ? 'selected' : '' }}>
                {{ __('public.name_en') }}
            </option>
            <option value="created_at" {{ request('order_by') == 'created_at' ? 'selected' : '' }}>
                {{ __('public.created_at') }}</option>
        </select>
        {{-- sort name or date --}}
        <select name="order_direction" class="form-select me-2" wire:model.live="orderDirection">
            <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>
                {{ __('public.ascending') }}
            </option>
            <option value="desc" {{ request('order_direction') == 'desc' ? 'selected' : '' }}>
                {{ __('public.descending') }}
            </option>
        </select>
    </div>

    <div class="table-responsive">
        <table id="table-0" class="table">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">
                        <input type="checkbox" id="selectAll" onclick="toggleSelectAll(0,this)">
                    </th>
                    <th class="py-2 px-4 border-b">#</th>
                    <th class="py-2 px-4 border-b">{{ __('parent.father_name') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('parent.father_national_id') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('parent.father_phone') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('parent.mother_name') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('parent.mother_national_id') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('parent.mother_phone') }}</th>
                    <th class="py-2 px-4 border-b">{{ __('public.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($myParents as $parent)
                    <tr>
                        <td class="py-2 px-4 border-b">
                            <input type="checkbox" class="selectItem"
                                wire:model="selectedParents" value="{{ $parent->id }}">
                        </td>
                        <td class="py-2 px-4 border-b">{{ $loop->iteration }}</td>
                        <td class="py-2 px-4 border-b">{{ $parent->getFatherNameTranslate() }}</td>
                        <td class="py-2 px-4 border-b">{{ $parent->father_national_id }}</td>
                        <td class="py-2 px-4 border-b">{{ $parent->father_phone }}</td>
                        <td class="py-2 px-4 border-b">{{ $parent->getMotherNameTranslate() }}</td>
                        <td class="py-2 px-4 border-b">{{ $parent->mother_national_id }}</td>
                        <td class="py-2 px-4 border-b">{{ $parent->mother_phone }}</td>
                        <td class="py-2 px-4 border-b">
                            <div class="d-flex gap-2">
                                <button class="btn btn-success" wire:click="edit({{ $parent->id }})">
                                    {{ __('public.edit') }}
                                </button>
                                <button class="btn btn-primary" wire:click="show({{ $parent->id }})">
                                    {{ __('public.show') }}
                                </button>
                                <button class="btn btn-danger" wire:click="delete({{ $parent->id }})"
                                    onclick="return confirm('{{ __('public.delete_confirm') }}')">
                                    {{ __('public.delete') }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $myParents->links() }}

    <script src="{{ asset('assets/js/selectAll.js') }}"></script>
</div>
