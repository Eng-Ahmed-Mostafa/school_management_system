<div class="{{ $step === 1 ? 'active' : '' }} pane wiz-card" id="pane1">
    <div class="wiz-head">
        <div class="wiz-head-icon" style="background:#eff6ff;"><i class="ti ti-lock" style="color:#1a56db;"
                aria-hidden="true"></i></div>
        <div>
            @if ($updateMode)
                <h3>{{ __('parent.account_update') }}</h3>
            @else
                <h3>{{ __('parent.account_creation') }}</h3>
            @endif
            <p>{{ __('parent.account_creation_description') }}</p>
        </div>
    </div>
    <div class="wiz-body">
        <div class="form-grid">
            <div class="form-group full">
                <label>{{ __('parent.email') }}</label>
                <input type="email" id="email" placeholder="parent@example.com" wire:model.live="email" />
                @error('email')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.password') }}</label>
                <div class="pass-wrap">
                    <input type="password"  id="password" placeholder="Min. 8 characters" wire:model.live="password" />
                    <button class="eye" onclick="togglePass('password',this)"
                        aria-label="Toggle password visibility">
                        <i class="ti ti-eye" aria-hidden="true"></i>
                    </button>
                </div>
                @error('password')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label>{{ __('parent.confirm_password') }}</label>
                <div class="pass-wrap">
                    <input type="password" id="confirmPassword" placeholder="Repeat password" wire:model.live="password_confirmation" />
                    <button class="eye" onclick="togglePass('confirmPassword',this)"
                        aria-label="Toggle confirm password visibility">
                        <i class="ti ti-eye" aria-hidden="true"></i>
                    </button>
                </div>
                @error('confirmPassword')
                    <span class="alert alert-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
    <div class="wiz-footer">
        <span class="wiz-footer-left">Step 1 of 4</span>
        <button class="btn-next" wire:click="nextStep()">{{ __('parent.next') }} <i class="ti ti-arrow-right"
                aria-hidden="true"></i></button>
    </div>
</div>
