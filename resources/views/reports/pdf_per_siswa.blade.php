<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pelanggaran - {{ $student->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }

        .header p {
            margin: 5px 0;
            font-size: 11px;
            color: #666;
        }

        .student-info {
            margin: 20px 0;
            padding: 15px;
            background-color: #f0f0f0;
            border-left: 4px solid #007bff;
            border-radius: 3px;
        }

        .student-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-info td {
            padding: 8px;
            font-size: 11px;
        }

        .student-info td:first-child {
            width: 30%;
            font-weight: bold;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f0f8ff;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .badge-ringan {
            background-color: #f1c40f;
            color: black;
        }

        .badge-sedang {
            background-color: #e67e22;
            color: white;
        }

        .badge-berat {
            background-color: #e74c3c;
            color: white;
        }

        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #e8f4f8;
            border-left: 4px solid #17a2b8;
            border-radius: 3px;
        }

        .summary h3 {
            margin-top: 0;
            color: #333;
            font-size: 13px;
        }

        .summary-item {
            margin: 8px 0;
            font-size: 11px;
        }

        .summary-item strong {
            display: inline-block;
            width: 35%;
            color: #333;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .status-normal {
            background-color: #d4edda;
            color: #155724;
        }

        .status-perhatian {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-pembinaan {
            background-color: #ffe0cc;
            color: #d35400;
        }

        .status-panggil {
            background-color: #f8d7da;
            color: #721c24;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: right;
            font-size: 10px;
            color: #999;
        }

        .point-total {
            background-color: #fff3cd;
            padding: 10px;
            border-radius: 3px;
            text-align: center;
            margin: 15px 0;
            font-size: 13px;
        }

        .point-total strong {
            font-size: 20px;
            color: #d35400;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PELANGGARAN SISWA</h1>
        <p>Sistem Pencatatan Pelanggaran Berbasis Poin</p>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <div class="student-info">
        <table>
            <tr>
                <td>NIS</td>
                <td>: {{ $student->nis }}</td>
                <td style="width: 35%; padding-left: 30px;">Kelas</td>
                <td>: {{ $student->class->name }}</td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td>: {{ $student->name }}</td>
                <td style="padding-left: 30px;">Jenis Kelamin</td>
                <td>: {{ $student->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>: {{ $student->email ?? '-' }}</td>
                <td style="padding-left: 30px;">Tanggal Lahir</td>
                <td>: {{ $student->date_of_birth ? $student->date_of_birth->format('d-m-Y') : '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="point-total">
        Total Poin: <strong>{{ $violations->sum('points') }}</strong>
        <br>
        Status: <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $student->getStatusByPoints())) }}">
            {{ $student->getStatusByPoints() }}
        </span>
    </div>

    @if($violations->count() > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 28%;">Jenis Pelanggaran</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 8%;">Poin</th>
                <th style="width: 25%;">Guru</th>
            </tr>
        </thead>
        <tbody>
            @foreach($violations as $key => $violation)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ $violation->violation_date->format('d-m-Y') }}</td>
                <td>{{ $violation->violation->name }}</td>
                <td>
                    <span class="badge badge-{{ $violation->violation->category }}">
                        {{ ucfirst($violation->violation->category) }}
                    </span>
                </td>
                <td style="text-align: center; font-weight: bold;">{{ $violation->points }}</td>
                <td>{{ $violation->teacher->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Ringkasan Laporan</h3>
        <div class="summary-item">
            <strong>Total Pelanggaran:</strong> {{ $violations->count() }} kali
        </div>
        <div class="summary-item">
            <strong>Total Poin:</strong> {{ $violations->sum('points') }} poin
        </div>
        <div class="summary-item">
            <strong>Rata-rata Poin:</strong> {{ round($violations->avg('points'), 2) }} poin per pelanggaran
        </div>
        <div class="summary-item">
            <strong>Status Siswa:</strong>
            <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $student->getStatusByPoints())) }}">
                {{ $student->getStatusByPoints() }}
            </span>
        </div>
        <div class="summary-item" style="margin-top: 12px; padding-top: 10px; border-top: 1px solid #b8daff;">
            <strong>Kriteria Status:</strong><br>
            • Normal: < 50 poin | • Perhatian: 50-74 poin<br>
            • Pembinaan: 75-99 poin | • Panggil Orang Tua: ≥ 100 poin
        </div>
    </div>

    @else
    <div class="no-data">
        <p>Tidak ada pelanggaran yang tercatat untuk siswa ini.</p>
    </div>
    @endif

    <div class="footer">
        <p>Generated by Sistem Pencatatan Pelanggaran Siswa</p>
        <p>{{ date('d F Y') }} - {{ date('H:i:s') }}</p>
    </div>
</body>
</html>
