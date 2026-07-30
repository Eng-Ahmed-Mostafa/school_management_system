<nav class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="bi bi-grid-3x3-gap-fill text-white"></i></div>
        <span>EduNexus</span>
    </div>
    <div class="sidebar-section">
        <div class="sidebar-label">Main Menu</div>
        <a href="{{ LaravelLocalization::localizeUrl('/dashboard') }}" class="sidebar-link active"><i
                class="bi bi-grid-1x2-fill"></i> {{ __('message.dashboard') }} <i
                class="bi bi-chevron-right arrow"></i></a>
        {{-- Grade  --}}
        <div class="accordion" id="sidebarAccordion">
            <div class="accordion-item">

                <button class="accordion-button collapsed sidebar-link" type="button" data-bs-toggle="collapse"
                    data-bs-target="#gradesMenu">

                    <i class="bi bi-person-lines-fill"></i>
                    <span>{{ __('grade.grades') }}</span>

                </button>

                <div id="gradesMenu" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">

                    <ul>
                        <li>
                            <a href="{{ route('grades.index') }}">
                                {{ __('grade.list_grades') }}
                            </a>
                        </li>
                    </ul>

                </div>

            </div>
        </div>
        {{-- Level  --}}
        <div class="accordion" id="sidebarAccordion">
            <div class="accordion-item">

                <button class="accordion-button collapsed sidebar-link" type="button" data-bs-toggle="collapse"
                    data-bs-target="#levelsMenu">

                    <i class="bi bi-person-lines-fill"></i>
                    <span>{{ __('level.levels') }}</span>

                </button>

                <div id="levelsMenu" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">

                    <ul>
                        <li>
                            <a href="{{ route('levels.index') }}">
                                {{ __('level.list_levels') }}
                            </a>
                        </li>
                    </ul>

                </div>

            </div>
        </div>
        {{-- Classroom  --}}
        <div class="accordion" id="sidebarAccordion">
            <div class="accordion-item">

                <button class="accordion-button collapsed sidebar-link" type="button" data-bs-toggle="collapse"
                    data-bs-target="#classroomsMenu">

                    <i class="bi bi-person-lines-fill"></i>
                    <span>{{ __('classroom.classrooms') }}</span>

                </button>

                <div id="classroomsMenu" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">

                    <ul>
                        <li>
                            <a href="{{ route('classrooms.index') }}">
                                {{ __('classroom.list_classrooms') }}
                            </a>
                        </li>
                    </ul>

                </div>

            </div>
        </div>
        {{-- Parent  --}}
        <div class="accordion" id="sidebarAccordion">
            <div class="accordion-item">

                <button class="accordion-button collapsed sidebar-link" type="button" data-bs-toggle="collapse"
                    data-bs-target="#parentsMenu">

                    <i class="bi bi-person-lines-fill"></i>
                    <span>{{ __('parent.my_parents') }}</span>

                </button>

                <div id="parentsMenu" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">

                    <ul>
                        <li>
                            <a href="{{ route('my-parents') }}">
                                {{ __('parent.list_my_parents') }}
                            </a>
                        </li>
                    </ul>

                </div>

            </div>
        </div>
        {{-- Teacher  --}}
        <div class="accordion" id="sidebarAccordion">
            <div class="accordion-item">

                <button class="accordion-button collapsed sidebar-link" type="button" data-bs-toggle="collapse"
                    data-bs-target="#teachersMenu">

                    <i class="bi bi-person-lines-fill"></i>
                    <span>{{ __('teacher.my_teachers') }}</span>

                </button>

                <div id="teachersMenu" class="accordion-collapse collapse" data-bs-parent="#sidebarAccordion">

                    <ul>
                        <li>
                            <a href="{{ route('teachers.index') }}">
                                {{ __('teacher.list_my_teachers') }}
                            </a>
                        </li>
                    </ul>

                </div>

            </div>
        </div>
        <a href="finance.html" class="sidebar-link"><i class="bi bi-journal-bookmark-fill"></i> Finance</a>
        <a href="parent-portal.html" class="sidebar-link"><i class="bi bi-people-fill"></i> Parent Portal</a>
        <a href="teacher-portal.html" class="sidebar-link"><i class="bi bi-person-video2"></i> Teacher Portal</a>
        <a href="student-portal.html" class="sidebar-link"><i class="bi bi-book-fill"></i> Student Portal</a>
        <a href="analytics.html" class="sidebar-link"><i class="bi bi-bar-chart-fill"></i> Analytics</a>
        <a href="admin.html" class="sidebar-link"><i class="bi bi-gear-fill"></i> Admin Settings</a>
    </div>
    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-link text-decoration-none text-danger fw-bold p-0"><i
                    class="bi bi-box-arrow-right"></i> Sign Out</button>
        </form>
        <div class="academic-badge mt-2">
            <div class="title">Academic Year</div>
            <div class="year">2023 – 2024</div>
            <div class="sub">Term 2 • Week 12</div>
        </div>
    </div>
</nav>
