<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>List Aplikasi</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="6"></th>
            </tr>
            <tr>
                <th colspan="6" style="text-align: center; font-weight: bold">LIST APLIKASI YANG DISETUJUI</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Nomor Pengajuan</th>
                <th>Nama Aplikasi</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Progres</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pasca_perencanaan as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->nomor }}</td>
                    <td>{{ $item->nama_aplikasi }}</td>
                    <td>{{ $item->tanggal_mulai }}</td>
                    <td>{{ $item->tanggal_selesai }}</td>
                    <td>{{ $item->progres }}{{ is_float($item->progres) ? '%' : '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
