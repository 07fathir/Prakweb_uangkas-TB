<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Uangkas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans" x-data="{ openEdit: false, editName: '', editNim: '', editId: '' }">

    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="bg-blue-600 rounded-3xl p-8 text-white shadow-lg mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold italic">Dashboard Uang Kas</h1>
                <p class="opacity-80">Kelola keuangan organisasi dengan transparan</p>
            </div>
            <div class="text-right">
                <p class="text-sm uppercase font-bold opacity-70">Total Saldo</p>
                <p class="text-4xl font-black">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-xl mb-6 shadow-md">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                <h2 class="text-xl font-bold mb-4 flex items-center">👥 Manajemen Anggota</h2>
                <form action="/member/store" method="POST" class="space-y-3 mb-6">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Lengkap" class="w-full border-gray-300 rounded-xl" required>
                    <input type="text" name="nim" placeholder="NIM" class="w-full border-gray-300 rounded-xl" required>
                    <button class="w-full bg-blue-600 text-white py-2 rounded-xl font-bold hover:bg-blue-700">Tambah</button>
                </form>

                <div class="max-h-64 overflow-y-auto">
                    <table class="w-full text-sm">
                        @foreach($members as $m)
                        <tr class="border-b">
                            <td class="py-2">
                                <span class="block font-bold">{{ $m->name }}</span>
                                <span class="text-xs text-gray-400">{{ $m->nim }}</span>
                            </td>
                            <td class="text-right flex gap-2 justify-end py-2">
                                <button @click="openEdit = true; editId = '{{ $m->id }}'; editName = '{{ $m->name }}'; editNim = '{{ $m->nim }}'" class="text-blue-500 font-bold">Edit</button>
                                <form action="/member/delete/{{ $m->id }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-green-500">
                <h2 class="text-xl font-bold mb-4">💰 Kas Masuk</h2>
                <form action="/transaction/store" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="type" value="in">
                    <select name="member_name" class="w-full border-gray-300 rounded-xl" required>
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($members as $m)
                            <option value="{{ $m->name }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="amount" placeholder="Nominal Rp" class="w-full border-gray-300 rounded-xl" required>
                    <button class="w-full bg-green-500 text-white py-3 rounded-xl font-bold hover:bg-green-600">Simpan Kas Masuk</button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-red-500">
                <h2 class="text-xl font-bold mb-4">💸 Kas Keluar</h2>
                <form action="/transaction/store" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="type" value="out">
                    <input type="text" name="purpose" placeholder="Tujuan (Contoh: Beli Kopi)" class="w-full border-gray-300 rounded-xl" required>
                    <input type="text" name="treasurer_name" placeholder="Nama Bendahara" class="w-full border-gray-300 rounded-xl" required>
                    <input type="number" name="amount" placeholder="Nominal Rp" class="w-full border-gray-300 rounded-xl" required>
                    <button class="w-full bg-red-500 text-white py-3 rounded-xl font-bold hover:bg-red-600">Simpan Kas Keluar</button>
                </form>
            </div>
        </div>

        <div class="mt-10 bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-200">
            <div class="p-5 bg-gray-50 border-b font-bold text-gray-600">RIWAYAT TRANSAKSI TERBARU</div>
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-xs uppercase text-gray-500 font-bold">
                    <tr>
                        <th class="px-6 py-3">Keterangan</th>
                        <th class="px-6 py-3">Tipe</th>
                        <th class="px-6 py-3 text-right">Nominal</th>
                        <th class="px-6 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($history as $h)
                    <tr>
                        <td class="px-6 py-4 font-medium">
                            {{ $h->member_name ?? $h->purpose }}
                            <span class="block text-xs text-gray-400 italic">{{ $h->treasurer_name ? 'PJ: '.$h->treasurer_name : 'Setoran Kas' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-[10px] font-bold {{ $h->type == 'in' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $h->type == 'in' ? 'MASUK' : 'KELUAR' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-mono font-bold">Rp {{ number_format($h->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-xs text-gray-400">{{ $h->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openEdit" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" x-cloak>
        <div class="bg-white p-6 rounded-2xl w-full max-w-sm shadow-2xl">
            <h3 class="text-xl font-bold mb-4">Edit Anggota</h3>
            <form :action="'/member/update/' + editId" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <input type="text" name="name" x-model="editName" class="w-full border-gray-300 rounded-xl" required>
                    <input type="text" name="nim" x-model="editNim" class="w-full border-gray-300 rounded-xl" required>
                </div>
                <div class="mt-6 flex gap-2">
                    <button type="button" @click="openEdit = false" class="flex-1 bg-gray-200 py-2 rounded-xl font-bold">Batal</button>
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-xl font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>