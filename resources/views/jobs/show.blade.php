<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $posting->title }} — Staffee Careers</title>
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
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('jobs.index') }}" class="flex items-center gap-3 text-decoration-none">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Staffee" class="h-9 w-9 rounded-xl border border-slate-200 object-cover">
                <div>
                    <span class="font-extrabold text-slate-900">Staffee</span>
                    <span class="ms-2 rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">Careers</span>
                </div>
            </a>
            <a href="{{ route('jobs.index') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600">
                <i class="fa-solid fa-arrow-left me-1"></i> All Openings
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-10">
        @if($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc ps-5 space-y-1">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Job details --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                        {{ ucwords(str_replace('_',' ',$posting->employment_type)) }}
                    </span>
                    <h1 class="mt-3 text-2xl font-extrabold text-slate-900">{{ $posting->title }}</h1>

                    <div class="mt-4 space-y-2 text-sm text-slate-600 border-b border-slate-100 pb-4">
                        @if($posting->department)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-building w-4 text-slate-400"></i> {{ $posting->department->name }}</div>
                        @endif
                        @if($posting->location)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-location-dot w-4 text-slate-400"></i> {{ $posting->location }}</div>
                        @endif
                        @if($posting->salary_min || $posting->salary_max)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-money-bill-wave w-4 text-slate-400"></i> {{ number_format($posting->salary_min, 0) }} – {{ number_format($posting->salary_max, 0) }}</div>
                        @endif
                        @if($posting->closes_at)
                        <div class="flex items-center gap-2"><i class="fa-solid fa-calendar w-4 text-slate-400"></i> Closes {{ $posting->closes_at->format('d M Y') }}</div>
                        @endif
                    </div>

                    @if($posting->description)
                    <div class="mt-4">
                        <h2 class="text-sm font-bold text-slate-900">About This Role</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{!! nl2br(e($posting->description)) !!}</p>
                    </div>
                    @endif

                    @if($posting->requirements)
                    <div class="mt-5">
                        <h2 class="text-sm font-bold text-slate-900">Requirements</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{!! nl2br(e($posting->requirements)) !!}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Apply form --}}
            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
                    <h2 class="text-xl font-bold text-slate-900">Apply for this Position</h2>
                    <p class="mt-1 text-sm text-slate-500 mb-6">Complete the form below and our hiring team will review your application.</p>

                    <form method="POST" action="{{ route('jobs.apply', $posting) }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                                <input type="text" name="applicant_name" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none @error('applicant_name') border-rose-500 @enderror"
                                       value="{{ old('applicant_name') }}" required>
                                @error('applicant_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address <span class="text-rose-500">*</span></label>
                                <input type="email" name="applicant_email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none @error('applicant_email') border-rose-500 @enderror"
                                       value="{{ old('applicant_email') }}" required>
                                @error('applicant_email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Phone</label>
                                <input type="text" name="applicant_phone" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none" value="{{ old('applicant_phone') }}">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">How did you hear about this role?</label>
                                <input type="text" name="source" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none" value="{{ old('source') }}" placeholder="e.g. LinkedIn, Referral…">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Resume / CV <span class="font-normal text-slate-500">(PDF, DOC, DOCX — max 5MB)</span></label>
                            <input type="file" name="resume" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm @error('resume') border-rose-500 @enderror" accept=".pdf,.doc,.docx">
                            @error('resume')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Cover Letter</label>
                            <textarea name="cover_letter" rows="5" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none" placeholder="Tell us why you're a great fit…">{{ old('cover_letter') }}</textarea>
                        </div>

                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                            Submit Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
