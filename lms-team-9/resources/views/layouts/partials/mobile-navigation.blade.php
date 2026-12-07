<a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
    <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/></svg>
    <span>Dashboard</span>
</a>
<a class="nav-link {{ request()->routeIs('courses.*', 'dosen.courses.*') ? 'is-active' : '' }}" href="{{ route('courses.index') }}" @if(request()->routeIs('courses.*', 'dosen.courses.*')) aria-current="page" @endif>
    <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3.5 8 8.5-4.5L20.5 8 12 12.5 3.5 8Z"/><path d="M6.5 10v4.75c3.5 2.5 7.5 2.5 11 0V10M20.5 8v6"/></svg>
    <span>Mata kuliah</span>
</a>
<a class="nav-link {{ request()->routeIs('tasks.*', 'mahasiswa.assignments.*', 'dosen.assignments.*') ? 'is-active' : '' }}" href="{{ route('tasks.index') }}" @if(request()->routeIs('tasks.*', 'mahasiswa.assignments.*', 'dosen.assignments.*')) aria-current="page" @endif>
    <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5h6M8.5 10h7M8.5 14h7M8.5 18h4"/></svg>
    <span>Tugas</span>
</a>
<a class="nav-link {{ request()->routeIs('mahasiswa.grades.*') ? 'is-active' : '' }}" href="{{ route('mahasiswa.grades.index') }}" @if(request()->routeIs('mahasiswa.grades.*')) aria-current="page" @endif>
    <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 20.5h14M7.5 17V11M12 17V5M16.5 17V8"/></svg>
    <span>Nilai</span>
</a>
