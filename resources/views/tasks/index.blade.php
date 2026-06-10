<x-app-layout>
<x-slot name="pageTitle">📊 Dashboard TaskFlow</x-slot>

@if(session('success'))
<div style="background:#f0fdf4;border:1px solid #86efac;color:#16a34a;padding:12px 18px;border-radius:12px;margin-bottom:20px;display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;">
    {{ session('success') }}
</div>
@endif

{{-- STAT CARDS --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:24px;">
    <div style="background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:18px;padding:22px;color:white;box-shadow:0 8px 25px rgba(99,102,241,0.35);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
            <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:0.75;">Total</span>
            <span style="font-size:22px;">📋</span>
        </div>
        <div style="font-size:44px;font-weight:900;line-height:1;">{{ $stats['total'] }}</div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">taskuri înregistrate</div>
    </div>
    <div style="background:linear-gradient(135deg,#f093fb,#f5576c);border-radius:18px;padding:22px;color:white;box-shadow:0 8px 25px rgba(240,147,251,0.35);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
            <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:0.75;">Pending</span>
            <span style="font-size:22px;">⏳</span>
        </div>
        <div style="font-size:44px;font-weight:900;line-height:1;">{{ $stats['pending'] }}</div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">în așteptare</div>
    </div>
    <div style="background:linear-gradient(135deg,#4facfe,#00f2fe);border-radius:18px;padding:22px;color:white;box-shadow:0 8px 25px rgba(79,172,254,0.35);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
            <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:0.75;">În Lucru</span>
            <span style="font-size:22px;">⚡</span>
        </div>
        <div style="font-size:44px;font-weight:900;line-height:1;">{{ $stats['in_progress'] }}</div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">în desfășurare</div>
    </div>
    <div style="background:linear-gradient(135deg,#43e97b,#38f9d7);border-radius:18px;padding:22px;color:white;box-shadow:0 8px 25px rgba(67,233,123,0.35);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
            <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:0.75;">Finalizate</span>
            <span style="font-size:22px;">✅</span>
        </div>
        <div style="font-size:44px;font-weight:900;line-height:1;">{{ $stats['done'] }}</div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">completate</div>
    </div>
</div>

{{-- PROGRESS BAR --}}
@if($stats['total'] > 0)
@php $pct = round(($stats['done'] / $stats['total']) * 100); @endphp
<div style="background:white;border-radius:16px;padding:20px 24px;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <span style="font-size:14px;font-weight:600;color:#334155;">Progres General</span>
        <span style="font-size:14px;font-weight:800;color:#6366f1;">{{ $pct }}% completat</span>
    </div>
    <div style="height:10px;background:#f1f5f9;border-radius:999px;overflow:hidden;">
        <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,#6366f1,#a855f7);border-radius:999px;"></div>
    </div>
    <div style="display:flex;gap:20px;margin-top:10px;">
        <span style="font-size:12px;color:#94a3b8;">⏳ {{ $stats['pending'] }} pending</span>
        <span style="font-size:12px;color:#94a3b8;">⚡ {{ $stats['in_progress'] }} în lucru</span>
        <span style="font-size:12px;color:#94a3b8;">✅ {{ $stats['done'] }} finalizate</span>
    </div>
</div>
@endif

{{-- FILTRE + BUTON NOU --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:12px;">
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @php $cur = request('status',''); @endphp
        <a href="{{ route('tasks.index') }}" style="padding:7px 16px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;border:2px solid;{{ $cur==='' ? 'background:#6366f1;color:white;border-color:#6366f1;' : 'background:white;color:#64748b;border-color:#e2e8f0;' }}">Toate ({{ $stats['total'] }})</a>
        <a href="{{ route('tasks.index', ['status'=>'pending']) }}" style="padding:7px 16px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;border:2px solid;{{ $cur==='pending' ? 'background:linear-gradient(135deg,#f093fb,#f5576c);color:white;border-color:transparent;' : 'background:white;color:#64748b;border-color:#e2e8f0;' }}">⏳ Pending</a>
        <a href="{{ route('tasks.index', ['status'=>'in_progress']) }}" style="padding:7px 16px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;border:2px solid;{{ $cur==='in_progress' ? 'background:linear-gradient(135deg,#4facfe,#00f2fe);color:white;border-color:transparent;' : 'background:white;color:#64748b;border-color:#e2e8f0;' }}">⚡ În Lucru</a>
        <a href="{{ route('tasks.index', ['status'=>'done']) }}" style="padding:7px 16px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;border:2px solid;{{ $cur==='done' ? 'background:linear-gradient(135deg,#43e97b,#38f9d7);color:white;border-color:transparent;' : 'background:white;color:#64748b;border-color:#e2e8f0;' }}">✅ Finalizate</a>
    </div>
    <a href="{{ route('tasks.create') }}" style="padding:10px 20px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 15px rgba(99,102,241,0.4);">
        ➕ Task Nou
    </a>
</div>

{{-- LISTA TASKURI --}}
<div style="background:white;border-radius:18px;box-shadow:0 2px 12px rgba(0,0,0,0.07);border:1px solid #f1f5f9;overflow:hidden;">
    @forelse($tasks as $task)
    <div style="padding:16px 20px;border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background='white'">

        {{-- Rand principal --}}
        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;">
            <div style="display:flex;align-items:center;gap:12px;flex:1;min-width:0;">
                {{-- Dot status --}}
                @if($task->status==='pending')
                    <div style="width:12px;height:12px;border-radius:50%;background:linear-gradient(135deg,#f093fb,#f5576c);flex-shrink:0;"></div>
                @elseif($task->status==='in_progress')
                    <div style="width:12px;height:12px;border-radius:50%;background:linear-gradient(135deg,#4facfe,#00f2fe);flex-shrink:0;"></div>
                @else
                    <div style="width:12px;height:12px;border-radius:50%;background:linear-gradient(135deg,#43e97b,#38f9d7);flex-shrink:0;"></div>
                @endif

                <div style="min-width:0;flex:1;">
                    <div style="font-size:14px;font-weight:700;color:{{ $task->status==='done' ? '#94a3b8' : '#1e293b' }};{{ $task->status==='done' ? 'text-decoration:line-through;' : '' }}white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $task->title }}
                    </div>
                    @if($task->description)
                    <div style="font-size:12px;color:#94a3b8;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $task->description }}</div>
                    @endif
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                {{-- Badge status --}}
                @if($task->status==='pending')
                    <span style="padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;color:white;background:linear-gradient(135deg,#f093fb,#f5576c);">Pending</span>
                @elseif($task->status==='in_progress')
                    <span style="padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;color:white;background:linear-gradient(135deg,#4facfe,#00f2fe);">În Lucru</span>
                @else
                    <span style="padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;color:white;background:linear-gradient(135deg,#43e97b,#38f9d7);">✓ Done</span>
                @endif

                {{-- Durata --}}
                @if($task->duration_minutes)
                <span style="font-size:11px;color:#6366f1;background:#eef2ff;padding:4px 10px;border-radius:8px;font-weight:600;">
                    🕐 {{ $task->duration_label }}
                </span>
                @endif

                {{-- Deadline --}}
                @if($task->deadline)
                <span style="font-size:11px;color:#64748b;background:#f8fafc;padding:4px 10px;border-radius:8px;border:1px solid #e2e8f0;">
                    📅 {{ $task->deadline->format('d.m.Y') }}
                </span>
                @endif

                {{-- BUTON AVANSARE STATUS --}}
                @if($task->status === 'pending')
                <form action="{{ route('tasks.advance', $task) }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="padding:6px 14px;border-radius:8px;background:linear-gradient(135deg,#4facfe,#00f2fe);color:white;font-size:12px;font-weight:700;border:none;cursor:pointer;box-shadow:0 3px 10px rgba(79,172,254,0.4);"
                        onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                        ▶ Începe
                    </button>
                </form>
                @elseif($task->status === 'in_progress')
                <form action="{{ route('tasks.advance', $task) }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="padding:6px 14px;border-radius:8px;background:linear-gradient(135deg,#43e97b,#38f9d7);color:white;font-size:12px;font-weight:700;border:none;cursor:pointer;box-shadow:0 3px 10px rgba(67,233,123,0.4);"
                        onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                        ✓ Finalizează
                    </button>
                </form>
                @endif

                {{-- Edit + Delete --}}
                <a href="{{ route('tasks.edit', $task) }}" style="padding:6px 12px;border-radius:8px;background:#f1f5f9;color:#6366f1;font-size:12px;font-weight:600;text-decoration:none;border:1px solid #e2e8f0;">✏️ Edit</a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="margin:0;" onsubmit="return confirm('Ștergi taskul?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding:6px 12px;border-radius:8px;background:#fff1f2;color:#f43f5e;font-size:12px;font-weight:600;border:1px solid #fecdd3;cursor:pointer;">🗑️</button>
                </form>
            </div>
        </div>

        {{-- Bara progres timp (doar pentru in_progress cu durata setata) --}}
        @if($task->status === 'in_progress' && $task->duration_minutes && $task->started_at)
        @php $prog = $task->progress_percent; @endphp
        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                <span style="font-size:11px;color:#64748b;font-weight:600;">
                    ⏱ Timp scurs: {{ $task->elapsed }} / {{ $task->duration_label }}
                </span>
                <span style="font-size:11px;font-weight:700;color:{{ $prog >= 100 ? '#ef4444' : '#6366f1' }};">{{ $prog }}%</span>
            </div>
            <div style="height:6px;background:#f1f5f9;border-radius:999px;overflow:hidden;">
                <div style="height:100%;width:{{ $prog }}%;background:{{ $prog >= 100 ? 'linear-gradient(90deg,#f43f5e,#fb923c)' : 'linear-gradient(90deg,#4facfe,#00f2fe)' }};border-radius:999px;transition:width 0.3s;"></div>
            </div>
            @if($task->deadline)
            <div style="font-size:11px;color:#94a3b8;margin-top:5px;">
                📅 Deadline: {{ $task->deadline->format('d.m.Y H:i') }}
            </div>
            @endif
        </div>
        @endif

    </div>
    @empty
    <div style="padding:60px 20px;text-align:center;">
        <div style="font-size:52px;margin-bottom:12px;">📭</div>
        <div style="font-size:15px;font-weight:600;color:#64748b;">Niciun task găsit</div>
        <div style="font-size:13px;color:#94a3b8;margin-top:4px;">Creează primul task pentru a începe</div>
        <a href="{{ route('tasks.create') }}" style="margin-top:16px;display:inline-block;padding:10px 24px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;font-size:13px;font-weight:700;text-decoration:none;">
            ➕ Creează Task
        </a>
    </div>
    @endforelse
</div>

</x-app-layout>