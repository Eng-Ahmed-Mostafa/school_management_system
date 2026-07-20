<div class="{{ $step === 4 ? 'active' : '' }} pane wiz-card" id="pane4">
    <div class="wiz-head">
        <div class="wiz-head-icon" style="background:#f0fdf4;"><i class="ti ti-clipboard-check" style="color:#16a34a;"
                aria-hidden="true"></i></div>
        <div>
            <h2>{{ __('parent.review') }}</h2>
            <p>{{ __('parent.review_description') }}</p>
        </div>
    </div>
    <div class="wiz-body" id="reviewBody"></div>
    <div class="wiz-footer">
        <button class="btn-back" wire:click="previousStep()"><i class="ti ti-arrow-left" aria-hidden="true"></i>
            {{ __('parent.back') }}</button>
        <span class="wiz-footer-left">Step 4 of 4</span>
        @if($updateMode)
            <button class="btn-submit" wire:click="submitFormUpdate()"><i class="ti ti-check" aria-hidden="true"></i> {{ __('public.update') }}</button>
        @else
            <button class="btn-submit" wire:click="submitForm()"><i class="ti ti-check" aria-hidden="true"></i> {{ __('public.submit') }}</button>
        @endif
    </div>
</div>
