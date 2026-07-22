<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PSDA Mobile - Daftar</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased m-0 p-0 flex justify-center items-center min-h-screen bg-cover bg-center bg-no-repeat"
      style="background-image: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.85)), url('{{ asset('images/logo-tempatpsda.jpeg') }}');">

    <div class="w-full max-w-[390px] h-screen sm:h-[844px] bg-white sm:rounded-[45px] sm:shadow-[0_25px_60px_rgba(0,0,0,0.8)] sm:border-[12px] sm:border-black overflow-hidden relative flex flex-col justify-between">
        
        <div class="hidden sm:block absolute top-0 left-1/2 transform -translate-x-1/2 w-36 h-6 bg-black rounded-b-2xl z-50"></div>

        <div class="w-full h-full flex flex-col justify-center px-9 py-12 bg-cover bg-center bg-no-repeat overflow-y-auto"
             style="background-image: linear-gradient(rgba(255, 255, 255, 0.75), rgba(255, 255, 255, 0.8)), url('{{ asset('images/logo-tempatpsda.jpeg') }}');">
            
            <div class="text-center mb-6">
                <div class="w-20 h-20 bg-white rounded-2xl mx-auto flex items-center justify-center shadow-md border border-slate-100 p-2 mb-3">
                    <img src="{{ asset('images/logo-psda.png') }}" alt="Logo PSDA" class="w-full h-full object-contain">
                </div>
                <h2 class="text-xl font-black text-slate-800 tracking-tight">PSDA Mobile</h2>
                <p class="text-xs text-slate-600 font-bold mt-1">Silakan daftarkan akun pegawai Anda</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 bg-rose-50 border-l-4 border-rose-500 p-3 rounded-r-xl max-w-[310px] mx-auto w-full">
                    <div class="text-xs font-bold text-rose-700">Ada kendala pendaftaran:</div>
                    <ul class="mt-1 list-disc list-inside text-[11px] text-rose-600 font-semibold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="max-w-[310px] mx-auto w-full space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-[11px] font-extrabold text-slate-800 tracking-wide uppercase mb-2">Nama Lengkap</label>
                    <input id="name" class="block w-full px-3.5 py-3 bg-white/95 border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all placeholder-slate-400 shadow-sm" 
                           type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama Lengkap Anda" />
                </div>

                <!-- Alamat Email -->
                <div class="mt-6">
                    <label for="email" class="block text-[11px] font-extrabold text-slate-800 tracking-wide uppercase mb-2">Alamat Email</label>
                    <input id="email" class="block w-full px-3.5 py-3 bg-white/95 border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all placeholder-slate-400 shadow-sm" 
                           type="email" name="email" value="{{ old('email') }}" required placeholder="nama@instansi.com" />
                </div>

                <!-- Kata Sandi -->
                <div class="mt-6">
                    <label for="password" class="block text-[11px] font-extrabold text-slate-800 tracking-wide uppercase mb-2">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" class="block w-full pr-11 px-3.5 py-3 bg-white/95 border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all placeholder-slate-400 shadow-sm"  
                               type="password" name="password" required placeholder="Min. 8 karakter" />
                        
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-700">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="mt-6">
                    <label for="password_confirmation" class="block text-[11px] font-extrabold text-slate-800 tracking-wide uppercase mb-2">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" class="block w-full px-3.5 py-3 bg-white/95 border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all placeholder-slate-400 shadow-sm" 
                           type="password" name="password_confirmation" required placeholder="Ulangi kata sandi" />
                </div>

                <!-- Tombol Submit -->
                <div class="pt-6">
                    <button type="submit" class="w-full py-4 px-4 bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 hover:from-blue-700 hover:to-indigo-800 text-white rounded-xl text-xs font-black shadow-md shadow-blue-500/30 active:scale-[0.98] transition-all tracking-wider uppercase">
                        Daftar Akun Baru
                    </button>
                </div>

                <!-- Link Kembali ke Login -->
                <div class="mt-4 text-center">
                    <p class="text-[10px] text-slate-600 font-bold">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-700 font-extrabold hover:underline uppercase tracking-wider">
                            Masuk Aplikasi
                        </a>
                    </p>
                </div>
            </form>

            <div class="mt-8 text-center">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">© 2026 UNSRI - Sistem Komputer</p>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');
        const eyeOpenSvg = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />`;
        const eyeClosedSvg = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12c1.391 4.182 5.327 7.2 9.966 7.2c1.486 0 2.895-.315 4.168-.881M21.121 21.121L3 3m10.122 10.122A3 3 0 1 1 8.878 8.878m5.244 5.244L15 15M9.88 9.88l-1.17-1.17m11.123 3.612A10.469 10.469 0 0 0 22.066 12c-1.391-4.182-5.327-7.2-9.966-7.2a10.473 10.473 0 0 0-4.16 1.01" />`;
        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeIcon.innerHTML = type === 'text' ? eyeClosedSvg : eyeOpenSvg;
        });
    </script>
</body>
</html>