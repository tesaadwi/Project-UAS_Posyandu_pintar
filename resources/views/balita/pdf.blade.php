<!DOCTYPE html>
<html>
<head>
    <title>Data Balita</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Data Balita Posyandu Pintar</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Nama Orang Tua</th>
                <th>Alamat</th>
            </tr>
        </thead>

        <tbody>
            @foreach($balitas as $balita)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $balita->nama }}</td>
                <td>{{ $balita->tanggal_lahir }}</td>
                <td>{{ $balita->jenis_kelamin }}</td>
                <td>{{ $balita->nama_ortu }}</td>
                <td>{{ $balita->alamat }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>