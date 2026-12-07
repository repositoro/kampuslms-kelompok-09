<x-layout title="Mata kuliah">
    <x-page-header title="Mata kuliah" subtitle="Kelas yang terhubung dengan akun Anda.">
        <x-slot:actions>
            @can('create', App\Models\Course::class)
                <a class="button button--primary" href="{{ route('courses.create') }}">Tambah mata kuliah</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <form class="course-filter" action="{{ route('courses.index') }}" method="GET">
        <label class="sr-only" for="course-search">Cari mata kuliah</label>
        <input class="form-control" id="course-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau kode mata kuliah">
        <label class="sr-only" for="course-status">Status mata kuliah</label>
        <select class="form-control" id="course-status" name="status">
            <option value="">Semua status</option>
            @foreach (['active' => 'Aktif', 'draft' => 'Draf', 'archived' => 'Diarsipkan'] as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <label class="sr-only" for="course-semester">Semester</label>
        <select class="form-control" id="course-semester" disabled aria-describedby="semester-filter-note">
            <option>Data semester belum tersedia</option>
        </select>
        <button class="button button--secondary" type="submit">Cari</button>
    </form>
    <p class="muted" id="semester-filter-note">Informasi semester belum dicatat pada data mata kuliah.</p>

    <div class="course-grid">
        @forelse ($courses as $course)
            @php
                $publishedAssignments = (int) $course->published_assignments_count;
                $submittedAssignments = (int) ($course->submitted_assignments_count ?? 0);
                $progress = $publishedAssignments > 0
                    ? (int) round($submittedAssignments / $publishedAssignments * 100)
                    : 0;
            @endphp
            <x-card class="course-card">
                <span class="course-code">{{ $course->code }}</span>
                <h2><a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></h2>
                <p class="muted">{{ $course->description ?: 'Belum ada deskripsi.' }}</p>
                <div class="course-progress">
                    <div class="status-row">
                        <x-badge :variant="$course->status === 'active' ? 'success' : 'neutral'">
                            {{ ['draft' => 'Draf', 'active' => 'Aktif', 'archived' => 'Diarsipkan'][$course->status] ?? $course->status }}
                        </x-badge>
                        <span class="muted">{{ $course->sks }} SKS</span>
                    </div>
                    <p class="muted">Dosen: {{ $course->lecturer?->name ?? 'Belum ditentukan' }}</p>
                    @if (auth()->user()->role === 'mahasiswa')
                        <div>
                            <div class="status-row">
                                <span class="muted">Tugas terkumpul</span>
                                <span class="muted">{{ $submittedAssignments }}/{{ $publishedAssignments }}</span>
                            </div>
                            <div class="progress-track" role="progressbar" aria-label="Progres pengumpulan tugas" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                                <span style="width: {{ $progress }}%"></span>
                            </div>
                        </div>
                    @else
                        <p class="muted">{{ $publishedAssignments }} tugas · {{ $course->students_count }} peserta</p>
                    @endif
                </div>
                <div class="cluster">
                    <a class="button button--secondary button--small" href="{{ route('courses.show', $course) }}">Lihat kelas</a>
                    @can('update', $course)
                        <a class="button button--secondary button--small" href="{{ route('courses.edit', $course) }}">Ubah</a>
                    @endcan
                </div>
            </x-card>
        @empty
            <x-empty-state title="Belum ada mata kuliah" description="Coba ubah pencarian atau filter, atau cek kembali nanti." />
        @endforelse
    </div>
    {{ $courses->links('vendor.pagination.simple') }}
</x-layout>
