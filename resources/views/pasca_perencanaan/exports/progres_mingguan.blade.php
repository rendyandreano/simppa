<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Progres Mingguan</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="10"></th>
            </tr>
            <tr>
                <th colspan="10" style="text-align: center; font-weight: bold">PROGRES MINGGUAN APLIKASI {{ $nama_aplikasi }}</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Minggu</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan Progres</th>
                <th>Rencana Progres Selanjutnya</th>
                <th>Status</th>
                <th>PIC</th>
                <th>Progres</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->bulan }}</td>
                    <td>{{ $item->minggu }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->nama_activity }}</td>
                    <td>{{ $item->keterangan_progress }}</td>
                    <td>{{ $item->rencana_progress_selanjutnya }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->pic }}</td>
                    <td>{{ $item->progress }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>