<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen Digital - SI-VAKSIN BKK Sorong</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bkk-teal: #0d9488;
            --bkk-teal-dark: #0f766e;
            --bkk-navy: #0f2744;
            --bkk-bg: #f1f5f9;
            --bkk-border: rgba(15, 23, 42, 0.1);
        }

        body {
            background-color: var(--bkk-bg);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
        }

        .verif-shell {
            max-width: 680px;
        }

        .card-srikandi {
            border: 1px solid var(--bkk-border);
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            background-color: #ffffff;
        }

        .header-instansi {
            background-color: #ffffff;
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--bkk-border);
            border-top: 4px solid var(--bkk-teal);
        }

        .instansi-kemenkes {
            color: var(--bkk-teal-dark);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.03em;
            margin-bottom: 4px;
        }

        .instansi-main {
            color: var(--bkk-navy);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
        }

        .status-badge {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-badge-invalid {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .doc-title-box {
            background-color: #f8fafc;
            border: 1px solid var(--bkk-border);
            border-radius: 12px;
            padding: 14px 16px;
        }

        .data-panel {
            border: 1px solid var(--bkk-border);
            border-left: 4px solid var(--bkk-teal);
            border-radius: 12px;
            background-color: #ffffff;
            padding: 18px 20px;
        }

        .data-label {
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 3px;
        }

        .data-val {
            font-size: 14.5px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 14px;
        }

        .font-mono-code {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-variant-numeric: tabular-nums;
        }

        .integrity-banner {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background-color: #f0fdfa;
            border: 1px solid rgba(13, 148, 136, 0.22);
            color: #115e59;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            font-weight: 500;
        }

        .hash-pill {
            display: inline-block;
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid var(--bkk-border);
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 12px;
        }

        @media (max-width: 576px) {
            .header-instansi {
                padding: 22px 16px 16px;
            }
            .data-panel {
                padding: 14px 16px;
            }
        }
    </style>
</head>
<body class="py-4 px-2">
    <div class="container verif-shell">
        <div class="card card-srikandi">

            <!-- Header Instansi -->
            <div class="header-instansi text-center">
                <img src="{{ asset('images/bkksorong.gif') }}"
                    alt="Logo BKK Kelas II Sorong"
                    class="mb-2"
                    style="height: 60px; width: auto; object-fit: contain;"
                    onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b2/Garuda_Pancasila_Coat_of_Arms_of_Indonesia.png'; this.style.height='48px';">

                <div class="instansi-kemenkes">Kementerian Kesehatan Republik Indonesia</div>
                <h1 class="instansi-main mb-0">
                    Balai Kekarantinaan Kesehatan Kelas II Sorong
                </h1>
            </div>

            <div class="card-body p-3 p-sm-4">
                @if($data && $data->signature_hash)
                    <!-- Lencana Keabsahan -->
                    <div class="text-center mb-4">
                        <span class="status-badge">
                            <i class="bi bi-patch-check-fill fs-5 text-success"></i>
                            <span>Dokumen Sah &amp; Tercatat di Basis Data SI-VAKSIN</span>
                        </span>
                    </div>

                    <!-- Judul Dokumen -->
                    <div class="doc-title-box text-center mb-4">
                        <div class="data-label">Judul Dokumen Elektronik</div>
                        <h2 class="fw-bold text-dark mb-0" style="font-size: 15px; line-height: 1.45;">
                            Lembar Persetujuan Tindakan Medis (Informed Consent) Vaksinasi Internasional
                        </h2>
                    </div>

                    <!-- Rincian Identitas Persetujuan -->
                    <div class="data-panel mb-3">
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="data-label">Disetujui Oleh</div>
                                <div class="data-val">{{ $data->nama_paspor }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="data-label">Kapasitas Pemohon</div>
                                <div class="data-val">{{ $data->kapasitas_pemohon }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="data-label">Nomor Registrasi</div>
                                <div class="data-val font-mono-code" style="color: var(--bkk-teal-dark);">
                                    {{ $data->nomor_registrasi }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="data-label">Waktu Persetujuan</div>
                                <div class="data-val">
                                    {{ \Carbon\Carbon::parse($data->signed_at)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                    <div class="small text-muted font-mono-code mt-1">
                                        {{ \Carbon\Carbon::parse($data->signed_at)->format('H:i') }} WIT
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="data-label">Instansi Penerima Pernyataan</div>
                                <div class="data-val mb-sm-0">Balai Kekarantinaan Kesehatan Kelas II Sorong</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="data-label">Sidik Jari Integritas (SHA-256)</div>
                                <div class="data-val mb-0">
                                    <span class="hash-pill font-mono-code">{{ substr($data->signature_hash, 0, 16) }}&hellip;</span>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3 opacity-25">

                        <div class="integrity-banner">
                            <i class="bi bi-shield-check fs-5 flex-shrink-0"></i>
                            <span>Terverifikasi menyetujui komitmen integritas pelayanan publik dan bebas suap/gratifikasi.</span>
                        </div>
                    </div>

                    <p class="small text-muted text-center mb-0 px-2" style="line-height: 1.55;">
                        Halaman ini merupakan verifikasi resmi keabsahan persetujuan tindakan vaksinasi internasional secara elektronik oleh BKK Kelas II Sorong.
                    </p>
                @else
                    <div class="text-center py-4 px-2">
                        <div class="mb-3">
                            <span class="status-badge-invalid">
                                <i class="bi bi-exclamation-octagon-fill fs-5 text-danger"></i>
                                <span>Verifikasi Gagal</span>
                            </span>
                        </div>
                        <h2 class="fw-bold h5 text-dark mb-2">Dokumen Tidak Ditemukan</h2>
                        <p class="text-muted small mb-0 mx-auto" style="max-width: 440px; line-height: 1.6;">
                            Nomor registrasi <code class="font-mono-code text-danger">{{ $nomor_registrasi }}</code> tidak valid, belum memiliki tanda tangan digital, atau belum terdaftar dalam sistem SI-VAKSIN.
                        </p>
                    </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="card-footer bg-light text-center py-3 text-muted border-top" style="font-size: 11.5px;">
                &copy; {{ date('Y') }} Balai Kekarantinaan Kesehatan Kelas II Sorong &mdash; Kementerian Kesehatan Republik Indonesia
            </div>
        </div>
    </div>
</body>
</html>
