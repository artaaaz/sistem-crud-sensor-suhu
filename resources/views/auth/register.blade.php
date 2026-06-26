<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - IoT Monitor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full bg-white rounded-2xl shadow-xl overflow-hidden grid lg:grid-cols-2">

        <div class="hidden lg:block relative min-h-[650px]">
            <img src="{{ asset('images/register-bg.jpg') }}" alt="IoT Illustration" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-purple-900/60 flex flex-col justify-end p-10 text-white">
                <h2 class="text-3xl font-bold mb-2 drop-shadow-md">Gabung Sekarang</h2>
                <p class="text-purple-100 font-medium drop-shadow">Mulai pantau sensor IoT Anda hari ini.</p>
            </div>
        </div>

        <div class="p-10 flex items-center justify-center bg-white">
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Create Account</h1>
                    <p class="text-gray-500">Daftar untuk memulai</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:ring-2 focus:ring-purple-500 outline-none" placeholder="John Doe">@error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:ring-2 focus:ring-purple-500 outline-none" placeholder="nama@email.com">@error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Password</label><input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:ring-2 focus:ring-purple-500 outline-none" placeholder="••••••••">@error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label><input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:ring-2 focus:ring-purple-500 outline-none" placeholder="••••••••"></div>

                    <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-lg font-semibold hover:bg-black transition-colors shadow-lg mt-2">Daftar</button>
                </form>

                <p class="mt-6 text-center text-gray-500 text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline">Masuk disini</a></p>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" id="successModal">
        <div class="bg-white rounded-xl p-8 max-w-sm w-full text-center shadow-2xl">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4"><svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Pendaftaran Berhasil!</h3>
            <p class="text-gray-600 mb-6 text-sm">{{ session('success') }}</p>
            <button onclick="closeModal()" class="bg-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-purple-700">Lanjut Login</button>
        </div>
    </div>
    <script>function closeModal(){document.getElementById('successModal').style.display='none';window.location.href='/login';}@if(session('success'))setTimeout(closeModal,2500);@endif</script>
    @endif
</body>
</html>
