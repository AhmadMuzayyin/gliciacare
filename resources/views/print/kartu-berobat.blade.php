<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Berobat — {{ $patient->rm }}</title>
    <style>
        @page {
            size: 130mm 90mm;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 130mm;
            height: 90mm;
            font-family: 'Times New Roman', Times, serif;
            background: #fff;
            color: #000;
            overflow: hidden;
        }

        .card {
            width: 130mm;
            height: 90mm;
            padding: 4mm 5mm 3mm;
            display: flex;
            flex-direction: column;
            border: 1.5px solid #000;
        }

        /* ── KOP ── */
        .kop {
            display: flex;
            align-items: center;
            gap: 3mm;
            padding-bottom: 2mm;
            border-bottom: 1.5px solid #000;
        }

        .kop-logo {
            width: 14mm;
            height: 14mm;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-logo-placeholder {
            width: 14mm;
            height: 14mm;
            flex-shrink: 0;
        }

        .kop-text {
            flex: 1;
            text-align: center;
            line-height: 1.25;
        }

        .kop-business {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .kop-owner {
            font-size: 7.5pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .kop-sip {
            font-size: 6.5pt;
        }

        .kop-address {
            font-size: 6pt;
            color: #222;
        }

        .kop-telp {
            font-size: 6pt;
        }

        /* ── BODY ── */
        .body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2mm 0 1mm;
            gap: 1mm;
        }

        .title {
            text-align: center;
            font-size: 9pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 2mm;
            text-decoration: underline;
        }

        .info-row {
            display: flex;
            font-size: 7.5pt;
            line-height: 1.5;
        }

        .info-label {
            width: 22mm;
            flex-shrink: 0;
            font-weight: 600;
        }

        .info-sep {
            width: 4mm;
            flex-shrink: 0;
        }

        .info-value {
            flex: 1;
        }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            font-size: 6pt;
            font-style: italic;
            letter-spacing: 0.04em;
            padding-top: 2mm;
            border-top: 0.8px solid #000;
        }
    </style>
</head>

<body>
    <div class="card">

        {{-- KOP --}}
        <div class="kop">
            @if ($iconBase64)
                <img class="kop-logo" src="{{ $iconBase64 }}" alt="Logo">
            @else
                <div class="kop-logo-placeholder"></div>
            @endif

            <div class="kop-text">
                <div class="kop-business">{{ strtoupper($business) }}</div>
                @if ($owner)
                    <div class="kop-owner">{{ strtoupper($owner) }}</div>
                @endif
                @if ($sipNumber)
                    <div class="kop-sip">{{ $sipNumber }}</div>
                @endif
                @if ($address)
                    <div class="kop-address">{{ $address }}</div>
                @endif
                @if ($telephone)
                    <div class="kop-telp">Telp / WA: {{ $telephone }}</div>
                @endif
            </div>
        </div>

        {{-- BODY --}}
        <div class="body">
            <div class="title">Kartu Berobat</div>

            <div class="info-row">
                <span class="info-label">No. RM</span>
                <span class="info-sep">:</span>
                <span class="info-value">{{ $patient->rm }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama</span>
                <span class="info-sep">:</span>
                <span class="info-value">{{ $patient->fullname }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Umur</span>
                <span class="info-sep">:</span>
                <span class="info-value">{{ $patient->age }} Tahun</span>
            </div>
            <div class="info-row">
                <span class="info-label">Alamat</span>
                <span class="info-sep">:</span>
                <span class="info-value">{{ $alamat }}</span>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="footer">
            ★ SETIAP BEROBAT HARUS DIBAWA ★
        </div>

    </div>

    <script>
        window.addEventListener('load', () => window.print());
    </script>
</body>

</html>
