<nav style="display: flex; width:100%; justify-content:space-between;">
    <a href="/">
        Student Course App
    </a>

    <div>
        <a href="{{ route('students.index') }}"
           class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>

        <a href="{{ route('courses.index') }}"
           class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
    </div>
</nav>