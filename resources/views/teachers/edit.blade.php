<x-app-layout>


@push('styles')
    <style>
        .teacher-create-page {
            padding: 28px 0;
        }

        .teacher-form-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .teacher-form-header {
            padding: 24px 28px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .teacher-form-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #eff6ff;
            color: #1a56db;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .teacher-form-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #111827;
        }

        .teacher-form-header p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #6b7280;
        }

        .teacher-form-body {
            padding: 28px;
        }

        .teacher-form-footer {
            padding: 18px 28px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .teacher-form-body .form-label {
            color: #374151;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .teacher-form-body .form-control,
        .teacher-form-body .form-select {
            min-height: 44px;
            border-color: #d1d5db;
            border-radius: 8px;
            padding: 9px 13px;
            font-size: 14px;
            transition: all .2s ease;
        }

        .teacher-form-body .form-control:focus,
        .teacher-form-body .form-select:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26, 86, 219, .10);
        }

        .teacher-form-body textarea {
            min-height: 100px;
            resize: vertical;
        }

        .teacher-form-footer .btn {
            min-width: 120px;
            min-height: 42px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        @media (max-width: 767px) {
            .teacher-create-page {
                padding: 16px 0;
            }

            .teacher-form-header,
            .teacher-form-body,
            .teacher-form-footer {
                padding: 20px;
            }

            .teacher-form-header {
                align-items: flex-start;
            }

            .teacher-form-footer {
                flex-direction: column-reverse;
            }

            .teacher-form-footer .btn {
                width: 100%;
            }
        }
    </style>
@endpush


{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="mb-1 fw-bold">
            {{ __('teacher.edit_teacher') }}
        </h2>
    </div>

    <a href="{{ route('teachers.index') }}"
        class="btn btn-outline-secondary">

        <i class="fa-solid fa-arrow-left me-2"></i>

        {{ __('public.back') }}

    </a>

</div>



{{-- Form Card --}}
<div class="teacher-form-card">

    {{-- Card Header --}}
    <div class="teacher-form-header">

        <div class="teacher-form-icon">
            <i class="fa-solid fa-user-edit"></i>
        </div>

        <div>
            <h3>
                {{ __('teacher.teacher_info') }}
            </h3>

            <p>
                {{ __('teacher.teacher_info_description') }}
            </p>
        </div>

    </div>


    {{-- Form --}}
    <form action="{{ route('teachers.update', $teacher->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="teacher-form-body">

            @include('teachers.form')

        </div>


        {{-- Footer --}}
        <div class="teacher-form-footer">

            <a href="{{ route('teachers.index') }}"
                class="btn btn-outline-secondary">

                {{ __('public.cancel') }}

            </a>

            <button type="submit"
                class="btn btn-primary">

                <i class="fa-solid fa-save me-2"></i>

                {{ __('teacher.edit_teacher') }}

            </button>

        </div>

    </form>

</div>


</x-app-layout>
