<x-layout title="Nilai">
    <x-page-header title="Nilai" subtitle="Ringkasan hasil tugas yang sudah dinilai." />

    <section class="stats-grid" aria-label="Ringkasan nilai">
        <x-card>
            <p class="muted">Rata-rata nilai</p>
            <p class="stat-value">{{ number_format($averagePercentage, 1, ',', '.') }}%</p>
        </x-card>
        <x-card>
            <p class="muted">Tugas dinilai</p>
            <p class="stat-value">{{ $gradedCount }}</p>
        </x-card>
        <x-card>
            <p class="muted">Mata kuliah</p>
            <p class="stat-value">{{ $courseCount }}</p>
        </x-card>
        <x-card>
            <p class="muted">Total SKS</p>
            <p class="stat-value">{{ $totalCredits }}</p>
        </x-card>
    </section>

    <x-card title="Riwayat nilai">
        <div class="grade-list">
            @forelse ($grades as $grade)
                @php($assignment = $grade->submission->assignment)
                <article class="grade-row">
                    <div>
                        <span class="course-code">{{ $assignment->course->code }}</span>
                        <h3>{{ $assignment->course->name }}</h3>
                    </div>
                    <div>
                        <p>{{ $assignment->title }}</p>
                        <p class="muted">{{ $grade->feedback ?: 'Belum ada umpan balik.' }}</p>
                    </div>
                    <x-badge variant="success">{{ $grade->score }} / {{ $assignment->max_score }}</x-badge>
                </article>
            @empty
                <x-empty-state title="Belum ada nilai" description="Nilai akan muncul di sini setelah dosen menilai tugas Anda." />
            @endforelse
        </div>
        {{ $grades->links('vendor.pagination.simple') }}
    </x-card>
</x-layout>
