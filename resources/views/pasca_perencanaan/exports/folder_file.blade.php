<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Folder File</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="4"></th>
            </tr>
            <tr>
                <th colspan="4" style="text-align: center; font-weight: bold">FOLDER FILE APLIKASI {{ $nama_aplikasi }}</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Jenis Dokumen</th>
                <th>Deskripsi</th>
                <th>Jumlah File</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($file as $item)
                <tr>
                    <td>{{ $item->no }}</td>
                    <td>{{ $item->nama_template }}</td>
                    <td>{{ $item->template_desc }}</td>
                    <td>{{ $item->jumlah_file }} Files</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>