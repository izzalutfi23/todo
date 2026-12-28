<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-indigo-500 to-purple-600 p-4">
    
    <div class="max-w-md w-full bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 text-center shadow-[0_8px_32px_0_rgba(31,38,135,0.2)]">
        
        <div class="w-24 h-24 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-6 shadow-[inset_0_4px_6px_rgba(255,255,255,0.4)] border border-white/30">
            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h2 class="text-3xl font-extrabold text-white mb-3 tracking-wide drop-shadow-md">
            Terverifikasi!
        </h2>
        
        <p class="text-blue-50 text-base mb-8 leading-relaxed font-light">
            Terima kasih, email Anda telah berhasil diverifikasi. Akun Anda sekarang sudah aktif sepenuhnya.
        </p>
        
        <a href="{{ config('app.frontend_url') }}/login" class="inline-block w-full bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/40 text-white font-semibold px-8 py-3.5 rounded-xl transition-all duration-300 shadow-lg hover:shadow-2xl hover:-translate-y-1">
            Masuk ke Aplikasi
        </a>

    </div>

</body>
</html>