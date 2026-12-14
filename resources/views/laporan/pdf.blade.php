<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Koleksi Museum</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            color: #6b1f2b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #999;
            padding: 7px;
            text-align: center;
        }

        th {
            background-color: #6b1f2b;
            color: white;
        }

        img {
            width: 75px;
            height: 65px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA KOLEKSI MUSEUM</h2>

    <p>Jumlah koleksi: {{ $koleksis->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Koleksi</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Lokasi Penyimpanan</th>
                <th>Asal Koleksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($koleksis as $koleksi)
                <tr>
                    <td>{{ $koleksi->id }}</td>
                    <td>
                        @if ($koleksi->gambar && file_exists(storage_path('app/public/' . $koleksi->gambar)))
                            <img src="{{ storage_path('app/public/' . $koleksi->gambar) }}">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>
                    <td>{{ $koleksi->nama_koleksi }}</td>
                    <td>{{ $koleksi->tahun }}</td>
                    <td>{{ $koleksi->kategori }}</td>
                    <td>{{ $koleksi->lokasi_penyimpanan }}</td>
                    <td>{{ $koleksi->asal_koleksi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>