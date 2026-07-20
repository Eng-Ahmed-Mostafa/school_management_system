<div class="{{ $step === 2 ? 'active' : '' }} pane wiz-card" id="pane2">
    <div class="wiz-head">
        <div class="wiz-head-icon" style="background:#eff6ff;"><i class="ti ti-user" style="color:#1a56db;"
                aria-hidden="true"></i></div>
        <div>
            <h2>{{ __('parent.father_information') }}</h2>
            <p>{{ __('parent.father_information_description') }}</p>
        </div>
    </div>
    <div class="wiz-body">
        <div class="form-grid">
            <div class="form-group">
                <label>{{ __('parent.father_name_en') }}</label>
                <input type="text" id="father_name" placeholder="e.g. Ahmed Mohamed Ali" wire:model.live="father_name_en" />
                @error('father_name_en')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_name_ar') }}</label>
                <input type="text" id="father_name_ar" placeholder="e.g. أحمد محمد علي" wire:model.live="father_name_ar" />
                @error('father_name_ar')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_national_id') }}</label>
                <input type="text" id="father_national_id" placeholder="14-digit national ID"
                    wire:model.live="father_national_id" />
                @error('father_national_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_passport_id') }}</label>
                <input type="text" id="father_passport_id" placeholder="Passport number (optional)"
                    wire:model.live="father_passport_id" />
                @error('father_passport_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_national_id_file') }}</label>
                <input type="file" id="father_national_id_file" wire:model="father_national_id_file" />
                @error('father_national_id_file')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_passport_id_file') }}</label>
                <input type="file" id="father_passport_id_file" wire:model="father_passport_id_file" />
                @error('father_passport_id_file')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_phone') }}</label>
                <input type="tel" id="father_phone" placeholder="+20 1XX XXX XXXX" wire:model.live="father_phone" />
                @error('father_phone')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_job') }}</label>
                <input type="text" id="father_job" placeholder="e.g. Engineer" wire:model.live="father_job" />
                @error('father_job')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="section-divider">{{ __('parent.demographic_information') }}</div>

        <div class="form-grid">
            <div class="form-group">
                <label>{{ __('parent.father_nationality_id') }}</label>
                <select id="nationality_id" wire:model.live="father_nationality_id">
                    <option value="">Select nationality</option>
                    @foreach ($nationalities as $nationality)
                        <option value="{{ $nationality->id }}">{{ $nationality->getNameTranslate() }}</option>
                    @endforeach
                </select>
                @error('nationality_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_blood_type_id') }}</label>
                <select id="blood_type_id" wire:model.live="father_blood_type_id">
                    <option value="">Select blood type</option>
                    @foreach ($blood_types as $blood_type)
                        <option value="{{ $blood_type->id }}">{{ $blood_type->name }}</option>
                    @endforeach
                </select>
                @error('blood_type_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.father_religion_id') }}</label>
                <select id="religion_id" wire:model.live="father_religion_id">
                    <option value="">Select religion</option>
                    @foreach ($religions as $religion)
                        <option value="{{ $religion->id }}">{{ $religion->getNameTranslate() }}</option>
                    @endforeach
                </select>
                @error('religion_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group full">
                <label>{{ __('parent.father_address') }}</label>
                <input type="text" id="father_address" placeholder="Street, city, district…"
                    wire:model.live="father_address" />
                @error('father_address')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
    <div class="wiz-footer">
        <button class="btn-back" wire:click="previousStep()"><i class="ti ti-arrow-left" aria-hidden="true"></i>
            {{ __('parent.back') }}</button>
        <span class="wiz-footer-left">Step 2 of 4</span>
        <button class="btn-next" wire:click="nextStep()">{{ __('parent.next') }} <i class="ti ti-arrow-right"
                aria-hidden="true"></i></button>
    </div>
</div>
