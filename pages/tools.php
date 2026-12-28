<main class="wrap content">
    <section class="form-card tools-card">
        <span class="eyebrow" style="display:block;text-align:center" data-i18n="toolsEyebrow">Ücretsiz araçlar</span>
        <h1 data-i18n="pdfToolTitle">PDF'i metne dönüştür</h1>
        <p class="form-intro" data-i18n="pdfToolIntro">PDF dosyanı seç; metin bu tarayıcıda çıkarılır ve sunucuya yüklenmez.</p>
        <div class="field">
            <label for="pdf-file" data-i18n="pdfFileLabel">PDF dosyası</label>
            <input id="pdf-file" type="file" accept="application/pdf,.pdf" data-pdf-file>
        </div>
        <button class="button" type="button" data-pdf-extract disabled data-i18n="pdfExtractButton">Metne dönüştür</button>
        <p class="pdf-status" role="status" aria-live="polite" data-pdf-status data-i18n="pdfSelectPrompt">Devam etmek için bir PDF seç.</p>
        <label for="pdf-output" class="field-label" data-i18n="pdfOutputLabel">Çıkarılan metin</label>
        <textarea id="pdf-output" class="pdf-output" readonly data-pdf-output></textarea>
        <div class="pdf-actions">
            <button class="button button-light" type="button" data-pdf-copy disabled data-i18n="pdfCopyButton">Metni kopyala</button>
            <button class="button button-light" type="button" data-pdf-download disabled data-i18n="pdfDownloadButton">Metni indir</button>
        </div>
    </section>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" defer></script>
