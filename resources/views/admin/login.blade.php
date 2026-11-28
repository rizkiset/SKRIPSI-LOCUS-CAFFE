<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Locus Caffe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F9F7F2] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-[#E8DCC4] overflow-hidden">
        
        <!-- Header Login -->
        <div class="bg-[#123F36] p-8 text-center">
            <h1 class="text-3xl font-extrabold text-[#E8DCC4] tracking-tight">Locus Caffe</h1>
            <p class="text-[#E8DCC4]/80 text-sm mt-2 font-medium">Sistem Manajemen & Reservasi</p>
        </div>

        <!-- Form Login -->
        <div class="p-8">
            <h2 class="text-xl font-extrabold text-[#123F36] mb-6 text-center">Login Portal Admin</h2>

            <!-- Pesan Error -->
            @if ($errors->any())
                <div class="bg-red-50 text-red-600 text-sm font-bold p-4 rounded-xl border border-red-200 mb-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.authenticate') }}" method="POST" class="space-y-5">
                @csrf
                
                

                <div>
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Email / Username</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@locuscaffe.com" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#123F36] mb-1">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required placeholder="••••••••" class="w-full bg-[#F9F7F2] border border-[#E8DCC4] text-[#123F36] rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-[#123F36]">
                        
                        <!-- Tombol Toggle Password -->
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#123F36]/50 hover:text-[#123F36] transition-colors focus:outline-none">
                            <!-- Icon Eye (Tampil Password) -->
                            <svg id="eyeIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <!-- Icon Eye Slash (Sembunyikan Password) -->
                            <svg id="eyeSlashIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center text-[#123F36] font-medium cursor-pointer">
                        <input type="checkbox" name="remember" class="mr-2 rounded border-[#E8DCC4] text-[#123F36] focus:ring-[#123F36]">
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" class="w-full bg-[#123F36] hover:bg-[#1C5348] text-[#E8DCC4] font-extrabold py-3.5 rounded-xl shadow-md transition text-lg mt-2 flex justify-center items-center">
                    Masuk ke Dashboard
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
        
    </div>

    <!-- Script Toggle Password -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeSlashIcon = document.getElementById('eyeSlashIcon');

        togglePassword.addEventListener('click', function () {
            // Ubah tipe input antara password dan text
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            // Toggle tampilan ikon
            eyeIcon.classList.toggle('hidden');
            eyeSlashIcon.classList.toggle('hidden');
        });
    </script>
</body>
</html>