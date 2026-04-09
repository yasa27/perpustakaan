<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Berhasil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

<div class="bg-white p-8 rounded shadow w-full max-w-sm text-center">
    <h2 class="text-2xl font-bold mb-6">Registrasi Berhasil!</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-600 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <p class="text-gray-600 mb-4">
        Akun Anda telah dibuat dan sedang menunggu persetujuan dari admin/petugas.
        Anda akan menerima notifikasi melalui email setelah akun disetujui.
    </p>

    <a href="/login" class="text-blue-500 hover:underline">Kembali ke Login</a>
</div>

</body>
</html>