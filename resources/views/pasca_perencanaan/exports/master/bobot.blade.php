<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bobot Master</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="6"></th>
            </tr>
            <tr>
                <th colspan="6" style="text-align: center; font-weight: bold">DAFTAR BOBOT KATEGORI (MASTER)</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Nama Detail Kategori</th>
                <th>Deliverable</th>
                <th>Convident Level</th>
                <th>Bobot</th>
                <th>Jenis Pengadaan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bobot as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->nama_activity }}</td>
                    <td>{{ $item->deliverable }}</td>
                    <td>{{ $item->confident_level }}</td>
                    <td>{{ $item->bobot }}</td>
                    <td>{{ $item->jenis_pengadaan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>