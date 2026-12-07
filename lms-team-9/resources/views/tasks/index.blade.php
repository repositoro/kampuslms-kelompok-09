<x-layout title="Tugas">
    <x-page-header title="Tugas" subtitle="Pantau tenggat dan progres pengumpulan tugas.">
        <x-slot:actions>
            @if (auth()->user()->role === 'mahasiswa')
                <a class="button button--secondary" href="{{ route('calendar.index') }}">Lihat kalender</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    @php
        $filters = [
            'all' => 'Semua',
            'pending' => auth()->user()->role === 'mahasiswa' ? 'Belum' : 'Perlu dinilai',
            'submitted' => 'Dikumpulkan',
            'graded' => 'Dinilai',
        ];
    @endphp

    <nav class="task-filters" aria-label="Filter tugas">
        @foreach ($filters as $value => $label)
            <a class="{{ $status === $value ? 'is-active' : '' }}" href="{{ route('tasks.index', ['status' => $value]) }}" @if($status === $value) aria-current="page" @endif>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <x-card>
        <div class="task-list">
            @forelse ($assignments as $assignment)
                @php
                    $isStudent = auth()->user()->role === 'mahasiswa';
                    $submission = $isStudent ? $assignment->submissions->first() : null;
                    $detailRoute = $isStudent ? 'mahasiswa.assignments.show' : 'dosen.assignments.show';
                    $isPastDue = $assignment->due_at->isPast();
                    $isDueSoon = !$isPastDue && $assignment->due_at->lessThanOrEqualTo(now()->addDays(3));
                @endphp
                <a class="task-row" href="{{ route($detailRoute, $assignment) }}">
                    <div>
                        <span class="course-code">{{ $assignment->course->code }}</span>
                        <h3>{{ $assignment->title }}</h3>
                        <p>{{ $assignment->course->name }} · Tenggat {{ $assignment->due_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    @if ($isStudent)
                        @if ($submission?->grade)
                            <span class="status-indicator status-indicator--done">Dinilai</span>
                        @elseif ($submission)
                            <span class="status-indicator {{ $submission->is_late ? 'status-indicator--urgent' : 'status-indicator--done' }}">
                                {{ $submission->is_late ? 'Dikumpulkan terlambat' : 'Dikumpulkan' }}
                            </span>
                        @elseif ($isPastDue)
                            <span class="status-indicator status-indicator--urgent">Terlewat</span>
                        @elseif ($isDueSoon)
                            <span class="status-indicator status-indicator--soon">Segera tenggat</span>
                        @else
                            <span class="status-indicator">Belum dikumpulkan</span>
                        @endif
                    @elseif ($assignment->pending_submissions_count > 0)
                        <span class="status-indicator status-indicator--soon">{{ $assignment->pending_submissions_count }} perlu dinilai</span>
                    @elseif ($assignment->grades_count > 0)
                        <span class="status-indicator status-indicator--done">{{ $assignment->grades_count }} dinilai</span>
                    @else
                        <span class="status-indicator">Belum ada pengumpulan</span>
                    @endif
                </a>
            @empty
                <x-empty-state title="Tidak ada tugas" description="Tugas yang sesuai dengan filter akan muncul di sini." />
            @endforelse
        </div>
    </x-card>
    {{ $assignments->links('vendor.pagination.simple') }}
</x-layout>
