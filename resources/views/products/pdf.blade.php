<!DOCTYPE html>
<html>
<head><title>Laporan PDF</title></head>
<body>
    <h3>Laporan Data Produk</h3>
    <table border="1" width="100%" cellspacing="0" cellpadding="5">
        <tr>
            <th>No</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th>
        </tr>
        @foreach($products as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ $p->price }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
