<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hari Libur</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="4"></th>
            </tr>
            <tr>
                <th colspan="4" style="text-align: center; font-weight: bold">HARI LIBUR (MASTER)</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Nama Hari Libur</th>
                <th>Deskripsi</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hari_libur as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->nama_hari_libur }}</td>
                    <td>{{ $item->keterangan_hari_libur }}</td>
                    <td>{{ $item->tanggal_hari_libur }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>