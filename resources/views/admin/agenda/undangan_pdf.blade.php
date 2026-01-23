<!DOCTYPE html>
<html>
<head>
    <title>Undangan Agenda</title>
<style>
    @page { margin: 0; }
    body { 
        /* Pastikan file gambar desain Anda sudah ada di public/assets/img/ */
        background-image: url("{{ public_path('assets/img/desain_undangan_anda.jpg') }}");
        background-size: cover;
        margin: 0;
    }
    .konten-undangan {
        position: absolute;
        top: 350px; /* Atur jarak dari atas agar pas di area kosong desain Anda */
        width: 100%;
        text-align: center;
        font-family: sans-serif;
    }
</style>

<div class="konten-undangan">
    <h1 style="font-size: 30px;">{{ $agenda->nama_kegiatan }}</h1>
    <p style="font-size: 18px;">
        Waktu: {{ $agenda->waktu_mulai->format('d M Y, H:i') }} WIB<br>
        Lokasi: {{ $agenda->lokasi }}
    </p>
</div>
</head>
<body>
    <div class="content">
        <div class="nama-kegiatan">{{ $agenda->nama_kegiatan }}</div>
        
        <div class="detail">
            Hari/Tanggal: <strong>{{ $agenda->waktu_mulai->format('d F Y') }}</strong><br>
            Waktu: <strong>{{ $agenda->waktu_mulai->format('H:i') }} WIB</strong><br>
            Tempat: <strong>{{ $agenda->lokasi }}</strong><br>
            Penceramah: <strong>{{ $agenda->penceramah ?? '-' }}</strong>
        </div>
    </div>
</body>
</html>