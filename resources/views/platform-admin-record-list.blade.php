<details class="workspace-card grid gap-4 rounded-2xl p-4 sm:p-6" data-admin-{{ $panel }}>
    <summary class="workspace-heading cursor-pointer">{{ $title }}</summary>
    <div class="mt-4 flex flex-wrap items-end gap-3">
        <label class="offer-field">Durum
            <select class="offer-control" data-record-status>
                <option value="">Tümü</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button type="button" class="offer-button offer-button-secondary" data-report-refresh>Yenile</button>
    </div>
    <p role="status" class="mt-3 text-sm" data-report-status hidden></p>
    <div class="mt-4" data-report-result hidden>
        <ul class="grid gap-2" data-record-rows></ul>
        <nav class="mt-4 flex flex-wrap items-center gap-2" aria-label="{{ $title }} sayfaları" data-record-pages hidden>
            <button type="button" class="offer-button offer-button-secondary" data-page-previous>Önceki</button>
            <span class="text-sm" aria-live="polite" data-page-number></span>
            <button type="button" class="offer-button offer-button-secondary" data-page-next>Sonraki</button>
        </nav>
    </div>
</details>
