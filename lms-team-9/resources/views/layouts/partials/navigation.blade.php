<a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
    <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/></svg>
    <span>Dashboard</span>
</a>
<a class="nav-link {{ request()->routeIs('calendar.*') ? 'is-active' : '' }}" href="{{ route('calendar.index') }}">
    <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17"/></svg>
    <span>Kalender</span>
</a>
@if (auth()->user()->role === 'admin')
    @if (Route::has('admin.users.index'))
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}">
            <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.25"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20M16 5.5a3.25 3.25 0 0 1 0 6.25M17 14.5a5.5 5.5 0 0 1 3.5 5.25"/></svg>
            <span>Pengguna</span>
        </a>
    @endif
    @if (Route::has('courses.index'))
        <a class="nav-link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}" href="{{ route('courses.index') }}">
            <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3.5 8 8.5-4.5L20.5 8 12 12.5 3.5 8Z"/><path d="M6.5 10v4.75c3.5 2.5 7.5 2.5 11 0V10M20.5 8v6"/></svg>
            <span>Mata Kuliah</span>
        </a>
    @endif
@elseif (in_array(auth()->user()->role, ['dosen', 'mahasiswa'], true))
    @if (Route::has('courses.index'))
        <a class="nav-link {{ request()->routeIs('courses.*', 'dosen.courses.*') ? 'is-active' : '' }}" href="{{ route('courses.index') }}">
            <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3.5 8 8.5-4.5L20.5 8 12 12.5 3.5 8Z"/><path d="M6.5 10v4.75c3.5 2.5 7.5 2.5 11 0V10M20.5 8v6"/></svg>
            <span>Mata kuliah</span>
        </a>
    @endif
    @if (Route::has('tasks.index'))
        <a class="nav-link {{ request()->routeIs('tasks.*') ? 'is-active' : '' }}" href="{{ route('tasks.index') }}">
            <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5h6M8.5 10h7M8.5 14h7M8.5 18h4"/></svg>
            <span>Tugas</span>
        </a>
    @endif
    @if (auth()->user()->role === 'mahasiswa' && Route::has('mahasiswa.grades.index'))
        <a class="nav-link {{ request()->routeIs('mahasiswa.grades.*') ? 'is-active' : '' }}" href="{{ route('mahasiswa.grades.index') }}">
            <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 20.5h14M7.5 17V11M12 17V5M16.5 17V8"/></svg>
            <span>Nilai</span>
        </a>
    @endif
    @if (Route::has('notifications.index'))
        <a class="nav-link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}" href="{{ route('notifications.index') }}">
            <svg class="nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>
            <span>Notifikasi</span>
        </a>
    @endif
@endif
