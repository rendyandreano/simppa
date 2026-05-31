<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Developer</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="5"></th>
            </tr>
            <tr>
                <th colspan="5" style="text-align: center; font-weight: bold">LIST DEVELOPER (MASTER)</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Nama Developer</th>
                <th>Perusahaan</th>
                <th>Jabatan</th>
                <th>No Telepon</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($developer as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->nama_internal }}</td>
                    <td>{{ $item->perusahaan }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>{{ $item->no_tlp }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>