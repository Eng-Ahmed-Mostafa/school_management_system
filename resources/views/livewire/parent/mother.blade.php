<div class="{{ $step === 3 ? 'active' : '' }} pane wiz-card" id="pane3">
    <div class="wiz-head">
        <div class="wiz-head-icon" style="background:#fce7f3;"><i class="ti ti-user" style="color:#be185d;"
                aria-hidden="true"></i></div>
        <div>
            <h2>{{ __('parent.mother_information') }}</h2>
            <p>{{ __('parent.mother_information_description') }}</p>
        </div>
    </div>
    <div class="wiz-body">
        <div class="info-banner">
            <i class="ti ti-info-circle" aria-hidden="true" style="margin-top:1px;flex-shrink:0;"></i>
            <span>{{ __('parent.mother_information_note') }}</span>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>{{ __('parent.mother_name_en') }}</label>
                <input type="text" id="mother_name_en" placeholder="e.g. Fatima Hassan" wire:model.live="mother_name_en" />
                @error('mother_name_en')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_name_ar') }}</label>
                <input type="text" id="mother_name_ar" placeholder="e.g. فاطمة حسن" wire:model.live="mother_name_ar" />
                @error('mother_name_ar')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_national_id') }}</label>
                <input type="text" id="mother_national_id" placeholder="14-digit national ID" wire:model.live="mother_national_id" />
                @error('mother_national_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_passport_id') }}</label>
                <input type="text" id="mother_passport_id" placeholder="Passport number (optional)" wire:model.live="mother_passport_id" />
                @error('mother_passport_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_national_id_file') }}</label>
                <input type="file" id="mother_national_id_file" wire:model="mother_national_id_file" />
                @error('mother_national_id_file')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_passport_id_file') }}</label>
                <input type="file" id="mother_passport_id_file" wire:model="mother_passport_id_file" />
                @error('mother_passport_id_file')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_phone') }}</label>
                <input type="tel" id="mother_phone" placeholder="+20 1XX XXX XXXX" wire:model.live="mother_phone" />
                @error('mother_phone')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_job') }}</label>
                <input type="text" id="mother_job" placeholder="e.g. Teacher" wire:model.live="mother_job" />
                @error('mother_job')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="section-divider">{{ __('parent.demographic_information') }}</div>

        <div class="form-grid">
            <div class="form-group">
                <label>{{ __('parent.mother_nationality_id') }}</label>
                <select id="mother_nationality_id" wire:model.live="mother_nationality_id">
                    <option value="">Select nationality</option>
                    @foreach ($nationalities as $nationality)
                        <option value="{{ $nationality->id }}">{{ $nationality->getNameTranslate() }}</option>
                    @endforeach
                </select>
                @error('mother_nationality_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_blood_type_id') }}</label>
                <select id="mother_blood_type_id" wire:model.live="mother_blood_type_id">
                    <option value="">Select blood type</option>
                    @foreach ($blood_types as $blood_type)
                        <option value="{{ $blood_type->id }}">{{ $blood_type->name }}</option>
                    @endforeach
                </select>
                @error('mother_blood_type_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.mother_religion_id') }}</label>
                <select id="mother_religion_id" wire:model.live="mother_religion_id">
                    <option value="">Select religion</option>
                    @foreach ($religions as $religion)
                        <option value="{{ $religion->id }}">{{ $religion->getNameTranslate() }}</option>
                    @endforeach
                </select>
                @error('mother_religion_id')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group full">
                <label>{{ __('parent.mother_address') }}</label>
                <input type="text" id="mother_address" placeholder="Leave blank if same as father's" wire:model.live="mother_address"/>
                @error('mother_address')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
    <div class="wiz-footer">
        <button class="btn-back" wire:click="previousStep()"><i class="ti ti-arrow-left" aria-hidden="true"></i>
            {{ __('parent.back') }}</button>
        <span class="wiz-footer-left">Step 3 of 4</span>
        <button class="btn-next" wire:click="nextStep()">{{ __('parent.next') }} <i class="ti ti-arrow-right"
                aria-hidden="true"></i></button>
    </div>
</div>
