<x-app-layout>
<x-slot name="pageTitle">✏️ Editează Task</x-slot>

<div style="max-width:680px;margin:0 auto;">
    @php
        $grad = $task->status==='done' ? 'linear-gradient(135deg,#43e97b,#38f9d7)' : ($task->status==='in_progress' ? 'linear-gradient(135deg,#4facfe,#00f2fe)' : 'linear-gradient(135deg,#f093fb,#f5576c)');
        $shadow = $task->status==='done' ? 'rgba(67,233,123,0.35)' : ($task->status==='in_progress' ? 'rgba(79,172,254,0.35)' : 'rgba(240,147,251,0.35)');
    @endphp
    <div style="background:{{ $grad }};border-radius:20px;padding:28px 32px;margin-bottom:24px;color:white;box-shadow:0 12px 40px {{ $shadow }};position:relative;overflow:hidden;">
        <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
        <div style="position:relative;z-index:1;">
            <div style="font-size:11px;font-weight:700;opacity:0.75;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">
                Status: {{ $task->status === 'pending' ? 'Pending' : ($task->status === 'in_progress' ? 'În Lucru' : 'Finalizat') }}
            </div>
            <div style="font-size:20px;font-weight:900;">{{ $task->title }}</div>
            <div style="font-size:12px;opacity:0.7;margin-top:6px;">
                Creat {{ $task->created_at->diffForHumans() }}
                @if($task->duration_minutes) · Durată: {{ $task->duration_label }} @endif
                @if($task->deadline) · Deadline: {{ $task->deadline->format('d.m.Y H:i') }} @endif
            </div>
        </div>
    </div>

    <div style="background:white;border-radius:20px;padding:32px;box-shadow:0 4px 20px rgba(0,0,0,0.07);border:1px solid #f1f5f9;">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf @method('PATCH')

            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">📝 Titlu Task <span style="color:#ef4444;">*</span></label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}"
                       required autofocus
                       style="width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:12px 16px;font-size:14px;outline:none;box-sizing:border-box;font-family:inherit;"
                       onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
                @error('title')<p style="color:#ef4444;font-size:12px;margin-top:6px;">⚠️ {{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">📄 Descriere</label>
                <textarea name="description" rows="3"
                          style="width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:12px 16px;font-size:14px;outline:none;resize:vertical;font-family:inherit;box-sizing:border-box;"
                          onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">{{ old('description', $task->description) }}</textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">📅 Deadline (dată și oră)</label>
                <input type="datetime-local" name="deadline"
                       value="{{ old('deadline', $task->deadline ? $task->deadline->format('Y-m-d\TH:i') : '') }}"
                       style="width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:12px 16px;font-size:14px;outline:none;font-family:inherit;box-sizing:border-box;"
                       onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
            </div>

            {{-- Durata --}}
            <div style="margin-bottom:28px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">🕐 Durată Estimată</label>
                @php
                    $durations = [5=>'5 min',10=>'10 min',15=>'15 min',30=>'30 min',60=>'1 oră',90=>'1h 30min',120=>'2 ore',180=>'3 ore',240=>'4 ore',300=>'5 ore',480=>'8 ore',0=>'Personalizat'];
                    $currentDuration = old('duration_minutes', $task->duration_minutes);
                    $isCustom = $currentDuration && !array_key_exists($currentDuration, $durations);
                @endphp
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;" id="duration-grid">
                    @foreach($durations as $minutes => $label)
                    <button type="button"
                            onclick="selectDuration({{ $minutes }}, this)"
                            style="padding:10px 8px;border-radius:10px;font-size:12px;font-weight:600;border:2px solid;cursor:pointer;
                            {{ ($currentDuration == $minutes && !$isCustom) || ($minutes===0 && $isCustom) ? 'border-color:#6366f1;background:#eef2ff;color:#6366f1;' : 'border-color:#e2e8f0;background:white;color:#64748b;' }}"
                            data-minutes="{{ $minutes }}">
                        {{ $label }}
                    </button>
                    @endforeach
                </div>
                <div id="custom-duration" style="margin-top:12px;display:{{ $isCustom ? 'block' : 'none' }};">
                    <input type="number" id="custom-minutes" placeholder="Introdu minute"
                           value="{{ $isCustom ? $currentDuration : '' }}"
                           min="1" max="9999"
                           style="width:100%;border:2px solid #6366f1;border-radius:12px;padding:12px 16px;font-size:14px;outline:none;box-sizing:border-box;font-family:inherit;"
                           oninput="document.getElementById('duration_minutes').value=this.value">
                </div>
                <input type="hidden" name="duration_minutes" id="duration_minutes" value="{{ $currentDuration }}">
            </div>

            <div style="display:flex;gap:12px;">
                <button type="submit"
                        style="flex:1;padding:14px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;font-size:14px;font-weight:700;border:none;cursor:pointer;box-shadow:0 6px 20px rgba(99,102,241,0.4);">
                    💾 Salvează Modificările
                </button>
                <a href="{{ route('tasks.index') }}"
                   style="flex:1;padding:14px;border-radius:12px;background:#f8fafc;color:#64748b;font-size:14px;font-weight:600;text-decoration:none;text-align:center;border:2px solid #e2e8f0;display:flex;align-items:center;justify-content:center;">
                    Anulează
                </a>
            </div>
        </form>

        <div style="margin-top:28px;padding-top:24px;border-top:1px solid #fef2f2;">
            <div style="font-size:11px;font-weight:700;color:#f87171;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">⚠️ Zonă Periculoasă</div>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                  onsubmit="return confirm('Ești sigur? Acțiunea este ireversibilă.')">
                @csrf @method('DELETE')
                <button type="submit" style="padding:10px 20px;border-radius:10px;background:white;color:#ef4444;font-size:13px;font-weight:600;border:2px solid #fecaca;cursor:pointer;"
                    onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='white'">
                    🗑️ Șterge definitiv acest task
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function selectDuration(minutes, btn) {
    document.querySelectorAll('#duration-grid button').forEach(b => {
        b.style.borderColor = '#e2e8f0';
        b.style.background = 'white';
        b.style.color = '#64748b';
    });
    btn.style.borderColor = '#6366f1';
    btn.style.background = '#eef2ff';
    btn.style.color = '#6366f1';
    if (minutes === 0) {
        document.getElementById('custom-duration').style.display = 'block';
        document.getElementById('duration_minutes').value = '';
    } else {
        document.getElementById('custom-duration').style.display = 'none';
        document.getElementById('duration_minutes').value = minutes;
    }
}
</script>

</x-app-layout>