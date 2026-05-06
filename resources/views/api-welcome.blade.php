<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduEurope API | Operational</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-outfit { font-family: 'Outfit', sans-serif; }
        .gradient-text {
            background: linear-gradient(135deg, #0A58CA 0%, #10B981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 overflow-hidden relative">
    <!-- Background Decor -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-500/10 rounded-full blur-[100px]"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="max-w-xl w-full bg-white rounded-[48px] p-12 shadow-2xl shadow-slate-200/50 border border-slate-100 text-center relative z-10">
        <!-- Icon -->
        <div class="w-20 h-20 bg-blue-600 rounded-3xl flex items-center justify-center text-white mx-auto mb-8 shadow-xl shadow-blue-600/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>

        <h1 class="text-4xl font-extrabold font-outfit text-slate-900 mb-4 tracking-tight">
            Education <span class="gradient-text">Ecosystem</span>
        </h1>
        
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-bold border border-emerald-100 mb-8">
            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
            API System Operational
        </div>

        <p class="text-slate-500 leading-relaxed mb-10">
            You have reached the core API engine of the European Education Ecosystem. The frontend interface is currently decoupled for maximum performance.
        </p>

        <div class="space-y-4">
            <a href="http://localhost:3000" class="block w-full py-4 bg-blue-600 text-white rounded-2xl font-bold shadow-lg shadow-blue-600/20 hover:scale-[1.02] active:scale-[0.98] transition-all">
                Launch Frontend Platform
            </a>
            <a href="http://localhost:3000" class="block w-full py-4 bg-green-600 text-white rounded-2xl font-bold shadow-lg shadow-green-600/20 hover:scale-[1.02] active:scale-[0.98] transition-all">
                🎓 Open EduEurope Platform
            </a>
            <a href="/api/v1/countries" class="block w-full py-4 bg-slate-50 text-slate-600 border border-slate-100 rounded-2xl font-bold hover:bg-slate-100 transition-all">
                View API Documentation
            </a>
        </div>

        <div class="mt-12 pt-8 border-t border-slate-50 text-[10px] text-slate-400 uppercase font-bold tracking-widest">
            Powered by Laravel v11.x & Gemini AI
        </div>
    </div>
</body>
</html>
