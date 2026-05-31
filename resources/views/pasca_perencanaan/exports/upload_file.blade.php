<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>file</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="4"></th>
            </tr>
            <tr>
                <th colspan="4" style="text-align: center; font-weight: bold">DAFTAR FILE {{ $nama_template }} APLIKASI {{ $nama_aplikasi }}</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Nama File</th>
                <th>Tanggal Upload</th>
                <th>Diupload Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->original_name }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>{{ $item->nama_user }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>