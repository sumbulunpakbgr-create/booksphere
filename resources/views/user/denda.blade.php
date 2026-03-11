<?php
// Data denda
$data_denda = [
    [
        'no'           => 1,
        'nama_anggota' => 'Naura',
        'judul_buku'   => 'The Midnight Library',
        'hari_terlambat' => 3,
        'denda'        => 45000,
        'status'       => 'Belum Lunas',
    ],
    [
        'no'           => 2,
        'nama_anggota' => 'Alia',
        'judul_buku'   => 'Dear J',
        'hari_terlambat' => 2,
        'denda'        => 30000,
        'status'       => 'Belum Lunas',
    ],
];

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Denda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #e8ecf0;
            min-height: 100vh;
            padding: 80px 70px;
            color: #333;
            font-size: 22px;
        }

        /* ===== HALAMAN UTAMA ===== */
        .page-wrapper {
            max-width: 1600px;
            margin: 0 auto;
        }

        /* ===== JUDUL HALAMAN ===== */
        .page-title {
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 42px;
            font-weight: 700;
            color: #222;
            margin-bottom: 48px;
        }

        .page-title .icon {
            font-size: 44px;
        }

        /* ===== CARD UTAMA ===== */
        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 6px 36px rgba(0,0,0,0.10);
            overflow: hidden;
        }

        /* ===== CARD HEADER ===== */
        .card-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 34px 48px;
            border-bottom: 2px solid #eee;
            font-size: 30px;
            font-weight: 600;
            color: #333;
        }

        .card-header .icon {
            font-size: 32px;
        }

        /* ===== TABEL ===== */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #1e2a4a;
            color: #fff;
        }

        thead th {
            padding: 28px 44px;
            font-size: 22px;
            font-weight: 600;
            text-align: left;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 2px solid #f0f0f0;
            transition: background 0.15s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8f9fc;
        }

        tbody td {
            padding: 36px 44px;
            font-size: 22px;
            color: #444;
            vertical-align: middle;
        }

        /* Kolom No */
        td:first-child, th:first-child {
            width: 100px;
        }

        /* ===== BADGE STATUS ===== */
        .badge {
            display: inline-block;
            padding: 12px 32px;
            border-radius: 10px;
            font-size: 20px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-belum-lunas {
            background: #fde8e8;
            color: #c0392b;
            border: 1.5px solid #f5c6c6;
        }

        .badge-lunas {
            background: #e8f8ee;
            color: #27ae60;
            border: 1.5px solid #b2dfdb;
        }

        /* ===== DENDA BOLD ===== */
        .denda-amount {
            font-weight: 700;
            color: #222;
        }

        /* ===== EMPTY STATE ===== */
        .empty-row td {
            text-align: center;
            padding: 80px;
            color: #aaa;
            font-size: 22px;
        }

        /* ===== SCROLL TO TOP BUTTON ===== */
        .btn-scroll-top {
            position: fixed;
            bottom: 56px;
            right: 56px;
            width: 78px;
            height: 78px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 50%;
            font-size: 38px;
            cursor: pointer;
            box-shadow: 0 8px 28px rgba(37,99,235,0.40);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, transform 0.2s;
            text-decoration: none;
        }

        .btn-scroll-top:hover {
            background: #1d4ed8;
            transform: translateY(-4px);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            body { padding: 30px 16px; font-size: 16px; }
            thead th, tbody td { padding: 16px 18px; font-size: 16px; }
            .page-title { font-size: 26px; }
            .card-header { font-size: 20px; padding: 20px 24px; }
            .badge { font-size: 14px; padding: 8px 18px; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <!-- Judul Halaman -->
    <div class="page-title">
        <span class="icon">💰</span>
        Data Denda
    </div>

    <!-- Card Tabel -->
    <div class="card">

        <!-- Header Card -->
        <div class="card-header">
            <span class="icon">💰</span>
            Laporan Denda
        </div>

        <!-- Tabel -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Hari Terlambat</th>
                        <th>Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_denda)): ?>
                        <tr class="empty-row">
                            <td colspan="6">Tidak ada data denda.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data_denda as $row): ?>
                            <tr>
                                <td><?= $row['no'] ?></td>
                                <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                                <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                <td><?= $row['hari_terlambat'] ?> Hari</td>
                                <td class="denda-amount"><?= formatRupiah($row['denda']) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Lunas'): ?>
                                        <span class="badge badge-lunas">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge badge-belum-lunas">Belum Lunas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Tombol Scroll ke Atas -->
<a href="#" class="btn-scroll-top" title="Kembali ke atas">&#8679;</a>

<script>
    // Scroll smooth ke atas
    document.querySelector('.btn-scroll-top').addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

</body>
</html>