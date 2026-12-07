<section class="submission-preview" data-submission-preview hidden aria-live="polite">
    <h3>Pratinjau sebelum dikirim</h3>
    <p data-preview-file></p>
    <p data-preview-note hidden></p>
    <p data-preview-format hidden class="muted">Format ini tidak dapat ditampilkan di browser sebelum dikirim.</p>
    <iframe data-preview-pdf title="Pratinjau PDF lokal" width="100%" height="480" hidden></iframe>
</section>

<script>
    (() => {
        const form = document.currentScript.previousElementSibling.closest('form');
        const fileInput = form.querySelector('input[type="file"]');
        const noteInput = form.querySelector('textarea[name="note"]');
        const preview = form.querySelector('[data-submission-preview]');
        const fileLabel = preview.querySelector('[data-preview-file]');
        const noteLabel = preview.querySelector('[data-preview-note]');
        const formatMessage = preview.querySelector('[data-preview-format]');
        const pdfFrame = preview.querySelector('[data-preview-pdf]');
        let objectUrl = null;

        const updatePreview = () => {
            const file = fileInput.files[0] ?? null;
            const note = noteInput?.value.trim() ?? '';

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
            pdfFrame.hidden = true;
            pdfFrame.removeAttribute('src');
            formatMessage.hidden = true;
            fileLabel.textContent = file
                ? `Berkas: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`
                : '';
            noteLabel.textContent = note ? `Catatan: ${note}` : '';
            noteLabel.hidden = !note;
            preview.hidden = !file && !note;

            if (!file) {
                return;
            }

            if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                objectUrl = URL.createObjectURL(file);
                pdfFrame.src = objectUrl;
                pdfFrame.hidden = false;
            } else {
                formatMessage.hidden = false;
            }
        };

        fileInput.addEventListener('change', updatePreview);
        noteInput?.addEventListener('input', updatePreview);
        window.addEventListener('beforeunload', () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        });
    })();
</script>
