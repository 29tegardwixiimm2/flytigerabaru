<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pemesanan - {{ $reservation->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/history.css" rel="stylesheet">
    <style>
        .receipt-card {
            border: 1px dashed #ccc;
            background: #fff;
            position: relative;
        }
        .receipt-card::before, .receipt-card::after {
            content: "";
            position: absolute;
            width: 30px;
            height: 30px;
            background-color: #f8f9fa;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }
        .receipt-card::before { left: -15px; }
        .receipt-card::after { right: -15px; }
        .dashed-divider {
            border-top: 2px dashed #eee;
            margin: 20px 0;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .receipt-card { border: none; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card shadow-lg receipt-card p-4">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-0">FLYTIGERA</h3>
                        <p class="text-muted small">Bukti Transaksi Pemesanan Tiket</p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block">ID Booking</small>
                            <span class="fw-bold">#{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted d-block">Tanggal Transaksi</small>
                            <span class="fw-bold">{{ date('d/m/Y H:i', strtotime($reservation->created_at)) }}</span>
                        </div>
                    </div>

                    <div class="dashed-divider"></div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Detail Pemesan</small>
                        <span class="fw-bold d-block">{{ $reservation->user->name }}</span>
                        <span>{{ $reservation->user->email }}</span><br>
                        <span>{{ $reservation->user->nomor_hp ?? '-' }}</span>
                    </div>

                    <div class="dashed-divider"></div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Tujuan Wisata</small>
                        <h5 class="fw-bold text-primary">{{ $reservation->place->name }}</h5>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Jadwal Kunjungan</small>
                        <span class="fw-bold">{{ date('d F Y', strtotime($reservation->booking_for)) }}</span>
                    </div>

                    <div class="dashed-divider"></div>

                    <div class="row">
                        <div class="col-8">
                            <span>Harga Tiket ({{ $reservation->total / $reservation->place->price }}x)</span>
                        </div>
                        <div class="col-4 text-end">
                            <span>Rp {{ number_format($reservation->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="dashed-divider"></div>

                    <div class="row align-items-center">
                        <div class="col-6">
                            <span class="fw-bold">TOTAL</span>
                        </div>
                        <div class="col-6 text-end">
                            <h4 class="fw-bold text-success mb-0">Rp {{ number_format($reservation->total, 0, ',', '.') }}</h4>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><path d='M10 50h80M20 30h60M30 70h40' stroke='black' stroke-width='5'/></svg>" alt="barcode" height="40" class="w-100" style="opacity: 0.5;">
                        <small class="text-muted d-block mt-2">Terima kasih telah menggunakan layanan kami</small>
                    </div>
                </div>

                <div class="text-center mt-4 no-print row gx-2">
                    <div class="col-6">
                        <button onclick="window.print()" class="btn btn-primary w-100 rounded shadow">Cetak Struk</button>
                    </div>
                    <div class="col-6">
                        <a href="/history" class="btn bg-dark-cyan-to-whitesmoke text-white w-100 rounded shadow">Kembali</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
