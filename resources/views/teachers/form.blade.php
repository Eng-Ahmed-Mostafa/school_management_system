<div class="row g-4">


    {{-- English Name --}}
    <div class="col-lg-6">
        <label for="name_en" class="form-label fw-semibold">
            {{ __('teacher.name_en') }}
        </label>

        <input type="text" id="name_en" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
            placeholder="John Doe" value="{{ old('name_en', $teacher->name['en'] ?? '') }}">

        @error('name_en')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- Arabic Name --}}
    <div class="col-lg-6">
        <label for="name_ar" class="form-label fw-semibold">
            {{ __('teacher.name_ar') }}
        </label>

        <input type="text" id="name_ar" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror"
            placeholder="أحمد محمد" value="{{ old('name_ar', $teacher->name['ar'] ?? '') }}">

        @error('name_ar')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>


    {{-- Email --}}
    <div class="col-lg-12">
        <label for="email" class="form-label fw-semibold">
            {{ __('teacher.email') }}
        </label>

        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
            placeholder="teacher@example.com" value="{{ old('email', $teacher->email ?? '') }}">

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="col-lg-6">
        <label for="password" class="form-label fw-semibold">
            {{ __('teacher.password') }} </label>
            <input type="password" id="password" name="password" autocomplete="new-password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="{{ isset($teacher) ? __('teacher.leave_blank_to_keep_current_password') : 'Min. 8 characters' }}">
        @error('password')
            <div class="invalid-feedback"> {{ $message }} </div>
            @enderror @if (isset($teacher))
                <small class="text-muted mt-1 d-block"> {{ __('teacher.leave_blank_to_keep_current_password') }} </small>
            @endif
        </div>

        {{-- Confirm Password --}}
        <div class="col-lg-6"> <label for="password_confirmation" class="form-label fw-semibold">
                {{ __('teacher.password_confirmation') }} </label> <input type="password" id="password_confirmation"
                name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror"
                placeholder="{{ isset($teacher) ? __('teacher.leave_blank_to_keep_current_password') : 'Min. 8 characters' }}">
            @error('password_confirmation')
                <div class="invalid-feedback"> {{ $message }} </div>
                @enderror @if (isset($teacher))
                    <small class="text-muted mt-1 d-block"> {{ __('teacher.leave_blank_to_keep_current_password') }} </small>
                @endif
            </div>
            {{-- Joining Date --}}
            <div class="col-lg-6"> <label for="joining_date" class="form-label fw-semibold">
                    {{ __('teacher.joining_date') }} </label> <input type="date" id="joining_date" name="joining_date"
                    class="form-control @error('joining_date') is-invalid @enderror"
                    value="{{ old('joining_date', isset($teacher) && $teacher->joining_date ? $teacher->joining_date->format('Y-m-d') : '') }}">
                @error('joining_date')
                    <div class="invalid-feedback"> {{ $message }} </div>
                @enderror
            </div>

            {{-- Address --}}
            <div class="col-lg-6">
                <label for="address" class="form-label fw-semibold">
                    {{ __('teacher.address') }}
                </label>

                <input type="text" id="address" name="address" class="form-control @error('address') is-invalid @enderror"
                    placeholder="123 Main St" value="{{ old('address', $teacher->address ?? '') }}">

                @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>


            {{-- Specialization --}}
            <div class="col-lg-6">
                <label for="specialization_id" class="form-label fw-semibold">
                    {{ __('teacher.specialization') }}
                </label>

                <select name="specialization_id" id="specialization_id"
                    class="form-select @error('specialization_id') is-invalid @enderror">
                    <option value="">
                        {{ __('teacher.select_specialization') }}
                    </option>

                    @foreach ($specializations as $specialization)
                        <option value="{{ $specialization->id }}"
                            {{ old('specialization_id', $teacher->specialization_id ?? '') == $specialization->id ? 'selected' : '' }}>
                            {{ $specialization->getNameTranslate() }}
                        </option>
                    @endforeach
                </select>

                @error('specialization_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>


            {{-- Gender --}}
            <div class="col-lg-6">
                <label for="gender_id" class="form-label fw-semibold">
                    {{ __('teacher.gender') }}
                </label>

                <select name="gender_id" id="gender_id" class="form-select @error('gender_id') is-invalid @enderror">
                    <option value="">
                        {{ __('teacher.select_gender') }}
                    </option>

                    @foreach ($genders as $gender)
                        <option value="{{ $gender->id }}"
                            {{ old('gender_id', $teacher->gender_id ?? '') == $gender->id ? 'selected' : '' }}>
                            {{ $gender->getNameTranslate() }}
                        </option>
                    @endforeach
                </select>

                @error('gender_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>


        </div>
