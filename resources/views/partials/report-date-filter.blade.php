@php
    $presets = \App\Support\ReportDateRange::presets();
@endphp

<div class="card rekap-filter-card">
    <form method="GET" action="{{ route($indexRoute) }}" class="rekap-filter-form">
        <div class="rekap-filter-row">
            <div class="rekap-date-group">
                <div class="rekap-date-field">
                    <label for="tanggal_mulai">Dari Tanggal</label>
                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ $tanggalMulai }}"
                    >
                </div>

                <div class="rekap-date-field">
                    <label for="tanggal_selesai">Sampai Tanggal</label>
                    <input
                        type="date"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        value="{{ $tanggalSelesai }}"
                    >
                </div>
            </div>

            <div class="rekap-filter-buttons">
                <button type="submit" class="btn">Terapkan Filter</button>
                <a href="{{ route($indexRoute) }}" class="btn btn-reset">Reset</a>
            </div>
        </div>

        <div class="rekap-export-row">
            <div class="rekap-presets" aria-label="Pilihan rentang waktu cepat">
                <span class="rekap-presets-label">Rentang Cepat:</span>
                @foreach($presets as $preset)
                    @php
                        $isActive = ($tanggalMulai ?: null) === $preset['mulai']
                            && ($tanggalSelesai ?: null) === $preset['selesai'];
                        $presetParams = array_filter([
                            'tanggal_mulai' => $preset['mulai'],
                            'tanggal_selesai' => $preset['selesai'],
                        ]);
                    @endphp
                    <a
                        href="{{ route($indexRoute, $presetParams) }}"
                        class="preset-link {{ $isActive ? 'active' : '' }}"
                    >
                        {{ $preset['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="actions rekap-download-buttons">
                <button
                    type="submit"
                    formaction="{{ route($pdfRoute) }}"
                    class="btn btn-pdf"
                >
                    Download PDF
                </button>
                <button
                    type="submit"
                    formaction="{{ route($csvRoute) }}"
                    class="btn btn-csv"
                >
                    Download CSV
                </button>
            </div>
        </div>
    </form>
</div>
