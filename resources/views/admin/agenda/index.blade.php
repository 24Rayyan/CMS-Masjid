@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manajemen Agenda Masjid</h2>
    <a href="{{ route('admin.agenda.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm transition flex items-center shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Agenda Baru
    </a>
</div>

@if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
            <tr>
                <th class="py-4 px-6 font-semibold">Waktu & Tanggal</th>
                <th class="py-4 px-6 font-semibold">Kegiatan</th>
                <th class="py-4 px-6 font-semibold">Penceramah</th>
                <th class="py-4 px-6 font-semibold">Lokasi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($agendas as $agenda)
            <tr class="hover:bg-gray-50 transition">
                <td class="py-4 px-6 text-sm">
                    <span class="font-bold text-emerald-700">{{ date('d M Y', strtotime($agenda->waktu_mulai)) }}</span><br>
                    <span class="text-gray-400 text-xs">{{ date('H:i', strtotime($agenda->waktu_mulai)) }} WIB</span>
                </td>
                <td class="py-4 px-6 font-medium text-gray-800">{{ $agenda->nama_kegiatan }}</td>
                <td class="py-4 px-6 text-sm text-gray-600">{{ $agenda->penceramah ?? '-' }}</td>
                <td class="py-4 px-6 text-sm text-gray-500 italic">{{ $agenda->lokasi }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="py-12 text-center text-gray-400 italic">
                    Belum ada agenda yang dijadwalkan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection