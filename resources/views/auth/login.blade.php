<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-lg shadow-lg p-6">
        <h1 class="text-2xl font-bold text-center text-indigo-600 mb-1">POS</h1>
        <p class="text-center text-gray-500 text-sm mb-6">Silakan masuk untuk melanjutkan</p>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-sm mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="owner@pos.test">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="••••••••">
            </div>
            <label class="flex items-center gap-2 text-gray-600">
                <input type="checkbox" name="remember" class="rounded">
                <span>Ingat saya</span>
            </label>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-4 border-t text-xs text-gray-500 space-y-1">
            <div><strong>Demo Owner:</strong> owner@pos.test / password</div>
            <div><strong>Demo Kasir:</strong> kasir@pos.test / password</div>
        </div>
    </div>
</body>
</html>
