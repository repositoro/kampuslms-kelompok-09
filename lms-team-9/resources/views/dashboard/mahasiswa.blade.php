<x-layout title="Dashboard Mahasiswa">
    <x-page-header title="Dashboard" subtitle="Ringkasan mata kuliah dan tenggat akademik Anda.">
        <x-slot:actions>
            <a class="button button--primary" href="{{ route('calendar.index') }}">Buka kalender</a>
        </x-slot:actions>
    </x-page-header>
    <div class="stats-grid dashboard-stats">
        <x-card>
            <p class="stat-label">Mata kuliah diikuti</p>
            <p class="stat-value">{{ $courses->total() }}</p>
            <p class="stat-note">Terdaftar saat ini</p>
        </x-card>
        <x-card>
            <p class="stat-label">Tugas mendatang</p>
            <p class="stat-value">{{ $upcomingAssignments->count() }}</p>
            <p class="stat-note">Menunggu tenggat</p>
        </x-card>
    </div>
    <div class="dashboard-grid">
        <x-card title="Mata kuliah saya">
            @forelse ($courses as $course)
                <div class="list-row">
                    <div>
                        <span class="course-code">{{ $course->code }}</span>
                        <h3>{{ $course->name }}</h3>
                        <p class="muted">Dosen: {{ $course->lecturer?->name ?? '—' }}</p>
                    </div>
                    <a class="button button--secondary button--small" href="{{ route('courses.show', $course) }}">Buka kelas</a>
                </div>
            @empty
                <x-empty-state title="Belum terdaftar di mata kuliah" />
            @endforelse
            {{ $courses->links('vendor.pagination.simple') }}
        </x-card>
        <x-card title="Tugas mendekati tenggat">
            @forelse ($upcomingAssignments as $assignment)
                @php($remaining = now()->diff($assignment->due_at))
                @php($submission = $assignment->submissions->first())
                <article class="deadline-card">
                    <div class="deadline-main">
                        <span class="course-code">{{ $assignment->course->code }}</span>
                        <p class="deadline-title">{{ $assignment->title }}</p>
                        <p class="muted">{{ $assignment->course->name }}</p>
                    </div>
                    <div class="deadline-meta">
                        <span class="deadline-time">{{ $assignment->due_at->translatedFormat('d M, H:i') }}</span>
                        <span class="deadline-status {{ $submission ? ($submission->is_late ? 'is-late' : 'is-submitted') : 'is-pending' }}">
                            {{ !$submission ? 'Sisa '.$remaining->days.' hari '.$remaining->h.' jam' : ($submission->is_late ? 'Terkumpul terlambat' : 'Terkumpul tepat waktu') }}
                        </span>
                    </div>
                    <a class="deadline-link" href="{{ route('mahasiswa.assignments.show', $assignment) }}" aria-label="Lihat {{ $assignment->title }}">Lihat tugas</a>
                </article>
            @empty
                <x-empty-state title="Tidak ada tugas aktif mendatang" />
            @endforelse
        </x-card>
    </div>
</x-layout>