<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Bunga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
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

        .btn-simpan {
            background: #c2185b;
            color: white;
            border: none;
            padding: 10px 18px;
            cursor: pointer;
            border-radius: 6px;
        }

        .btn-simpan:hover {
            background: #a0134a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #c2185b;
            color: white;
        }
    </style>
</head>
<body>

<div class="max-w-6xl mx-auto">

    {{-- Navbar --}}
    @include('products.navbar')

    <div class="container">

        <!-- Header & Tombol Tambah Modal -->
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-2xl font-bold">🌷 TOKO BUNGA</h2>
                <h3 class="text-base text-gray-600">Tambah Data Bunga</h3>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" onclick="bukaModalTambah()" class="btn-simpan">
                    + Tambah Item
                </button>
            </div>
        </div>

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-300 text-green-700 px-4 py-2.5 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error Validasi -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-2.5 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Langsung -->
        <form action="{{ route('products.store') }}" method="POST" class="flex flex-wrap items-center gap-2 mb-6">
            @csrf

            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                   placeholder="Nama Barang*" class="border rounded px-3 py-2 flex-1 min-w-[160px]" required>

            <input type="number" name="stok" value="{{ old('stok') }}" min="0"
                   placeholder="Stok*" class="border rounded px-3 py-2 w-28" required>

            <input type="number" name="harga" value="{{ old('harga') }}" min="0"
                   placeholder="Harga*" class="border rounded px-3 py-2 w-36" required>

            <input type="text" name="deskripsi" value="{{ old('deskripsi') }}"
                   placeholder="Deskripsi" class="border rounded px-3 py-2 flex-1 min-w-[180px]">

            <button type="submit" class="btn-simpan">Simpan</button>
        </form>

        <h3 class="text-lg font-semibold mt-4">Daftar Produk Bunga</h3>

        <!-- Tabel Data Produk -->
        <table>
            <thead>
                <tr>
                    <th class="w-14">No</th>
                    <th>Nama Barang</th>
                    <th class="w-24">Stok</th>
                    <th class="w-40">Harga</th>
                    <th>Deskripsi</th>
                    <th class="w-32 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->nama_barang }}</td>
                    <td>{{ $product->stok }}</td>
                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td>{{ $product->deskripsi }}</td>
                    <td class="text-center">
                        <div class="flex items-center justify-center gap-3">
                            <!-- Tombol Edit -->
                            <button type="button"
                                    onclick="bukaModalEdit(this)"
                                    data-url="{{ route('products.update', $product->id) }}"
                                    data-nama="{{ $product->nama_barang }}"
                                    data-stok="{{ $product->stok }}"
                                    data-harga="{{ $product->harga }}"
                                    data-deskripsi="{{ $product->deskripsi }}"
                                    class="text-green-600 hover:text-green-800 cursor-pointer"
                                    title="Edit">
                                <span class="material-icons">edit</span>
                            </button>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data bunga ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 cursor-pointer"
                                        title="Hapus">
                                    <span class="material-icons">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-500">Belum ada data bunga.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

<!-- Modal Form Tambah Item -->
<div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="tambah_nama_barang" class="block text-sm font-medium mb-1">Nama Barang*</label>
                <input id="tambah_nama_barang" type="text" name="nama_barang"
                       value="{{ old('nama_barang') }}" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <label for="tambah_stok" class="block text-sm font-medium mb-1">Stok*</label>
                <input id="tambah_stok" type="number" name="stok" min="0"
                       value="{{ old('stok') }}" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <label for="tambah_harga" class="block text-sm font-medium mb-1">Harga*</label>
                <input id="tambah_harga" type="number" name="harga" min="0"
                       value="{{ old('harga') }}" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label for="tambah_deskripsi" class="block text-sm font-medium mb-1">Deskripsi</label>
                <input id="tambah_deskripsi" type="text" name="deskripsi"
                       value="{{ old('deskripsi') }}" class="w-full border p-2 rounded">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="tutupModalTambah()" class="px-4 py-2 rounded border text-gray-700 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="btn-simpan">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Form Edit Item -->
<div id="modal-edit-item"
     data-edit-action="{{ old('_edit_action', '') }}"
     data-has-edit-error="{{ ($errors->any() && old('_edit_action')) ? '1' : '0' }}"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-lg font-bold mb-4">Edit Data Bunga</h2>

        <form id="form-edit-item" action="{{ old('_edit_action', '') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_action_input" name="_edit_action" value="{{ old('_edit_action', '') }}">

            <div class="mb-3">
                <label for="edit_nama_barang" class="block text-sm font-medium mb-1">Nama Barang*</label>
                <input id="edit_nama_barang" type="text" name="nama_barang"
                       value="{{ old('nama_barang') }}" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <label for="edit_stok" class="block text-sm font-medium mb-1">Stok*</label>
                <input id="edit_stok" type="number" name="stok" min="0"
                       value="{{ old('stok') }}" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <label for="edit_harga" class="block text-sm font-medium mb-1">Harga*</label>
                <input id="edit_harga" type="number" name="harga" min="0"
                       value="{{ old('harga') }}" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label for="edit_deskripsi" class="block text-sm font-medium mb-1">Deskripsi</label>
                <input id="edit_deskripsi" type="text" name="deskripsi"
                       value="{{ old('deskripsi') }}" class="w-full border p-2 rounded">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="tutupModalEdit()" class="px-4 py-2 rounded border text-gray-700 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="btn-simpan">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalTambah() {
        const modal = document.getElementById('modal-tambah-item');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('tambah_nama_barang').focus();
    }

    function tutupModalTambah() {
        const modal = document.getElementById('modal-tambah-item');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function bukaModalEdit(button) {
        const form = document.getElementById('form-edit-item');
        const actionUrl = button.dataset.url;

        form.action = actionUrl;
        document.getElementById('edit_action_input').value = actionUrl;

        document.getElementById('edit_nama_barang').value = button.dataset.nama ?? '';
        document.getElementById('edit_stok').value = button.dataset.stok ?? 0;
        document.getElementById('edit_harga').value = button.dataset.harga ?? 0;
        document.getElementById('edit_deskripsi').value = button.dataset.deskripsi ?? '';

        const modal = document.getElementById('modal-edit-item');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('edit_nama_barang').focus();
    }

    function tutupModalEdit() {
        const modal = document.getElementById('modal-edit-item');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    const modalTambah = document.getElementById('modal-tambah-item');
    const modalEdit = document.getElementById('modal-edit-item');

    modalTambah.addEventListener('click', function (e) {
        if (e.target === this) tutupModalTambah();
    });

    modalEdit.addEventListener('click', function (e) {
        if (e.target === this) tutupModalEdit();
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (modalEdit.dataset.hasEditError === '1') {
            const form = document.getElementById('form-edit-item');
            if (modalEdit.dataset.editAction) {
                form.action = modalEdit.dataset.editAction;
            }
            modalEdit.classList.remove('hidden');
            modalEdit.classList.add('flex');
        }
    });
</script>

</body>
</html>