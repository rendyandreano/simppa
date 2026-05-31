<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bussines Analys</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="5"></th>
            </tr>
            <tr>
                <th colspan="5" style="text-align: center; font-weight: bold">LIST BUSSINES ANALYS (MASTER)</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Nama Bussines Analys</th>
                <th>Perusahaan</th>
                <th>Jabatan</th>
                <th>No Telepon</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ba as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->nama_ba }}</td>
                    <td>{{ $item->perusahaan }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>{{ $item->no_tlp }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>