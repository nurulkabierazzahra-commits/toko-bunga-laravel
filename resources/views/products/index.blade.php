
<!DOCTYPE html>
<html>
<head>
    <title>Toko Bunga</title>
    <style>
        body {
            font-family: Arial;
            background: #fff5f7;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            color: #c2185b;
        }

        input {
            padding: 10px;
            margin: 5px;
        }

        button {
            background: #c2185b;
            color: white;
            border: none;
            padding: 11px 20px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #c2185b;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>🌷 TOKO BUNGA</h2>
    <h3>Tambah Data Bunga</h3>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="/products" method="POST">
        @csrf

        <input type="text" name="nama_barang"
               placeholder="Nama Barang" required>

        <input type="number" name="stok"
               placeholder="Stok" required>

        <input type="number" name="harga"
               placeholder="Harga" required>

        <input type="text" name="deskripsi"
               placeholder="Deskripsi">

        <button type="submit">Simpan</button>
    </form>

    <h3>Daftar Produk Bunga</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Deskripsi</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $product->nama_barang }}</td>
            <td>{{ $product->stok }}</td>
            <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
            <td>{{ $product->deskripsi }}</td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>
