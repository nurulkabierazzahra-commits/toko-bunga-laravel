<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Flower of Life</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative overflow-hidden bg-pink-50 flex items-center justify-center min-h-screen">

    <!-- Dekorasi Bunga Pojok Kiri Atas -->
    <svg class="pointer-events-none select-none fixed -top-8 -left-8 w-44 h-44 text-pink-300/75 z-0" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g transform="translate(85, 85)">
            <ellipse cx="0" cy="-34" rx="18" ry="30" fill="currentColor"/>
            <ellipse cx="0" cy="-34" rx="18" ry="30" transform="rotate(72)" fill="currentColor"/>
            <ellipse cx="0" cy="-34" rx="18" ry="30" transform="rotate(144)" fill="currentColor"/>
            <ellipse cx="0" cy="-34" rx="18" ry="30" transform="rotate(216)" fill="currentColor"/>
            <ellipse cx="0" cy="-34" rx="18" ry="30" transform="rotate(288)" fill="currentColor"/>
            <circle cx="0" cy="0" r="14" fill="#fbcfe8"/>
            <circle cx="0" cy="0" r="7" fill="#db2777"/>
        </g>
        <path d="M120 125 Q155 110 175 135" stroke="#86efac" stroke-width="5" stroke-linecap="round" fill="none"/>
        <ellipse cx="152" cy="138" rx="16" ry="8" transform="rotate(22 152 138)" fill="#86efac"/>
    </svg>

    <!-- Dekorasi Bunga Pojok Kanan Atas -->
    <svg class="pointer-events-none select-none fixed -top-6 -right-6 w-36 h-36 text-rose-300/70 z-0" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g transform="translate(115, 80)">
            <ellipse cx="0" cy="-28" rx="15" ry="25" fill="currentColor"/>
            <ellipse cx="0" cy="-28" rx="15" ry="25" transform="rotate(60)" fill="currentColor"/>
            <ellipse cx="0" cy="-28" rx="15" ry="25" transform="rotate(120)" fill="currentColor"/>
            <ellipse cx="0" cy="-28" rx="15" ry="25" transform="rotate(180)" fill="currentColor"/>
            <ellipse cx="0" cy="-28" rx="15" ry="25" transform="rotate(240)" fill="currentColor"/>
            <ellipse cx="0" cy="-28" rx="15" ry="25" transform="rotate(300)" fill="currentColor"/>
            <circle cx="0" cy="0" r="12" fill="#fde68a"/>
            <circle cx="0" cy="0" r="6" fill="#ec4899"/>
        </g>
    </svg>

    <!-- Dekorasi Bunga Pojok Kiri Bawah -->
    <svg class="pointer-events-none select-none fixed -bottom-8 -left-6 w-40 h-40 text-rose-300/75 z-0" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g transform="translate(75, 125)">
            <ellipse cx="0" cy="-30" rx="16" ry="27" fill="currentColor"/>
            <ellipse cx="0" cy="-30" rx="16" ry="27" transform="rotate(72)" fill="currentColor"/>
            <ellipse cx="0" cy="-30" rx="16" ry="27" transform="rotate(144)" fill="currentColor"/>
            <ellipse cx="0" cy="-30" rx="16" ry="27" transform="rotate(216)" fill="currentColor"/>
            <ellipse cx="0" cy="-30" rx="16" ry="27" transform="rotate(288)" fill="currentColor"/>
            <circle cx="0" cy="0" r="13" fill="#fce7f3"/>
            <circle cx="0" cy="0" r="6" fill="#be185d"/>
        </g>
        <ellipse cx="122" cy="155" rx="18" ry="8" transform="rotate(-18 122 155)" fill="#86efac"/>
    </svg>

    <!-- Dekorasi Bunga Pojok Kanan Bawah -->
    <svg class="pointer-events-none select-none fixed -bottom-10 -right-8 w-48 h-48 text-pink-300/80 z-0" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g transform="translate(115, 115)">
            <ellipse cx="0" cy="-36" rx="19" ry="32" fill="currentColor"/>
            <ellipse cx="0" cy="-36" rx="19" ry="32" transform="rotate(72)" fill="currentColor"/>
            <ellipse cx="0" cy="-36" rx="19" ry="32" transform="rotate(144)" fill="currentColor"/>
            <ellipse cx="0" cy="-36" rx="19" ry="32" transform="rotate(216)" fill="currentColor"/>
            <ellipse cx="0" cy="-36" rx="19" ry="32" transform="rotate(288)" fill="currentColor"/>
            <circle cx="0" cy="0" r="15" fill="#fbcfe8"/>
            <circle cx="0" cy="0" r="7" fill="#db2777"/>
        </g>
        <path d="M85 85 Q60 65 40 75" stroke="#86efac" stroke-width="5" stroke-linecap="round" fill="none"/>
        <ellipse cx="62" cy="60" rx="15" ry="7" transform="rotate(-25 62 60)" fill="#86efac"/>
    </svg>

    <!-- Kartu Form Login -->
    <div class="relative z-10 bg-white/95 backdrop-blur-xs p-8 rounded-xl shadow-md w-full max-w-md border border-pink-100">
        <h1 class="text-2xl font-bold text-center text-pink-700 mb-6">Flower of Life</h1>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-2.5 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
            </div>

            <button type="submit"
                class="w-full bg-pink-600 hover:bg-pink-700 text-white font-semibold py-2.5 rounded-lg transition cursor-pointer">
                Masuk
            </button>
        </form>
    </div>

</body>
</html>