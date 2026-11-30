@php
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $formattedDate = 'Yogyakarta, ' . date('j', strtotime($letter->letter_date)) . ' ' . $months[(int)date('n', strtotime($letter->letter_date))] . ' ' . date('Y', strtotime($letter->letter_date));
    $isCustomKop = ($letter->kop_type === 'custom' && !empty($letter->kop_image_path));
    $isDewan = ($letter->kop_type === 'dprd_dewan');
@endphp

<div class="letter-paper">
    <!-- KOP SURAT -->
    <div class="kop-container">
        @if($isCustomKop)
            <div class="custom-kop">
                <img src="{{ asset($letter->kop_image_path) }}" alt="Kop Surat" class="kop-custom-img">
            </div>
        @else
            <div class="official-kop">
                <div class="kop-logo">
                    <img src="{{ asset('images/logo_dprd.png') }}" alt="Logo Kota Yogyakarta" class="logo-img">
                </div>
                <div class="kop-text">
                    <h4 class="kop-gov">PEMERINTAH KOTA YOGYAKARTA</h4>
                    <h2 class="kop-title">
                        {{ $isDewan ? 'DEWAN PERWAKILAN RAKYAT DAERAH' : 'SEKRETARIAT DEWAN PERWAKILAN RAKYAT DAERAH' }}
                    </h2>
                    @if(!$isDewan)
                    <div class="kop-javanese">
                        ꦱꦼꦏꦿꦺꦠꦫꦶꦪꦠ꧀ ꦢꦥꦫꦢ
                    </div>
                    @endif
                    <p class="kop-address">
                        Jl. IPDA Tut Harsono No.43, Muja Muju, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55165
                    </p>
                    <p class="kop-contact">
                        Telp. (0274) 540650 Fax. (0274)540651 &nbsp;|&nbsp; EMAIL: dprd@jogjakota.go.id
                    </p>
                    <p class="kop-hotline">
                        HOTLINE SMS : 08122780001 &nbsp;|&nbsp; HOTLINE EMAIL : upik@jogjakota.go.id &nbsp;|&nbsp; WEBSITE : www.setwan.jogjakota.go.id
                    </p>
                </div>
            </div>
            <div class="kop-line"></div>
        @endif
    </div>

    <!-- TANGGAL SURAT -->
    <div class="letter-meta-row">
        <div class="letter-attributes">
            <table class="table-attr">
                <tr>
                    <td class="attr-lbl">Nomor</td>
                    <td class="attr-sep">:</td>
                    <td class="attr-val"><strong>{{ $letter->letter_number }}</strong></td>
                </tr>
                <tr>
                    <td class="attr-lbl">Sifat</td>
                    <td class="attr-sep">:</td>
                    <td class="attr-val">{{ $letter->urgency ?? 'Biasa' }}</td>
                </tr>
                <tr>
                    <td class="attr-lbl">Lampiran</td>
                    <td class="attr-sep">:</td>
                    <td class="attr-val">{{ $letter->attachment ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="attr-lbl">Hal</td>
                    <td class="attr-sep">:</td>
                    <td class="attr-val"><strong>{{ $letter->title }}</strong></td>
                </tr>
            </table>
        </div>
        <div class="letter-date-box">
            <p class="letter-place-date">{{ $formattedDate }}</p>
        </div>
    </div>

    <!-- TUJUAN SURAT -->
    <div class="letter-recipient-box">
        <p class="recipient-to">Kepada Yth.</p>
        <div class="recipient-name">{!! nl2br(e($letter->recipient)) !!}</div>
        <p class="recipient-loc">{{ $letter->recipient_address ?? 'di Tempat' }}</p>
    </div>

    <!-- ISI SURAT -->
    <div class="letter-body">
        @if(!empty($letter->opening))
            <p class="body-opening">{{ $letter->opening }}</p>
        @endif

        <div class="body-main">
            {!! $letter->formatted_content ?? $letter->content !!}
        </div>

        @if(!empty($letter->closing))
            <p class="body-closing">{{ $letter->closing }}</p>
        @endif
    </div>

    <!-- TANDA TANGAN -->
    <div class="letter-signature-row">
        <div class="signature-col-space"></div>
        <div class="signature-col">
            <p class="sig-title">{{ $letter->signatory_title }}</p>
            
            <div class="sig-space">
                @if(in_array($letter->status, ['disetujui', 'diarsipkan']))
                    <div class="sig-stamp-badge">
                        <div class="stamp-icon"><i class="fa-solid fa-stamp"></i></div>
                        <div class="stamp-info">
                            <span class="stamp-approved">TERVALIDASI RESMI</span>
                            <span class="stamp-agency">DPRD KOTA YOGYAKARTA</span>
                            <span class="stamp-hash">{{ substr(hash('crc32b', $letter->letter_number . $letter->created_at), 0, 8) }}</span>
                        </div>
                    </div>
                @else
                    <div class="sig-pending-note">(Menunggu Pengesahan Akhir)</div>
                @endif
            </div>

            <p class="sig-name"><strong><u>{{ $letter->signatory_name }}</u></strong></p>
            @if(!empty($letter->signatory_nip))
                <p class="sig-nip">NIP. {{ $letter->signatory_nip }}</p>
            @endif
        </div>
    </div>

    <!-- TEMBUSAN -->
    @if(!empty($letter->tembusan))
        <div class="letter-tembusan-box">
            <p class="tembusan-header">Tembusan disampaikan kepada Yth. :</p>
            <div class="tembusan-list">
                {!! nl2br(e($letter->tembusan)) !!}
            </div>
        </div>
    @endif

    <!-- MATRIKS LEMBAR PARAF KOORDINASI (TATA NASKAH DINAS DPRD) -->
    <div class="letter-paraf-matrix">
        <div class="paraf-matrix-header">
            <span>LEMBAR PARAF KOORDINASI (ACC BERJENJANG) — {{ strtoupper($letter->division) }}</span>
        </div>
        <table class="table-paraf">
            <thead>
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Jabatan Pejabat</th>
                    <th>Nama Pejabat / Pegawai</th>
                    <th style="width: 140px;">Status ACC</th>
                    <th style="width: 130px;">Tanggal & Jam</th>
                    <th style="width: 140px;">Paraf Digital</th>
                </tr>
            </thead>
            <tbody>
                @foreach($letter->approvals as $approval)
                    <tr>
                        <td class="text-center">{{ $approval->step_order }}</td>
                        <td>
                            <strong>{{ $approval->approver_title }}</strong>
                            <div class="text-muted small">Tahap {{ $approval->step_order }} ({{ ucfirst($approval->role_type) }})</div>
                        </td>
                        <td>
                            <div>{{ $approval->approver_name }}</div>
                            @if(!empty($approval->approver_nip) && $approval->approver_nip !== '-')
                                <div class="text-muted small">NIP. {{ $approval->approver_nip }}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($approval->status === 'approved')
                                <span class="badge-paraf-approved"><i class="fa-solid fa-check-circle me-1"></i> Disetujui</span>
                            @elseif($approval->status === 'rejected')
                                <span class="badge-paraf-rejected"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>
                            @else
                                <span class="badge-paraf-pending"><i class="fa-solid fa-clock me-1"></i> Menunggu</span>
                            @endif
                            @if(!empty($approval->notes))
                                <div class="small mt-1 text-start" style="font-size:0.75rem; color:#555;">
                                    <em>"{{ $approval->notes }}"</em>
                                </div>
                            @endif
                        </td>
                        <td class="text-center text-muted small">
                            {{ $approval->action_date ? date('d/m/Y H:i', strtotime($approval->action_date)) : '-' }}
                        </td>
                        <td class="text-center">
                            @if($approval->status === 'approved')
                                <span class="paraf-code">{{ $approval->digital_signature ?? 'ACC-VALID' }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
.letter-paper {
    background: #ffffff;
    color: #000000;
    font-family: 'Times New Roman', Times, serif;
    font-size: 11pt;
    line-height: 1.5;
    padding: 30px 40px;
    box-sizing: border-box;
}

.kop-container {
    margin-bottom: 18px;
}

.custom-kop {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
}

.kop-custom-img {
    max-width: 100%;
    max-height: 140px;
    object-fit: contain;
}

.official-kop {
    display: flex;
    align-items: center;
    gap: 18px;
    text-align: center;
}

.kop-logo {
    width: 85px;
    flex: 0 0 85px;
    text-align: center;
}

.logo-img {
    width: 78px;
    height: auto;
    object-fit: contain;
}

.kop-text {
    flex-grow: 1;
}

.kop-gov {
    font-size: 12pt;
    font-weight: 700;
    margin: 0;
    letter-spacing: 0.05em;
}

.kop-title {
    font-size: 14pt;
    font-weight: 800;
    margin: 2px 0 3px;
    letter-spacing: 0.02em;
}

.kop-address {
    font-size: 9pt;
    margin: 0;
    line-height: 1.3;
}

.kop-contact {
    font-size: 8.5pt;
    margin: 1px 0 0;
    line-height: 1.3;
}

.kop-line {
    border-top: 3px solid #000;
    border-bottom: 1px solid #000;
    height: 4px;
    margin-top: 8px;
    margin-bottom: 20px;
}

.letter-meta-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.letter-attributes {
    flex-grow: 1;
}

.table-attr {
    border-collapse: collapse;
}

.table-attr td {
    padding: 2px 0;
    vertical-align: top;
}

.attr-lbl { width: 85px; }
.attr-sep { width: 16px; text-align: center; }
.attr-val { }

.letter-date-box {
    text-align: right;
    min-width: 200px;
}

.letter-place-date {
    margin: 0;
}

.letter-recipient-box {
    margin: 16px 0 20px;
    line-height: 1.4;
}

.recipient-to {
    margin: 0;
}

.recipient-name {
    font-weight: 700;
    margin: 2px 0;
}

.recipient-loc {
    margin: 2px 0 0;
}

.letter-body {
    margin-bottom: 24px;
    text-align: justify;
}

.body-opening, .body-closing {
    margin: 12px 0;
    text-align: justify;
    line-height: 1.6;
}

.body-main {
    margin: 12px 0;
    text-align: justify;
    line-height: 1.6;
}

.letter-inner-table {
    width: 100%;
    margin: 8px 0;
    border-collapse: collapse;
}

.letter-inner-table td {
    padding: 3px 0;
    vertical-align: top;
    font-family: inherit;
    font-size: inherit;
    line-height: 1.5;
}

.letter-signature-row {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    page-break-inside: avoid;
}

.signature-col-space {
    flex: 1;
}

.signature-col {
    width: 280px;
    text-align: center;
}

.sig-title {
    margin: 0 0 10px;
    font-weight: 600;
    line-height: 1.3;
}

.sig-space {
    min-height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.sig-stamp-badge {
    border: 2px dashed #15803d;
    background: #f0fdf4;
    color: #166534;
    padding: 6px 12px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: sans-serif;
    transform: rotate(-3deg);
}

.stamp-icon { font-size: 1.5rem; color: #16a34a; }
.stamp-info { text-align: left; line-height: 1.2; }
.stamp-approved { display: block; font-weight: 800; font-size: 0.75rem; letter-spacing: 0.05em; }
.stamp-agency { display: block; font-size: 0.65rem; font-weight: 600; color: #1e3a2b; }
.stamp-hash { display: block; font-size: 0.6rem; color: #52796f; font-family: monospace; }

.sig-pending-note {
    font-size: 0.8rem;
    color: #888;
    font-style: italic;
}

.sig-name {
    margin: 10px 0 2px;
}

.sig-nip {
    margin: 0;
    font-size: 9.5pt;
}

.letter-tembusan-box {
    margin-top: 25px;
    font-size: 9.5pt;
    line-height: 1.4;
    page-break-inside: avoid;
}

.tembusan-header {
    margin: 0 0 4px;
    text-decoration: underline;
}

.tembusan-list {
    margin: 0;
}

/* LEMBAR PARAF KOORDINASI */
.letter-paraf-matrix {
    margin-top: 40px;
    border-top: 1px dashed #cbd5e1;
    padding-top: 20px;
    font-family: system-ui, -apple-system, sans-serif;
    font-size: 9pt;
    page-break-inside: avoid;
}

.paraf-matrix-header {
    background: #f1f5f9;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-bottom: none;
    font-weight: 700;
    color: #334155;
    font-size: 8.5pt;
    letter-spacing: 0.04em;
}

.table-paraf {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
}

.table-paraf th {
    background: #e2e8f0;
    color: #1e293b;
    border: 1px solid #cbd5e1;
    padding: 6px 8px;
    font-size: 8pt;
    text-align: center;
    font-weight: 700;
}

.table-paraf td {
    border: 1px solid #cbd5e1;
    padding: 6px 8px;
    vertical-align: middle;
}

.badge-paraf-approved {
    background: #dcfce7;
    color: #15803d;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 700;
    font-size: 0.75rem;
    display: inline-block;
}

.badge-paraf-rejected {
    background: #fee2e2;
    color: #b91c1c;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 700;
    font-size: 0.75rem;
    display: inline-block;
}

.badge-paraf-pending {
    background: #fef3c7;
    color: #b45309;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-block;
}

.paraf-code {
    font-family: monospace;
    font-size: 0.7rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 2px 6px;
    border-radius: 4px;
    color: #0f172a;
}
</style>
