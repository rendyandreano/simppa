<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Timeline</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="8"></th>
            </tr>
            <tr>
                <th colspan="8" style="text-align: center; font-weight: bold">DETAIL TIMELINE APLIKASI {{ $nama_aplikasi }}</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Aktivitas</th>
                <th>Deliverable</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Durasi</th>
                <th>Convident Level</th>
                <th>Bobot</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->nama_activity }}</td>
                    <td>{{ $item->deliverable }}</td>
                    <td>{{ $item->tanggal_mulai }}</td>
                    <td>{{ $item->tanggal_selesai }}</td>
                    <td>{{ $item->durasi }} hari</td>
                    <td>{{ $item->convident_level }}</td>
                    <td>{{ $item->bobot }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>