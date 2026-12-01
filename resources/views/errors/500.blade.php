<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terjadi Kesalahan — AHP-Spot</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FFF6E9] text-[#111111] min-h-screen flex items-center justify-center p-6">
    <div class="nb-card-hero max-w-lg w-full bg-white p-6 sm:p-8 space-y-4">
        <span class="nb-badge bg-[#FECACA] text-[#7F1D1D]">Kesalahan Sistem</span>
        <h1 class="font-display text-2xl text-[#111111]">
            Maaf, Terjadi Kesalahan yang Tidak Terduga
        </h1>
        <p class="font-inter text-sm sm:text-base text-[#44403C]">
            Permintaan perhitungan belum dapat diproses saat ini. Silakan kembali ke halaman utama AHP-Spot dan ulangi pengisian Anda.
        </p>
        <div class="pt-2">
            <a href="{{ url('/') }}" class="nb-btn nb-btn-primary px-5 py-2.5 text-sm">
                Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</body>
</html>
