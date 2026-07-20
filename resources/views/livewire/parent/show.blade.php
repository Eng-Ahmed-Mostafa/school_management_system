<div class="py-12">
    <div class="bg-white overflow-hidden p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h3 class="text-lg font-semibold mb-2">{{ __('parent.account_details') }}</h3>
                <p><strong>{{ __('parent.email') }}:</strong> {{ $parentShow->email }}</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">{{ __('parent.father_details') }}</h3>
                <p><strong>{{ __('parent.father_name') }}:</strong> {{ $parentShow->getFatherNameTranslate() }}</p>
                <p><strong>{{ __('parent.father_national_id') }}:</strong> {{ $parentShow->father_national_id }}</p>
                <p><strong>{{ __('parent.father_passport_id') }}:</strong> {{ $parentShow->father_passport_id }}</p>
                <div class="row">
                    <div class="col-6">
                        father national id file
                        <img width="200" height="200"
                            src="{{ asset('storage/' . $parentShow->father_national_id_file) }}" alt="">
                    </div>
                    <div class="col-6">
                        father passport id file
                        <img width="200" height="200"
                            src="{{ asset('storage/' . $parentShow->father_passport_id_file) }}" alt="">
                    </div>
                </div>
                <p><strong>{{ __('parent.father_phone') }}:</strong> {{ $parentShow->father_phone }}</p>
                <p><strong>{{ __('parent.father_job') }}:</strong> {{ $parentShow->father_job }}</p>
                <p><strong>{{ __('parent.father_nationality_id') }}:</strong>
                    {{ $parentShow->nationality->getNameTranslate() }}</p>
                <p><strong>{{ __('parent.father_blood_type_id') }}:</strong>
                    {{ $parentShow->bloodType->name }}</p>
                <p><strong>{{ __('parent.father_religion_id') }}:</strong> {{ $parentShow->religion->getNameTranslate() }}
                </p>
                <p><strong>{{ __('parent.father_address') }}:</strong> {{ $parentShow->father_address }}</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-2">{{ __('parent.mother_details') }}</h3>
                <p><strong>{{ __('parent.mother_name') }}:</strong> {{ $parentShow->getMotherNameTranslate() }}</p>
                <p><strong>{{ __('parent.mother_national_id') }}:</strong> {{ $parentShow->mother_national_id }}
                </p>
                <p><strong>{{ __('parent.mother_passport_id') }}:</strong> {{ $parentShow->mother_passport_id }}</p>
                <div class="row">
                    <div class="col-6">
                        mother national id file
                        <img width="200" height="200"
                            src="{{ asset('storage/' . $parentShow->mother_national_id_file) }}" alt="">
                    </div>
                    <div class="col-6">
                        mother passport id file
                        <img width="200" height="200"
                            src="{{ asset('storage/' . $parentShow->mother_passport_id_file) }}" alt="">
                    </div>
                </div>
                <p><strong>{{ __('parent.mother_phone') }}:</strong> {{ $parentShow->mother_phone }}</p>
                <p><strong>{{ __('parent.mother_job') }}:</strong> {{ $parentShow->mother_job }}</p>
                <p><strong>{{ __('parent.mother_nationality_id') }}:</strong>
                    {{ $parentShow->nationality->getNameTranslate() }}</p>
                <p><strong>{{ __('parent.mother_blood_type_id') }}:</strong>
                    {{ $parentShow->bloodType->name }}</p>
                <p><strong>{{ __('parent.mother_religion_id') }}:</strong> {{ $parentShow->religion->getNameTranslate() }}
                </p>
                <p><strong>{{ __('parent.mother_address') }}:</strong> {{ $parentShow->mother_address }}</p>
            </div>
        </div>
    </div>
</div>
