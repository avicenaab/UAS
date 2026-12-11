<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Produk CRUD + Laporan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Manajemen Data Produk</h2>

    @if(session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    <!-- Form Tambah Produk -->
    <form action="{{ route('products.store') }}" method="POST" style="margin-bottom: 15px;">
        @csrf
        <input type="text" name="name" placeholder="Nama Produk" required>
        <input type="text" name="category" placeholder="Kategori" required>
        <input type="number" name="stock" placeholder="Stok" required>
        <input type="number" name="price" placeholder="Harga" required>
        <button type="submit">+ Tambah</button>
    </form>

    <!-- Tombol Download Laporan -->
    <a href="{{ route('products.pdf') }}"><button type="button">Download PDF</button></a>
    <a href="{{ route('products.excel') }}"><button type="button">Download Excel</button></a>

        <!-- Form Import Excel -->
    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data" style="margin: 15px 0;">
        @csrf
        <label><strong>Import dari Excel (.xlsx):</strong></label>
        <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required>
        <button type="submit">Upload & Import</button>
    </form>

    <!-- Grafik -->
    <div style="width: 450px; margin: 20px 0;">
        <canvas id="myChart"></canvas>
    </div>

        <!-- Form Search & Filter -->
       <!-- Form Search, Filter & Sort -->
    <form action="{{ route('products.index') }}" method="GET" style="margin: 15px 0;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk...">
        
        <select name="category">
            <option value="">-- Semua Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>

        <select name="sort" onchange="this.form.submit()">
            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Urutkan: Terbaru (Date)</option>
            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Urutkan: Terlama (Date)</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Termurah</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Termahal</option>
            <option value="stock_asc" {{ request('sort') == 'stock_asc' ? 'selected' : '' }}>Stok: Terkecil</option>
            <option value="stock_desc" {{ request('sort') == 'stock_desc' ? 'selected' : '' }}>Stok: Terbanyak</option>
            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A - Z</option>
        </select>

        <button type="submit">Terapkan</button>
        <a href="{{ route('products.index') }}"><button type="button">Reset</button></a>
    </form>


    <!-- Tabel Data + Edit & Hapus -->
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Aksi</th>
        </tr>
        @foreach($products as $p)
        <tr>
            <form action="{{ route('products.update', $p->id) }}" method="POST">
                @csrf
                @method('PUT')
                <td><input type="text" name="name" value="{{ $p->name }}" required></td>
                <td><input type="text" name="category" value="{{ $p->category }}" required></td>
                <td><input type="number" name="stock" value="{{ $p->stock }}" style="width: 70px;" required></td>
                <td><input type="number" name="price" value="{{ $p->price }}" style="width: 100px;" required></td>
                <td>
                    <button type="submit">Simpan</button>
            </form>
                    <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                    </form>
                </td>
        </tr>
        @endforeach
    </table>

    <script>
        new Chart(document.getElementById('myChart'), {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Total Stok per Kategori',
                    data: @json($values)
                }]
            }
        });
    </script>
</body>
</html>
