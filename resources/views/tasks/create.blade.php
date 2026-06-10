<x-app-layout>
<x-slot name="pageTitle">➕ Task Nou</x-slot>

<div style="max-width:680px;margin:0 auto;">
    <div style="background:linear-gradient(135deg,#6366f1,#a855f7);border-radius:20px;padding:28px 32px;margin-bottom:24px;color:white;box-shadow:0 12px 40px rgba(99,102,241,0.35);position:relative;overflow:hidden;">
        <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
        <div style="position:relative;z-index:1;">
            <div style="font-size:11px;font-weight:700;opacity:0.75;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Nou</div>
            <div style="font-size:24px;font-weight:900;">Creează un Task</div>
            <div style="font-size:13px;opacity:0.7;margin-top:6px;">Task-ul va fi creat automat cu statusul Pending</div>
        </div>
    </div>

    <div style="background:white;border-radius:20px;padding:32px;box-shadow:0 4px 20px rgba(0,0,0,0.07);border:1px solid #f1f5f9;">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            {{-- Titlu --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">📝 Titlu Task <span style="color:#ef4444;">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Ex: Implementare modul autentificare"
                       autofocus required
                       style="width:100%;border:2px solid {{ $errors->has('title') ? '#fca5a5' : '#e2e8f0' }};border-radius:12px;padding:12px 16px;font-size:14px;outline:none;box-sizing:border-box;font-family:inherit;"
                       onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
                @error('title')<p style="color:#ef4444;font-size:12px;margin-top:6px;">⚠️ {{ $message }}</p>@enderror
            </div>

            {{-- Descriere --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">📄 Descriere</label>
                <textarea name="description" rows="3"
                          placeholder="Detalii despre ce trebuie realizat..."
                          style="width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:12px 16px;font-size:14px;outline:none;resize:vertical;font-family:inherit;box-sizing:border-box;"
                          onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">{{ old('description') }}</textarea>
            </div>

            {{-- Deadline (data + ora) --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">📅 Deadline (dată și oră)</label>
                <input type="datetime-local" name="deadline" value="{{ old('deadline') }}"
                       style="width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:12px 16px;font-size:14px;outline:none;font-family:inherit;box-sizing:border-box;"
                       onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
            </div>

            {{-- Durata estimata --}}
            <div style="margin-bottom:28px;">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">🕐 Durată Estimată</label>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;" id="duration-grid">
                    @php
                        $durations = [
                            5   => '5 min',
                            10  => '10 min',
                            15  => '15 min',
                            30  => '30 min',
                            60  => '1 oră',
                            90  => '1h 30min',
                            120 => '2 ore',
                            180 => '3 ore',
                            240 => '4 ore',
                            300 => '5 ore',
                            480 => '8 ore',
                            0   => 'Personalizat',
                        ];
                        $selectedDuration = old('duration_minutes');
                    @endphp
                    @foreach($durations as $minutes => $label)
                    <button type="button"
                            onclick="selectDuration({{ $minutes }}, this)"
                            style="padding:10px 8px;border-radius:10px;font-size:12px;font-weight:600;border:2px solid #e2e8f0;background:white;color:#64748b;cursor:pointer;transition:all 0.15s;{{ $selectedDuration == $minutes ? 'border-color:#6366f1;background:#eef2ff;color:#6366f1;' : '' }}"
                            data-minutes="{{ $minutes }}">
                        {{ $label }}
                    </button>
                    @endforeach
                </div>

                {{-- Custom input --}}
                <div id="custom-duration" style="margin-top:12px;display:{{ old('duration_minutes') && !array_key_exists(old('duration_minutes'), $durations) ? 'block' : 'none' }};">
                    <input type="number" id="custom-minutes" placeholder="Introdu minute (ex: 45)"
                           min="1" max="9999"
                           style="width:100%;border:2px solid #6366f1;border-radius:12px;padding:12px 16px;font-size:14px;outline:none;box-sizing:border-box;font-family:inherit;"
                           oninput="document.getElementById('duration_minutes').value=this.value">
                </div>

                <input type="hidden" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes') }}">
                <p style="font-size:12px;color:#94a3b8;margin-top:8px;">Selectează o durată estimată pentru acest task. Se va afișa o bară de progres în timp real.</p>
            </div>

            {{-- Butoane --}}
            <div style="display:flex;gap:12px;">
                <button type="submit"
                        style="flex:1;padding:14px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;font-size:14px;font-weight:700;border:none;cursor:pointer;box-shadow:0 6px 20px rgba(99,102,241,0.4);">
                    🚀 Salvează Task
                </button>
                <a href="{{ route('tasks.index') }}"
                   style="flex:1;padding:14px;border-radius:12px;background:#f8fafc;color:#64748b;font-size:14px;font-weight:600;text-decoration:none;text-align:center;border:2px solid #e2e8f0;display:flex;align-items:center;justify-content:center;">
                    Anulează
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function selectDuration(minutes, btn) {
    // Reset toate butoanele
    document.querySelectorAll('#duration-grid button').forEach(b => {
        b.style.borderColor = '#e2e8f0';
        b.style.background = 'white';
        b.style.color = '#64748b';
    });
    // Activ
    btn.style.borderColor = '#6366f1';
    btn.style.background = '#eef2ff';
    btn.style.color = '#6366f1';

    if (minutes === 0) {
        // Personalizat
        document.getElementById('custom-duration').style.display = 'block';
        document.getElementById('duration_minutes').value = '';
    } else {
        document.getElementById('custom-duration').style.display = 'none';
        document.getElementById('duration_minutes').value = minutes;
    }
}
</script>

</x-app-layout>