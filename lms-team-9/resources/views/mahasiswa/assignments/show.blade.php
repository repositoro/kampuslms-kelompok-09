<x-layout title="Detail Tugas - {{ $assignment->title }}">
    <x-breadcrumb>
        <a href="{{ route('courses.show', $assignment->course) }}">{{ $assignment->course->name }}</a>
        <span>{{ $assignment->title }}</span>
    </x-breadcrumb>

    <x-page-header title="{{ $assignment->title }}" subtitle="Tenggat: {{ $assignment->due_at->translatedFormat('d M Y, H:i') }}" />

    @php($isPastDue = now()->greaterThan($assignment->due_at))

    <div class="dashboard-grid">
        {{-- Deskripsi & Informasi Tugas --}}
        <x-card title="Instruksi Tugas">
            <p>{{ $assignment->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
            <p><strong>Skor Maksimal:</strong> {{ $assignment->max_score }}</p>
            <p><strong>Izinkan Keterlambatan:</strong> {{ $assignment->allow_late ? 'Ya' : 'Tidak' }}</p>
        </x-card>

        {{-- Status Pengumpulan Saya --}}
        <x-card title="Pengumpulan Saya">
            @php($submission = $assignment->submissions->where('user_id', auth()->id())->first())

            @if ($submission)
                <div class="mb-4">
                    <p><strong>Status:</strong></p>
                    <x-badge :variant="$submission->grade ? 'success' : ($submission->is_late ? 'danger' : 'info')">
                        {{ $submission->grade ? 'Sudah Dinilai' : ($submission->is_late ? 'Terkumpul Terlambat' : 'Terkumpul Tepat Waktu') }}
                    </x-badge>

                    <div class="mt-3 form-stack">
                        <p class="muted">Berkas terunggah: <strong>{{ $submission->original_name }}</strong></p>
                        <p class="muted">Waktu dikirim: {{ $submission->submitted_at->translatedFormat('d M Y, H:i') }}</p>

                        {{-- Tombol Unduh Jawaban Saya --}}
                        @if ($submission->file_path)
                            <div>
                                <a href="{{ route('submissions.download', $submission) }}" class="button button--secondary button--small">
                                    Unduh Berkas Saya
                                </a>
                            </div>
                        @endif

                        {{-- Informasi Nilai dan Catatan Dosen --}}
                        @if ($submission->grade)
                            <div class="alert alert-success mt-2">
                                <strong>Nilai: {{ $submission->grade->score }} / {{ $assignment->max_score }}</strong>
                                @if($submission->grade->feedback)
                                    <p class="mb-0 mt-1">Catatan Dosen: {{ $submission->grade->feedback }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Formulir Unggah Berkas (Hanya jika belum mengumpulkan) --}}
            @if (!$submission && (!$isPastDue || $assignment->allow_late))
                <form action="{{ route('mahasiswa.assignments.submissions.store', $assignment) }}" method="POST" enctype="multipart/form-data" class="form-stack">
                    @csrf
                    @if ($isPastDue)
                        <x-alert variant="warning">Pengumpulan ini akan tercatat sebagai terlambat.</x-alert>
                    @endif

                    <x-form-field name="file" label="Unggah Berkas Jawaban" hint="Format PDF, DOC, DOCX, ZIP, atau RAR. Maksimal 20 MB." :required="true">
                        <x-file-input id="file" name="file" accept=".pdf,.doc,.docx,.zip,.rar" required />
                    </x-form-field>

                    <x-form-field name="note" label="Catatan untuk Dosen (Opsional)">
                        <x-textarea id="note" name="note">{{ old('note') }}</x-textarea>
                    </x-form-field>

                    <div class="cluster mt-3">
                        <x-button>Kumpulkan Tugas</x-button>
                    </div>
                </form>
            @elseif (!$submission && $isPastDue && !$assignment->allow_late)
                <x-alert variant="error">Tenggat telah lewat dan tugas tidak menerima pengumpulan terlambat.</x-alert>
                <button class="button button--primary" type="button" disabled>Pengumpulan ditutup</button>
            @else
                <p class="muted mt-3">✓ Tugas ini telah dikumpulkan dan tidak dapat dikumpulkan ulang.</p>
            @endif
        </x-card>
    </div>
</x-layout>