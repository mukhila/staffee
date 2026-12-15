<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers &amp; Open Positions — Staffee</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 text-decoration-none">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Staffee" class="h-9 w-9 rounded-xl border border-slate-200 object-cover">
                <div>
                    <span class="font-extrabold text-slate-900">Staffee</span>
                    <span class="ms-2 rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">Careers</span>
                </div>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-blue-600 hover:underline">Back to Workspace</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600">Employee Sign In</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-10">
        @if(session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 flex items-center justify-between">
            <span><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</span>
        </div>
        @endif

        <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-blue-950 to-blue-900 p-8 text-white mb-8 shadow-lg">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-blue-300">We're Hiring</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight">Open Positions</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-300 max-w-2xl">Join our growing team. Explore current openings and submit your application directly.</p>
        </div>

        <div class="space-y-4">
            @forelse($postings as $posting)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs hover:border-blue-300 hover:shadow-md transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $posting->title }}</h2>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                            @if($posting->department)
                            <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">
                                <i class="fa-solid fa-building text-slate-400"></i> {{ $posting->department->name }}
                            </span>
                            @endif
                            @if($posting->location)
                            <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">
                                <i class="fa-solid fa-location-dot text-slate-400"></i> {{ $posting->location }}
                            </span>
                            @endif
                            <span class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1 font-semibold text-blue-700">
                                {{ ucwords(str_replace('_',' ',$posting->employment_type)) }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('jobs.show', $posting) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition shrink-0">
                        Apply Now <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
                @if($posting->description)
                <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ Str::limit($posting->description, 220) }}</p>
                @endif
            </article>
            @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                <i class="fa-solid fa-briefcase text-3xl text-slate-300 mb-3 block"></i>
                <p class="text-base font-semibold text-slate-700">No open positions at the moment</p>
                <p class="text-sm mt-1">Please check back soon for new opportunities.</p>
            </div>
            @endforelse
        </div>

        @if($postings->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $postings->links() }}
        </div>
        @endif
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Staffee. All rights reserved.
    </footer>
</body>
</html>
