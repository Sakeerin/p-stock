<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center gap-4">
            <a href="{{ route('front.home') }}" class="text-xl font-bold text-brand-600 hover:text-brand-700">
                {{ config('app.name') }}
            </a>

            <nav class="ml-auto flex items-center gap-4">
                <a href="{{ route('front.home') }}" class="text-sm font-medium hover:text-brand-600">หน้าแรก</a>
                @auth
                    <a href="{{ route('admin.projects.index') }}" class="text-sm font-medium hover:text-brand-600">หลังบ้าน</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="text-sm font-medium hover:text-brand-600">ออกจากระบบ</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium hover:text-brand-600">เข้าสู่ระบบ</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="mt-12 border-t">
        <div class="max-w-7xl mx-auto px-4 py-6 text-sm text-gray-500">
            © {{ date('Y') }} {{ config('app.name') }} — สต๊อกโครงการ
        </div>
    </footer>
</body>
</html>
