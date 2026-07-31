{{-- show teacher details --}}
<x-app-layout>
    <div class="teacher-details-header">
        <div>
            <h2 class="mb-1 fw-bold">
                <i class="fa-solid fa-user"></i>
                {{ __('teacher.teacher_details') }}
            </h2>

            <p>
                {{ __('teacher.teacher_details_description') }}
            </p>
        </div>

    </div>
    <div class="teacher-details-body">
        <div class="teacher-details-item">
            <span class="teacher-details-label">{{ __('teacher.teacher_name') }}:</span>
            <span class="teacher-details-value">{{ $teacher->getNameTranslate() }}</span>
        </div>

        <div class="teacher-details-item">
            <span class="teacher-details-label">{{ __('teacher.email') }}:</span>
            <span class="teacher-details-value">{{ $teacher->email }}</span>
        </div>

        <div class="teacher-details-item">
            <span class="teacher-details-label">{{ __('teacher.joining_date') }}:</span>
            <span class="teacher-details-value">{{ $teacher->joining_date }}</span>
        </div>

        <div class="teacher-details-item">
            <span class="teacher-details-label">{{ __('teacher.address') }}:</span>
            <span class="teacher-details-value">{{ $teacher->address }}</span>
        </div>

        <div class="teacher-details-item">
            <span class="teacher-details-label">{{ __('teacher.specialization') }}:</span>
            <span class="teacher-details-value">{{ $teacher->specialization->getNameTranslate() }}</span>
        </div>

        <div class="teacher-details-item">
            <span class="teacher-details-label">{{ __('teacher.gender') }}:</span>
            <span class="teacher-details-value">{{ $teacher->gender->getNameTranslate() }}</span>
        </div>

        <div class="teacher-details-item">
            <span class="teacher-details-label">{{ __('teacher.classrooms') }}:</span>
            <span class="teacher-details-value">
                @if ($classrooms->isEmpty())
                    {{ __('public.no_data_found') }}
                @else
                    <ul>
                        @foreach ($classrooms as $classroom)
                            <li>{{ $classroom->getNameTranslate() }}</li>
                        @endforeach
                    </ul>
                @endif
            </span>
        </div>
    </div>
</x-app-layout>
