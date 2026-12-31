<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Server Error</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #FAF7F0; color: #1C2321; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-2xl p-8 shadow-sm ring-1 ring-black/5 text-center space-y-4">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-[#0F5C56]/10 text-[#0F5C56] flex items-center justify-center font-mono text-2xl font-bold">
            500
        </div>
        <h1 class="text-xl font-bold">Something Went Wrong</h1>
        <p class="text-sm text-black/55">Server par temporary masla aa gaya hai. Thori dair baad dobara koshish karain.</p>
        <div class="pt-2 flex items-center justify-center gap-3">
            <a href="{{ route('dashboard') }}" class="px-5 py-2 rounded-lg bg-[#0F5C56] text-white text-sm font-semibold hover:bg-[#0A3F3B]">Dashboard</a>
        </div>
    </div>
</body>
</html>
