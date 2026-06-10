<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskFlow</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" style="background:#f1f5f9;">

<div style="display:flex;min-height:100vh;">

    {{-- SIDEBAR --}}
    <aside style="width:240px;min-height:100vh;background:linear-gradient(160deg,#6366f1 0%,#8b5cf6 50%,#a855f7 100%);position:fixed;left:0;top:0;z-index:50;display:flex;flex-direction:column;box-shadow:4px 0 20px rgba(99,102,241,0.3);">

        <div style="padding:24px 20px;border-bottom:1px solid rgba(255,255,255,0.15);">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:40px;height:40px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <svg style="width:22px;height:22px;" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <div style="color:white;font-weight:800;font-size:18px;line-height:1.2;">TaskFlow</div>
                    <div style="color:rgba(255,255,255,0.6);font-size:11px;">Master Project</div>
                </div>
            </div>
        </div>

        @auth
        <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.15);">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#f093fb,#f5576c);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:14px;flex-shrink:0;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div style="min-width:0;">
                    <div style="color:white;font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->name }}</div>
                    <div style="color:rgba(255,255,255,0.5);font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </div>

        <nav style="flex:1;padding:16px 12px;">

            {{-- Sectiunea TASKURI --}}
            <div style="font-size:10px;font-weight:700;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:1.5px;padding:0 12px;margin-bottom:8px;">Taskuri</div>

            @php
                $navLinks = [
                    ['route'=>'tasks.index','params'=>[],'icon'=>'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z','label'=>'Dashboard'],
                    ['route'=>'tasks.index','params'=>['status'=>'pending'],'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','label'=>'⏳ Pending'],
                    ['route'=>'tasks.index','params'=>['status'=>'in_progress'],'icon'=>'M13 10V3L4 14h7v7l9-11h-7z','label'=>'⚡ În Lucru'],
                    ['route'=>'tasks.index','params'=>['status'=>'done'],'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','label'=>'✅ Finalizate'],
                    ['route'=>'tasks.create','params'=>[],'icon'=>'M12 4v16m8-8H4','label'=>'➕ Task Nou'],
                ];
            @endphp

            @foreach($navLinks as $link)
            @php
                $isActive = request()->routeIs($link['route']) && request('status','') === ($link['params']['status'] ?? '');
            @endphp
            <a href="{{ route($link['route'], $link['params']) }}"
               style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;color:rgba(255,255,255,0.85);font-size:13px;font-weight:500;text-decoration:none;margin-bottom:2px;{{ $isActive ? 'background:rgba(255,255,255,0.2);font-weight:700;' : '' }}"
               onmouseover="this.style.background='rgba(255,255,255,0.15)'"
               onmouseout="this.style.background='{{ $isActive ? 'rgba(255,255,255,0.2)' : 'transparent' }}'">
                <svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/>
                </svg>
                {{ $link['label'] }}
            </a>
            @endforeach

            {{-- Sectiunea ANALIZE --}}
            <div style="font-size:10px;font-weight:700;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:1.5px;padding:0 12px;margin:16px 0 8px;">Analize</div>

            @php $reportActive = request()->routeIs('reports.index'); @endphp
            <a href="{{ route('reports.index') }}"
               style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;color:rgba(255,255,255,0.85);font-size:13px;font-weight:500;text-decoration:none;margin-bottom:2px;{{ $reportActive ? 'background:rgba(255,255,255,0.2);font-weight:700;' : '' }}"
               onmouseover="this.style.background='rgba(255,255,255,0.15)'"
               onmouseout="this.style.background='{{ $reportActive ? 'rgba(255,255,255,0.2)' : 'transparent' }}'">
                <svg style="width:17px;height:17px;flex-shrink:0;" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Rapoarte & Analize
            </a>
        </nav>

        <div style="padding:12px;border-top:1px solid rgba(255,255,255,0.15);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;color:rgba(255,255,255,0.7);font-size:13px;font-weight:500;background:none;border:none;cursor:pointer;text-align:left;"
                    onmouseover="this.style.background='rgba(255,255,255,0.1)'"
                    onmouseout="this.style.background='none'">
                    <svg style="width:17px;height:17px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Deconectare
                </button>
            </form>
        </div>
        @endauth
    </aside>

    {{-- MAIN --}}
    <div style="flex:1;margin-left:240px;display:flex;flex-direction:column;min-height:100vh;">
        <header style="background:white;border-bottom:1px solid #e2e8f0;padding:14px 32px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
            <div style="font-size:18px;font-weight:700;color:#1e293b;">
                @isset($pageTitle){{ $pageTitle }}@endisset
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-size:12px;color:#94a3b8;">{{ now()->format('d M Y, H:i') }}</span>
                @auth
                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#f093fb,#f5576c);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:12px;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                @endauth
            </div>
        </header>
        <main style="flex:1;padding:32px;">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>