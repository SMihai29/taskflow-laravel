<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Raport TaskFlow</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: sans-serif; font-size: 13px; color: #1e293b; background: white; }

        /* HEADER */
        .header {
            background: #6366f1;
            color: white;
            padding: 28px 32px;
            margin-bottom: 24px;
        }
        .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
        .logo { font-size: 26px; font-weight: 900; letter-spacing: -0.5px; }
        .logo span { color: #c4b5fd; }
        .header-meta { text-align: right; font-size: 11px; opacity: 0.85; line-height: 1.8; }
        .header-subtitle { font-size: 13px; opacity: 0.75; margin-top: 6px; }

        /* SECTIUNI */
        .section { margin-bottom: 22px; padding: 0 32px; }
        .section-title {
            font-size: 14px; font-weight: 800; color: #6366f1;
            text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 2px solid #e0e7ff;
            padding-bottom: 6px; margin-bottom: 14px;
        }

        /* KPI GRID */
        .kpi-grid { display: flex; gap: 12px; margin-bottom: 4px; }
        .kpi-card {
            flex: 1; border-radius: 10px; padding: 14px 16px;
            text-align: center; color: white;
        }
        .kpi-card.purple { background: #6366f1; }
        .kpi-card.green  { background: #10b981; }
        .kpi-card.pink   { background: #ec4899; }
        .kpi-card.orange { background: #f59e0b; }
        .kpi-number { font-size: 32px; font-weight: 900; line-height: 1; }
        .kpi-label  { font-size: 10px; opacity: 0.85; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }

        /* BARA PROGRES */
        .progress-wrap { background: #f1f5f9; border-radius: 999px; height: 10px; overflow: hidden; margin: 6px 0; }
        .progress-bar  { height: 100%; border-radius: 999px; background: #6366f1; }

        /* TABEL */
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        thead tr { background: #6366f1; color: white; }
        thead th { padding: 10px 12px; text-align: left; font-weight: 700; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:nth-child(odd)  { background: white; }
        tbody td { padding: 9px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }

        /* BADGE */
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; color: white; }
        .badge-pending  { background: #ec4899; }
        .badge-progress { background: #3b82f6; }
        .badge-done     { background: #10b981; }

        /* STATISTICA RAND */
        .stat-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f1f5f9; }
        .stat-label { font-size: 12px; color: #64748b; }
        .stat-val   { font-size: 13px; font-weight: 700; color: #1e293b; }

        /* DONUT PLACEHOLDER */
        .dist-row { margin-bottom: 10px; }
        .dist-label { display: flex; justify-content: space-between; font-size: 12px; color: #64748b; margin-bottom: 3px; }
        .dist-bar-wrap { background: #f1f5f9; border-radius: 999px; height: 8px; overflow: hidden; }
        .dist-bar { height: 100%; border-radius: 999px; }

        /* ALERTA ROSIE */
        .overdue-item { background: #fff1f2; border-left: 3px solid #f43f5e; padding: 8px 12px; border-radius: 6px; margin-bottom: 8px; }
        .overdue-title { font-size: 12px; font-weight: 600; color: #1e293b; }
        .overdue-date  { font-size: 11px; color: #f43f5e; margin-top: 2px; }

        /* FOOTER */
        .footer {
            margin-top: 28px; padding: 16px 32px;
            border-top: 2px solid #e0e7ff;
            display: flex; justify-content: space-between;
            font-size: 10px; color: #94a3b8;
        }

        /* PAGE BREAK */
        .page-break { page-break-after: always; }

        /* TWO COL */
        .two-col { display: flex; gap: 16px; }
        .col { flex: 1; }

        .card { background: #f8fafc; border-radius: 10px; padding: 16px; margin-bottom: 12px; border: 1px solid #e2e8f0; }
        .card-title { font-size: 12px; font-weight: 700; color: #6366f1; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
    </style>
</head>
<body>

{{-- ===== HEADER ===== --}}
<div class="header">
    <div class="header-top">
        <div>
            <div class="logo">Task<span>Flow</span></div>
            <div class="header-subtitle">Raport de activitate generat automat</div>
        </div>
        <div class="header-meta">
            <div><strong>Utilizator:</strong> {{ $user->name }}</div>
            <div><strong>Email:</strong> {{ $user->email }}</div>
            <div><strong>Generat:</strong> {{ $generatedAt }}</div>
        </div>
    </div>
</div>

{{-- ===== PAGINA 1 ===== --}}

{{-- KPI --}}
<div class="section">
    <div class="section-title">Statistici</div>
    <div class="kpi-grid">
        <div class="kpi-card purple">
            <div class="kpi-number">{{ $stats['total'] }}</div>
            <div class="kpi-label">Total Taskuri</div>
        </div>
        <div class="kpi-card green">
            <div class="kpi-number">{{ $stats['completion_rate'] }}%</div>
            <div class="kpi-label">Rata Finalizare</div>
        </div>
        <div class="kpi-card pink">
            <div class="kpi-number">
                @if($avgCompletionMinutes)
                    {{ $avgCompletionMinutes >= 60 ? intdiv($avgCompletionMinutes,60).'h '.($avgCompletionMinutes%60).'m' : $avgCompletionMinutes.'m' }}
                @else — @endif
            </div>
            <div class="kpi-label">Timp Mediu/Task</div>
        </div>
        <div class="kpi-card orange">
            <div class="kpi-number">{{ $overdue->count() }}</div>
            <div class="kpi-label">Deadline-uri Depasite</div>
        </div>
    </div>
</div>

{{-- Progres general --}}
<div class="section">
    <div class="card">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
            <span style="font-size:13px;font-weight:700;color:#1e293b;">Progres General</span>
            <span style="font-size:13px;font-weight:800;color:#6366f1;">{{ $stats['done'] }} / {{ $stats['total'] }} taskuri finalizate</span>
        </div>
        <div class="progress-wrap">
            <div class="progress-bar" style="width:{{ $stats['completion_rate'] }}%;"></div>
        </div>
        <div style="display:flex;gap:20px;margin-top:8px;">
            <span style="font-size:11px;color:#ec4899;"> Pending: {{ $stats['pending'] }}</span>
            <span style="font-size:11px;color:#3b82f6;"> In Lucru: {{ $stats['in_progress'] }}</span>
            <span style="font-size:11px;color:#10b981;"> Finalizate: {{ $stats['done'] }}</span>
        </div>
    </div>
</div>

{{-- TWO COLS: Distributie + Performanta --}}
<div class="section">
    <div class="two-col">

        {{-- Distributie durata --}}
        <div class="col">
            <div class="card">
                <div class="card-title"> Intervale de finalizare </div>
                @php
                    $durRows = [
                        ['label'=>'Sub 30 min','val'=>$durationDist['sub30'],'color'=>'#10b981'],
                        ['label'=>'30 - 60 min','val'=>$durationDist['30_60'],'color'=>'#3b82f6'],
                        ['label'=>'1h - 3h','val'=>$durationDist['1_3h'],'color'=>'#6366f1'],
                        ['label'=>'Peste 3h','val'=>$durationDist['peste3'],'color'=>'#ec4899'],
                        ['label'=>'Nesetat','val'=>$durationDist['neset'],'color'=>'#94a3b8'],
                    ];
                    $maxDur = max(1, collect($durRows)->max('val'));
                @endphp
                @foreach($durRows as $row)
                <div class="dist-row">
                    <div class="dist-label">
                        <span>{{ $row['label'] }}</span>
                        <span style="font-weight:700;color:#1e293b;">{{ $row['val'] }}</span>
                    </div>
                    <div class="dist-bar-wrap">
                        <div class="dist-bar" style="width:{{ $row['val']>0 ? max(3,round(($row['val']/$maxDur)*100)) : 0 }}%;background:{{ $row['color'] }};"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Performanta --}}
        <div class="col">
            <div class="card">
                <div class="card-title">Performanta taskuri</div>
                @php $totalPerf = max(1, $onTime + $late); @endphp
                <div style="text-align:center;padding:8px 0 12px;">
                    <div style="font-size:30px;font-weight:900;color:#10b981;">{{ $onTime }}</div>
                    <div style="font-size:11px;color:#64748b;">taskuri finalizate în timp</div>
                </div>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width:{{ round(($onTime/$totalPerf)*100) }}%;background:#10b981;"></div>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:8px;">
                    <span style="font-size:11px;color:#10b981;">La timp: {{ $onTime }}</span>
                    <span style="font-size:11px;color:#f43f5e;">Depasite: {{ $late }}</span>
                </div>

                <div style="margin-top:14px;border-top:1px solid #e2e8f0;padding-top:12px;">
                    <div class="card-title">Deadline Depasit </div>
                    @forelse($overdue->take(3) as $task)
                    <div class="overdue-item">
                        <div class="overdue-title">{{ $task->title }}</div>
                        <div class="overdue-date">📅 {{ $task->deadline->format('d.m.Y H:i') }} · {{ $task->deadline->diffForHumans() }}</div>
                    </div>
                    @empty
                    <div style="text-align:center;padding:8px;font-size:12px;color:#10b981;font-weight:600;">Niciun deadline depasit!</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
{{-- ===== LISTA COMPLETA ===== --}}

<div class="section">
    <div class="section-title">Toate Taskurile ({{ $allTasks->count() }})</div>
    <table>
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:30%;">Titlu</th>
                <th style="width:12%;">Status</th>
                <th style="width:13%;">Durata Est.</th>
                <th style="width:15%;">Deadline</th>
                <th style="width:13%;">Inceput</th>
                <th style="width:12%;">Timp Real</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allTasks as $i => $task)
            <tr>
                <td style="color:#94a3b8;font-size:11px;">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight:600;{{ $task->status==='done' ? 'text-decoration:line-through;color:#94a3b8;' : '' }}">
                        {{ Str::limit($task->title, 40) }}
                    </div>
                    @if($task->description)
                    <div style="font-size:10px;color:#94a3b8;margin-top:2px;">{{ Str::limit($task->description, 50) }}</div>
                    @endif
                </td>
                <td>
                    @if($task->status==='pending')
                        <span class="badge badge-pending">Pending</span>
                    @elseif($task->status==='in_progress')
                        <span class="badge badge-progress">În Lucru</span>
                    @else
                        <span class="badge badge-done">Done</span>
                    @endif
                </td>
                <td style="font-size:11px;color:#6366f1;font-weight:600;">
                    {{ $task->duration_minutes ? $task->duration_label : '—' }}
                </td>
                <td style="font-size:11px;color:{{ $task->deadline && $task->deadline->isPast() && $task->status!=='done' ? '#f43f5e' : '#64748b' }};">
                    {{ $task->deadline ? $task->deadline->format('d.m.Y H:i') : '—' }}
                </td>
                <td style="font-size:11px;color:#64748b;">
                    {{ $task->started_at ? $task->started_at->format('d.m.Y H:i') : '—' }}
                </td>
                <td style="font-size:11px;">
                    @if($task->started_at && $task->completed_at)
                        @php $actualMin = $task->started_at->diffInMinutes($task->completed_at); @endphp
                        <span style="color:{{ $task->duration_minutes && $actualMin > $task->duration_minutes ? '#f43f5e' : '#10b981' }};font-weight:700;">
                            {{ $actualMin >= 60 ? intdiv($actualMin,60).'h '.($actualMin%60).'m' : $actualMin.'m' }}
                        </span>
                    @elseif($task->started_at)
                        <span style="color:#3b82f6;">în curs</span>
                    @else
                        —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- ===== FOOTER ===== --}}
<div class="footer">
    <span>TaskFlow — Sistem de Management al Taskurilor</span>
    <span>Raport generat: {{ $generatedAt }} · {{ $user->name }}</span>
</div>

</body>
</html>