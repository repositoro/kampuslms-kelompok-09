<x-layout title="Pratinjau Pengumpulan">
    <x-breadcrumb>
        @if (auth()->user()->role === 'mahasiswa')
            <a href="{{ route('mahasiswa.assignments.show', $submission->assignment) }}">Tugas</a>
        @else
            <a href="{{ route('dosen.assignments.show', $submission->assignment) }}">Tugas</a>
        @endif
        <span>Pratinjau pengumpulan</span>
    </x-breadcrumb>

    <x-page-header title="Pratinjau Pengumpulan" subtitle="{{ $submission->assignment->title }}" />

    <x-card title="Jawaban {{ $submission->student->name }}">
        <dl class="details-grid">
            <dt>Berkas</dt>
            <dd>{{ $submission->original_name }} · {{ $submission->formatted_file_size }}</dd>
            <dt>Dikirim</dt>
            <dd>{{ $submission->submitted_at->translatedFormat('d M Y, H:i') }}</dd>
            <dt>Catatan mahasiswa</dt>
            <dd>{{ $submission->note ?: 'Tidak ada catatan.' }}</dd>
        </dl>

        @if ($isPdf)
            <iframe
                src="{{ route('submissions.preview.file', $submission) }}"
                title="Pratinjau berkas {{ $submission->original_name }}"
                width="100%"
                height="720"
                loading="lazy"
            ></iframe>
        @else
            <p class="muted">Pratinjau dalam browser tersedia untuk PDF. Unduh berkas untuk membuka format lainnya.</p>
        @endif

        <div class="cluster mt-3">
            <a class="button button--secondary" href="{{ route('submissions.download', $submission) }}">Unduh berkas</a>
            @if (auth()->user()->role === 'mahasiswa')
                <a class="button button--secondary" href="{{ route('mahasiswa.assignments.show', $submission->assignment) }}">Kembali ke tugas</a>
            @else
                <a class="button button--secondary" href="{{ route('dosen.assignments.show', $submission->assignment) }}">Kembali ke pengumpulan</a>
            @endif
        </div>
    </x-card>
</x-layout>
