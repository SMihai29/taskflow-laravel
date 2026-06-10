<x-app-layout>
<x-slot name="pageTitle">📊 Rapoarte & Analize</x-slot>

{{-- BUTON EXPORT PDF --}}
<div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
    <a href="{{ route('reports.pdf') }}"
       style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:12px;background:linear-gradient(135deg,#f43f5e,#ec4899);color:white;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 15px rgba(244,63,94,0.4);"
       onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Exportă Raport PDF
    </a>
</div>

{{-- KPI CARDS --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:24px;">
    <div style="background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:18px;padding:20px;color:white;box-shadow:0 8px 25px rgba(99,102,241,0.3);">
        <div style="font-size:11px;font-weight:700;opacity:0.7;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Total Taskuri</div>
        <div style="font-size:40px;font-weight:900;line-height:1;">{{ $stats['total'] }}</div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">înregistrate</div>
    </div>
    <div style="background:linear-gradient(135deg,#43e97b,#38f9d7);border-radius:18px;padding:20px;color:white;box-shadow:0 8px 25px rgba(67,233,123,0.3);">
        <div style="font-size:11px;font-weight:700;opacity:0.7;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Rată Finalizare</div>
        <div style="font-size:40px;font-weight:900;line-height:1;">{{ $stats['completion_rate'] }}%</div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">{{ $stats['done'] }} din {{ $stats['total'] }}</div>
    </div>
    <div style="background:linear-gradient(135deg,#f093fb,#f5576c);border-radius:18px;padding:20px;color:white;box-shadow:0 8px 25px rgba(240,147,251,0.3);">
        <div style="font-size:11px;font-weight:700;opacity:0.7;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Timp Mediu</div>
        <div style="font-size:40px;font-weight:900;line-height:1;">
            @if($avgCompletionMinutes)
                @if($avgCompletionMinutes >= 60)
                    {{ intdiv($avgCompletionMinutes,60) }}<span style="font-size:18px;">h</span>
                @else
                    {{ $avgCompletionMinutes }}<span style="font-size:18px;">m</span>
                @endif
            @else —
            @endif
        </div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">per task finalizat</div>
    </div>
    <div style="background:linear-gradient(135deg,#fa709a,#fee140);border-radius:18px;padding:20px;color:white;box-shadow:0 8px 25px rgba(250,112,154,0.3);">
        <div style="font-size:11px;font-weight:700;opacity:0.7;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Depășite</div>
        <div style="font-size:40px;font-weight:900;line-height:1;">{{ $overdue->count() }}</div>
        <div style="font-size:12px;opacity:0.65;margin-top:4px;">deadline expirat</div>
    </div>
</div>

{{-- PROGRESS BAR --}}
@if($stats['total'] > 0)
@php $pct = $stats['completion_rate']; @endphp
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

{{-- ROW 2: Grafic bare + Donut --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;">
    <div style="background:white;border-radius:18px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
            <div>
                <div style="font-size:15px;font-weight:700;color:#1e293b;">Activitate Ultimele 14 Zile</div>
                <div style="font-size:12px;color:#94a3b8;margin-top:2px;">Taskuri create vs. finalizate</div>
            </div>
            <div style="display:flex;gap:12px;font-size:11px;">
                <span style="display:flex;align-items:center;gap:4px;color:#64748b;"><span style="width:10px;height:10px;border-radius:2px;background:#6366f1;display:inline-block;"></span>Create</span>
                <span style="display:flex;align-items:center;gap:4px;color:#64748b;"><span style="width:10px;height:10px;border-radius:2px;background:#43e97b;display:inline-block;"></span>Finalizate</span>
            </div>
        </div>
        @php $maxVal = max(1, collect($last14Days)->max(fn($d) => max($d['created'], $d['done']))); @endphp
        <div style="display:flex;align-items:flex-end;gap:6px;height:160px;padding-bottom:24px;border-bottom:2px solid #f1f5f9;">
            @foreach($last14Days as $day)
            @php
                $createdH = $day['created'] > 0 ? max(8, round(($day['created']/$maxVal)*140)) : 0;
                $doneH    = $day['done'] > 0    ? max(8, round(($day['done']/$maxVal)*140))    : 0;
            @endphp
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:2px;height:140px;">
                <div style="display:flex;align-items:flex-end;gap:2px;height:100%;">
                    <div style="width:8px;height:{{ $createdH }}px;background:linear-gradient(180deg,#6366f1,#8b5cf6);border-radius:3px 3px 0 0;" title="{{ $day['created'] }} create"></div>
                    <div style="width:8px;height:{{ $doneH }}px;background:linear-gradient(180deg,#43e97b,#38f9d7);border-radius:3px 3px 0 0;" title="{{ $day['done'] }} finalizate"></div>
                </div>
            </div>
            @endforeach
        </div>
        <div style="display:flex;gap:6px;padding-top:6px;">
            @foreach($last14Days as $day)
            <div style="flex:1;text-align:center;font-size:9px;color:#94a3b8;">{{ $day['date'] }}</div>
            @endforeach
        </div>
    </div>

    <div style="background:white;border-radius:18px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
        <div style="font-size:15px;font-weight:700;color:#1e293b;margin-bottom:4px;">Distribuție Status</div>
        <div style="font-size:12px;color:#94a3b8;margin-bottom:20px;">Proporția fiecărui status</div>
        @php
            $total = max(1, $stats['total']);
            $pPending = round(($stats['pending']/$total)*100);
            $pProgress = round(($stats['in_progress']/$total)*100);
            $pDone = round(($stats['done']/$total)*100);
            $r = 60; $cx = 80; $cy = 80;
            $circ = 2 * M_PI * $r;
            $pendingDash  = ($stats['pending']/$total) * $circ;
            $progressDash = ($stats['in_progress']/$total) * $circ;
            $doneDash     = ($stats['done']/$total) * $circ;
            $pendingOffset  = 0;
            $progressOffset = $circ - $pendingDash;
            $doneOffset     = $circ - $pendingDash - $progressDash;
        @endphp
        <div style="display:flex;justify-content:center;margin-bottom:16px;">
            <svg width="160" height="160" viewBox="0 0 160 160">
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none" stroke="#f1f5f9" stroke-width="22"/>
                @if($stats['done'] > 0)
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none" stroke="#43e97b" stroke-width="22"
                    stroke-dasharray="{{ $doneDash }} {{ $circ - $doneDash }}"
                    stroke-dashoffset="{{ $circ - $doneOffset }}"
                    transform="rotate(-90 {{ $cx }} {{ $cy }})"/>
                @endif
                @if($stats['in_progress'] > 0)
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none" stroke="#4facfe" stroke-width="22"
                    stroke-dasharray="{{ $progressDash }} {{ $circ - $progressDash }}"
                    stroke-dashoffset="{{ $circ - $progressOffset }}"
                    transform="rotate(-90 {{ $cx }} {{ $cy }})"/>
                @endif
                @if($stats['pending'] > 0)
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none" stroke="#f093fb" stroke-width="22"
                    stroke-dasharray="{{ $pendingDash }} {{ $circ - $pendingDash }}"
                    stroke-dashoffset="{{ $circ - $pendingOffset }}"
                    transform="rotate(-90 {{ $cx }} {{ $cy }})"/>
                @endif
                <text x="{{ $cx }}" y="{{ $cy - 6 }}" text-anchor="middle" font-size="20" font-weight="bold" fill="#1e293b">{{ $stats['completion_rate'] }}%</text>
                <text x="{{ $cx }}" y="{{ $cy + 14 }}" text-anchor="middle" font-size="9" fill="#94a3b8">completat</text>
            </svg>
        </div>
        <div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f8fafc;">
                <span style="display:flex;align-items:center;gap:6px;font-size:13px;color:#64748b;"><span style="width:10px;height:10px;border-radius:50%;background:linear-gradient(135deg,#f093fb,#f5576c);display:inline-block;"></span>Pending</span>
                <span style="font-size:13px;font-weight:700;color:#1e293b;">{{ $stats['pending'] }} <span style="font-weight:400;color:#94a3b8;">({{ $pPending }}%)</span></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f8fafc;">
                <span style="display:flex;align-items:center;gap:6px;font-size:13px;color:#64748b;"><span style="width:10px;height:10px;border-radius:50%;background:#4facfe;display:inline-block;"></span>În Lucru</span>
                <span style="font-size:13px;font-weight:700;color:#1e293b;">{{ $stats['in_progress'] }} <span style="font-weight:400;color:#94a3b8;">({{ $pProgress }}%)</span></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;">
                <span style="display:flex;align-items:center;gap:6px;font-size:13px;color:#64748b;"><span style="width:10px;height:10px;border-radius:50%;background:#43e97b;display:inline-block;"></span>Finalizate</span>
                <span style="font-size:13px;font-weight:700;color:#1e293b;">{{ $stats['done'] }} <span style="font-weight:400;color:#94a3b8;">({{ $pDone }}%)</span></span>
            </div>
        </div>
    </div>
</div>

{{-- ROW 3: Performanta + Durata + Depășite --}}
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:20px;">
    <div style="background:white;border-radius:18px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
        <div style="font-size:15px;font-weight:700;color:#1e293b;margin-bottom:4px;">⚡ Performanță</div>
        <div style="font-size:12px;color:#94a3b8;margin-bottom:16px;">Finalizate în timp vs. depășite</div>
        @php $totalPerf = max(1, $onTime + $late); @endphp
        <div style="text-align:center;margin-bottom:12px;">
            <div style="font-size:36px;font-weight:900;color:#43e97b;">{{ $onTime }}</div>
            <div style="font-size:12px;color:#64748b;">în timp estimat</div>
        </div>
        <div style="height:10px;background:#f1f5f9;border-radius:999px;overflow:hidden;margin-bottom:8px;">
            <div style="height:100%;width:{{ round(($onTime/$totalPerf)*100) }}%;background:linear-gradient(90deg,#43e97b,#38f9d7);border-radius:999px;"></div>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:12px;color:#94a3b8;">
            <span>✅ {{ $onTime }} în timp</span>
            <span>⚠️ {{ $late }} depășite</span>
        </div>
    </div>

    <div style="background:white;border-radius:18px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
        <div style="font-size:15px;font-weight:700;color:#1e293b;margin-bottom:4px;">🕐 Durate Estimate</div>
        <div style="font-size:12px;color:#94a3b8;margin-bottom:16px;">Distribuția intervalelor</div>
        @php
            $durRows = [
                ['label'=>'Sub 30 min','val'=>$durationDist['sub30'],'color'=>'linear-gradient(90deg,#43e97b,#38f9d7)'],
                ['label'=>'30 - 60 min','val'=>$durationDist['30_60'],'color'=>'linear-gradient(90deg,#4facfe,#00f2fe)'],
                ['label'=>'1h - 3h','val'=>$durationDist['1_3h'],'color'=>'linear-gradient(90deg,#6366f1,#8b5cf6)'],
                ['label'=>'Peste 3h','val'=>$durationDist['peste3'],'color'=>'linear-gradient(90deg,#f093fb,#f5576c)'],
                ['label'=>'Nesetat','val'=>$durationDist['neset'],'color'=>'#e2e8f0'],
            ];
            $maxDur = max(1, collect($durRows)->max('val'));
        @endphp
        @foreach($durRows as $row)
        <div style="margin-bottom:10px;">
            <div style="display:flex;justify-content:space-between;font-size:12px;color:#64748b;margin-bottom:3px;">
                <span>{{ $row['label'] }}</span><span style="font-weight:700;color:#1e293b;">{{ $row['val'] }}</span>
            </div>
            <div style="height:7px;background:#f1f5f9;border-radius:999px;overflow:hidden;">
                <div style="height:100%;width:{{ $row['val']>0?max(4,round(($row['val']/$maxDur)*100)):0 }}%;background:{{ $row['color'] }};border-radius:999px;"></div>
            </div>
        </div>
        @endforeach
    </div>

    <div style="background:white;border-radius:18px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
        <div style="font-size:15px;font-weight:700;color:#1e293b;margin-bottom:4px;">🚨 Depășite Deadline</div>
        <div style="font-size:12px;color:#94a3b8;margin-bottom:16px;">Taskuri neîncheiate la timp</div>
        @forelse($overdue as $task)
        <div style="padding:10px 12px;background:#fff1f2;border-radius:10px;margin-bottom:8px;border-left:3px solid #f43f5e;">
            <div style="font-size:13px;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $task->title }}</div>
            <div style="font-size:11px;color:#f43f5e;margin-top:2px;">📅 {{ $task->deadline->format('d.m.Y H:i') }} · {{ $task->deadline->diffForHumans() }}</div>
        </div>
        @empty
        <div style="text-align:center;padding:24px 0;">
            <div style="font-size:32px;margin-bottom:8px;">🎉</div>
            <div style="font-size:13px;color:#64748b;font-weight:600;">Niciun deadline depășit!</div>
        </div>
        @endforelse
    </div>
</div>

{{-- ROW 4: Ultimele finalizate --}}
<div style="background:white;border-radius:18px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);border:1px solid #f1f5f9;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
        <div>
            <div style="font-size:15px;font-weight:700;color:#1e293b;">✅ Ultimele Taskuri Finalizate</div>
            <div style="font-size:12px;color:#94a3b8;margin-top:2px;">Cele mai recente 5 completate</div>
        </div>
        <a href="{{ route('tasks.index', ['status'=>'done']) }}" style="font-size:13px;color:#6366f1;font-weight:600;text-decoration:none;">Vezi toate →</a>
    </div>
    @forelse($recentDone as $task)
    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f8fafc;">
        <div style="display:flex;align-items:center;gap:12px;flex:1;min-width:0;">
            <div style="width:32px;height:32px;border-radius:10px;background:linear-gradient(135deg,#43e97b,#38f9d7);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:white;font-weight:700;">✓</div>
            <div style="min-width:0;">
                <div style="font-size:13px;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $task->title }}</div>
                <div style="font-size:11px;color:#94a3b8;margin-top:2px;">
                    Finalizat {{ $task->completed_at ? $task->completed_at->diffForHumans() : 'recent' }}
                    @if($task->duration_minutes) · Estimat: {{ $task->duration_label }} @endif
                </div>
            </div>
        </div>
        @if($task->started_at && $task->completed_at)
        @php $actualMin = $task->started_at->diffInMinutes($task->completed_at); @endphp
        <div style="text-align:right;flex-shrink:0;margin-left:16px;">
            <div style="font-size:12px;font-weight:700;color:{{ $task->duration_minutes && $actualMin > $task->duration_minutes ? '#f43f5e' : '#43e97b' }};">
                {{ $actualMin >= 60 ? intdiv($actualMin,60).'h '.($actualMin%60).'min' : $actualMin.'min' }}
            </div>
            <div style="font-size:10px;color:#94a3b8;">timp real</div>
        </div>
        @endif
    </div>
    @empty
    <div style="text-align:center;padding:32px;color:#94a3b8;font-size:14px;">Niciun task finalizat încă.</div>
    @endforelse
</div>

</x-app-layout>