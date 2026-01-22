@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
    <h3 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
        <span class="mr-2">💰</span> Tambah Transaksi Kas
    </h3>

    <form action="{{ route('admin.keuangan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf <div class="grid grid-cols-1 gap-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" 
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-3 border" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Keterangan</label>
                <input type="text" name="keterangan" placeholder="Contoh: Infaq Jumat" 
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-3 border" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Jenis Kas</label>
                    <select name="jenis" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-3 border" required>
                        <option value="masuk">Uang Masuk</option>
                        <option value="keluar">Uang Keluar</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Kategori</label>
                    <select name="kategori" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-3 border" required>
                        <option value="Infaq">Infaq</option>
                        <option value="Zakat">Zakat</option>
                        <option value="Sedekah">Sedekah</option>
                        <option value="Operasional">Operasional</option>
                        <option value="Pembangunan">Pembangunan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Nominal (Rp)</label>
                <input type="number" name="nominal" placeholder="Contoh: 100000" 
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-3 border" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Upload Bukti (Maks 2MB)</label>
                <input type="file" name="bukti" id="buktiInput" 
                       class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition">
            </div>
        </div>

        <button type="submit" class="mt-8 w-full bg-emerald-600 text-white py-3 rounded-xl font-bold hover:bg-emerald-700 transition">
            Simpan Transaksi
        </button>
    </form>
</div>

<script>
    // Alert jika file lebih dari 2MB
    document.getElementById('buktiInput').onchange = function() {
        if(this.files[0].size > 2 * 1024 * 1024) {
           alert("File terlalu besar! Maksimal ukuran file adalah 2MB.");
           this.value = "";
        }
    };
</script>
@endsection