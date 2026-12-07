<x-layout title="Detail Tugas - {{ $assignment->title }}">
    <a class="back-link" href="{{ route('tasks.index') }}">
        <span aria-hidden="true">←</span> Kembali ke tugas
    </a>
    <x-breadcrumb>
        <a href="{{ route('courses.show', $assignment->course) }}">{{ $assignment->course->name }}</a>
        <span>{{ $assignment->title }}</span>
    </x-breadcrumb>

    <x-page-header title="{{ $assignment->title }}" subtitle="{{ $assignment->course->code }} · Tenggat {{ $assignment->due_at->translatedFormat('d M Y, H:i') }}" />

    <div class="dashboard-grid">
        {{-- Deskripsi & Informasi Tugas --}}
        <x-card title="Instruksi Tugas">
            <p>{{ $assignment->instructions ?: 'Tidak ada instruksi tambahan.' }}</p>
            <p><strong>Skor Maksimal:</strong> {{ $assignment->max_score }}</p>
            <p><strong>Izinkan Keterlambatan:</strong> {{ $assignment->allow_late ? 'Ya' : 'Tidak' }}</p>
        </x-card>

        {{-- Status Pengumpulan Saya --}}
        <x-card title="Pengumpulan Saya">
            @php($submission = $assignment->submissions->where('user_id', auth()->id())->first())

            @if ($submission)
                <div class="mb-4">
                    <p><strong>Status:</strong></p>
                    <span class="status-indicator {{ $submission->grade ? 'status-indicator--done' : ($submission->is_late ? 'status-indicator--urgent' : 'status-indicator--soon') }}">
                        {{ $submission->grade ? 'Dinilai' : ($submission->is_late ? 'Dikumpulkan terlambat' : 'Dikumpulkan tepat waktu') }}
                    </span>

                    <div class="mt-3 form-stack">
                        <p class="muted">Berkas terunggah: <strong>{{ $submission->original_name }}</strong></p>
                        <p class="muted">Waktu dikirim: {{ $submission->submitted_at->translatedFormat('d M Y, H:i') }}</p>

                        @if ($submission->file_path)
                            <div class="cluster">
                                <a href="{{ route('submissions.preview', $submission) }}" class="button button--primary button--small">
                                    Pratinjau Jawaban Saya
                                </a>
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
            @if ($canSubmit)
                <form action="{{ route('mahasiswa.assignments.submissions.store', $assignment) }}" method="POST" enctype="multipart/form-data" class="form-stack">
                    @csrf

                    <x-form-field name="file" label="Unggah Berkas Jawaban" hint="Format PDF, DOC, DOCX, ZIP, atau RAR. Maksimal 20 MB." :required="true">
                        <x-file-input id="file" name="file" accept=".pdf,.doc,.docx,.zip,.rar" required />
                    </x-form-field>

                    <x-form-field name="note" label="Catatan untuk Dosen (Opsional)">
                        <x-textarea id="note" name="note">{{ old('note') }}</x-textarea>
                    </x-form-field>

                    @include('submissions.local-preview')

                    <div class="cluster mt-3">
                        <x-button>Kumpulkan Tugas</x-button>
                    </div>
                </form>
            @elseif ($submission)
                <p class="muted mt-3">✓ Tugas ini telah dikumpulkan dan tidak dapat dikumpulkan ulang.</p>
            @else
                <p class="muted mt-3">Batas waktu pengumpulan telah lewat; tugas ini tidak menerima pengumpulan terlambat.</p>
            @endif
        </x-card>
    </div>
</x-layout>