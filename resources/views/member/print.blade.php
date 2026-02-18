<!DOCTYPE html>
<html>
<head>
    <title>Data Member</title>
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; font-size:12px; }
        th { background:#eee; }
    </style>
</head>
<body>
    <h3 style="text-align:center;">Laporan Data Membership</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Perusahaan</th>
                <th>Membership</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->perusahaan->nama_perusahaan }}</td>
                <td>{{ $row->membershipType->nama_membership }}</td>
                <td>{{ $row->tanggal_mulai }}</td>
                <td>{{ $row->tanggal_selesai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>