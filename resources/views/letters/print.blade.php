<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat - {{ $letter->letter_number }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Javanese:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f1f5f9;
        }

        .print-toolbar {
            background: #1e293b;
            color: #ffffff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            font-family: system-ui, sans-serif;
        }

        .print-toolbar-title {
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .print-toolbar-actions {
            display: flex;
            gap: 10px;
        }

        .btn-toolbar {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-print {
            background: #16a34a;
            color: white;
        }

        .btn-print:hover {
            background: #15803d;
        }

        .btn-back {
            background: #475569;
            color: white;
        }

        .btn-back:hover {
            background: #334155;
        }

        .paper-wrapper {
            max-width: 210mm;
            margin: 24px auto;
            background: white;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
        }

        @media print {
            body {
                background: white;
            }
            .print-toolbar {
                display: none !important;
            }
            .paper-wrapper {
                margin: 0;
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }
            @page {
                size: A4 portrait;
                margin: 15mm 20mm;
            }
        }
    </style>
</head>
<body>

    <div class="print-toolbar">
        <div class="print-toolbar-title">
            <i class="fa-solid fa-file-lines text-success"></i>
            Naskah Dinas: {{ $letter->letter_number }} — {{ $letter->title }}
        </div>
        <div class="print-toolbar-actions">
            <button onclick="window.print()" class="btn-toolbar btn-print">
                <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
            </button>
            <a href="/letters/{{ $letter->id }}" class="btn-toolbar btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Detail
            </a>
        </div>
    </div>

    <div class="paper-wrapper">
        @include('letters.print_content', ['letter' => $letter])
    </div>

</body>
</html>
