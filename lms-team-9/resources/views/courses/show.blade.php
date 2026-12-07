<x-layout title="{{ $course->name }}">
    <a class="back-link" href="{{ route('courses.index') }}">
        <span aria-hidden="true">←</span> Kembali ke mata kuliah
    </a>
    <x-breadcrumb>
        <a href="{{ route('courses.index') }}">Mata kuliah</a>
        <span>{{ $course->code }}</span>
    </x-breadcrumb>

    <x-page-header title="{{ $course->name }}" subtitle="{{ $course->code }} · {{ $course->sks }} SKS">
        <x-slot:actions>
            @can('update', $course)
                <a class="button button--secondary" href="{{ route('courses.edit', $course) }}">Ubah mata kuliah</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <nav class="course-tabs" aria-label="Bagian mata kuliah">
        @foreach (['materials' => 'Materi', 'tasks' => 'Tugas', 'participants' => 'Peserta'] as $value => $label)
            <a class="{{ $tab === $value || ($tab === 'all' && $value === 'materials') ? 'is-active' : '' }}" href="{{ route('courses.show', ['course' => $course, 'tab' => $value]) }}" @if($tab === $value || ($tab === 'all' && $value === 'materials')) aria-current="page" @endif>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <x-card class="course-overview">
        <span class="course-code">{{ $course->code }}</span>
        <p>{{ $course->description ?: 'Belum ada deskripsi mata kuliah.' }}</p>
        <p class="muted">Dosen pengampu: {{ $course->lecturer?->name ?? 'Belum ditentukan' }}</p>
    </x-card>

    @if ($showMaterials)
        <x-card title="Materi perkuliahan">
            @can('create', [App\Models\Material::class, $course])
                <div class="cluster">
                    <a class="button button--primary button--small" href="{{ route('dosen.courses.materials.create', $course) }}">Tambah materi</a>
                </div>
            @endcan
            <div class="resource-list">
                @forelse ($materials as $material)
                    <div class="resource-row">
                        <div>
                            <span class="course-code">{{ strtoupper($material->type) }}</span>
                            <h3>{{ $material->title }}</h3>
                            <p>{{ $material->description ?: 'Materi mata kuliah' }}</p>
                        </div>
                        @if ($material->type === 'file')
                            <a class="button button--secondary button--small" href="{{ route('materials.download', $material) }}">Unduh materi</a>
                        @else
                            <a class="button button--secondary button--small" href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer">Buka materi</a>
                        @endif
                    </div>
                @empty
                    <x-empty-state title="Belum ada materi" description="Materi yang dibagikan dosen akan muncul di sini." />
                @endforelse
            </div>
            {{ $materials->links('vendor.pagination.simple') }}
        </x-card>
    @endif

    @if ($showTasks)
        <x-card title="Tugas mata kuliah">
            @can('create', [App\Models\Assignment::class, $course])
                <div class="cluster">
                    <a class="button button--primary button--small" href="{{ route('dosen.courses.assignments.create', $course) }}">Tambah tugas</a>
                </div>
            @endcan
            <div class="task-list">
                @forelse ($assignments as $assignment)
                    @php($submission = auth()->user()->role === 'mahasiswa' ? $assignment->submissions->first() : null)
                    <div class="task-row">
                        <div>
                            <span class="course-code">{{ $course->code }}</span>
                            <h3>
                                <a href="{{ auth()->user()->role === 'mahasiswa' ? route('mahasiswa.assignments.show', $assignment) : route('dosen.assignments.show', $assignment) }}">
                                    {{ $assignment->title }}
                                </a>
                            </h3>
                            <p>Tenggat {{ $assignment->due_at->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        @if (auth()->user()->role === 'mahasiswa')
                            @if ($submission?->grade)
                                <span class="status-indicator status-indicator--done">Dinilai · {{ $submission->grade->score }}/{{ $assignment->max_score }}</span>
                            @elseif ($submission)
                                <span class="status-indicator status-indicator--done">{{ $submission->is_late ? 'Terkumpul terlambat' : 'Terkumpul tepat waktu' }}</span>
                            @elseif ($assignment->due_at->isPast())
                                <span class="status-indicator status-indicator--urgent">Terlewat</span>
                            @else
                                <span class="status-indicator status-indicator--soon">Belum mengumpulkan</span>
                            @endif
                        @else
                            <a class="button button--secondary button--small" href="{{ route('dosen.assignments.show', $assignment) }}">Kelola tugas</a>
                        @endif
                    </div>
                @empty
                    <x-empty-state title="Belum ada tugas" description="Tugas untuk mata kuliah ini akan muncul di sini." />
                @endforelse
            </div>
            {{ $assignments->links('vendor.pagination.simple') }}
        </x-card>
    @endif

    @if ($showParticipants)
        @if ($canManageEnrollment)
            <div class="course-detail-grid">
                <x-card title="Daftarkan mahasiswa">
                    <form action="{{ route('courses.enrollments.store', $course) }}" method="POST" class="form-stack">
                        @csrf
                        <x-form-field name="user_id" label="Mahasiswa" :required="true">
                            <x-select id="user_id" name="user_id" required>
                                <option value="">Pilih mahasiswa</option>
                                @foreach ($availableStudents as $student)
                                    <option value="{{ $student->id }}" @selected(old('user_id') == $student->id)>{{ $student->name }} ({{ $student->email }})</option>
                                @endforeach
                            </x-select>
                        </x-form-field>
                        @error('student')<p class="field-error">{{ $message }}</p>@enderror
                        <x-button :disabled="$availableStudents->isEmpty()">Daftarkan mahasiswa</x-button>
                    </form>
                    {{ $availableStudents->links('vendor.pagination.simple') }}
                </x-card>
                <x-card title="Peserta terdaftar">
                    <div class="resource-list">
                        @forelse ($students as $student)
                            <div class="resource-row">
                                <div>
                                    <h3>{{ $student->name }}</h3>
                                    <p>{{ $student->email }}</p>
                                </div>
                                <form action="{{ route('courses.enrollments.destroy', [$course, $student]) }}" method="POST" onsubmit="return confirm('Keluarkan mahasiswa ini dari mata kuliah?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button--secondary button--small" type="submit">Keluarkan</button>
                                </form>
                            </div>
                        @empty
                            <x-empty-state title="Belum ada mahasiswa terdaftar" />
                        @endforelse
                    </div>
                    {{ $students->links('vendor.pagination.simple') }}
                </x-card>
            </div>
        @else
            <x-card title="Peserta">
                <p class="stat-value">{{ $course->students_count }}</p>
                <p class="muted">Mahasiswa terdaftar di mata kuliah ini</p>
            </x-card>
        @endif
    @endif
</x-layout>
