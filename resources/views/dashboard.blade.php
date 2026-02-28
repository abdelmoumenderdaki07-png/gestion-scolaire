<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <style>
        /* ---- shared ---- */
        .content-wrap { padding: 2rem; max-width: 1100px; margin: 0 auto; }
        .section-title { font-size: 1.1em; font-weight: 700; color: #444; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        th { background: #f3f4f6; padding: 10px 12px; text-align: left; font-size: 0.85em; color: #555; }
        td { padding: 10px 12px; border-top: 1px solid #f0f0f0; font-size: 0.9em; vertical-align: top; }
        tr:hover td { background: #fafafa; }

        /* ---- admin cards ---- */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card { background: white; border-radius: 8px; padding: 24px 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); text-align: center; }
        .card .label { font-size: 0.9em; color: #888; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.05em; }
        .card .value { font-size: 2em; font-weight: bold; color: #333; }
        .card .value.highlight { color: #4f7dde; }

        /* ---- student notes ---- */
        .student-header { background: white; border-radius: 8px; padding: 1.2rem 1.5rem; box-shadow: 0 1px 4px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .student-header h3 { margin: 0 0 4px; font-size: 1.15em; color: #333; }
        .student-header p { margin: 0; color: #777; font-size: 0.9em; }
        .moyenne-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 1em; margin-top: 8px; }
        .badge-admis  { background: #d4edda; color: #155724; }
        .badge-ajourne { background: #f8d7da; color: #721c24; }

        /* ---- teacher matieres ---- */
        .matiere-card { background: white; border-radius: 8px; padding: 1.2rem 1.5rem; box-shadow: 0 1px 4px rgba(0,0,0,0.08); margin-bottom: 1rem; }
        .matiere-card h3 { margin: 0 0 4px; font-size: 1em; color: #333; }
        .matiere-card p { margin: 0; color: #777; font-size: 0.85em; }
        .students-list { margin-top: 0.8rem; font-size: 0.88em; }
        .students-list li { padding: 3px 0; color: #555; }
    </style>

    <div class="py-8">
        <div class="content-wrap">

            {{-- ===================== ADMIN VIEW ===================== --}}
            @if(auth()->user()->isAdmin())

                <div class="cards">
                    <div class="card">
                        <div class="label">Students</div>
                        <div class="value">{{ $students }}</div>
                    </div>
                    <div class="card">
                        <div class="label">Classes</div>
                        <div class="value">{{ $classes }}</div>
                    </div>
                    <div class="card">
                        <div class="label">Teachers</div>
                        <div class="value">{{ $teachers }}</div>
                    </div>
                    <div class="card">
                        <div class="label">Matières</div>
                        <div class="value">{{ $matieres }}</div>
                    </div>
                    <div class="card">
                        <div class="label">Moyenne Générale</div>
                        <div class="value highlight">
                            {{ $moyenne_generale !== null ? round($moyenne_generale, 2) : 'N/A' }}
                        </div>
                    </div>
                    <div class="card">
                        <div class="label">Meilleure Classe</div>
                        <div class="value highlight" style="font-size:1.3em;">
                            @if($bestClasse)
                                {{ $bestClasse->nom }}<br>
                                <small style="font-size:0.7em; color:#888;">{{ round($bestClasse->moyenne, 2) }}/20</small>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                </div>

            {{-- ===================== TEACHER VIEW ===================== --}}
            @elseif(auth()->user()->isTeacher())

                @if($matieres->isEmpty())
                    <p style="color:#888;">Aucune matière assignée pour l'instant.</p>
                @else
                    {{-- Summary stat cards (normal grid — always visible) --}}
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:16px; margin-bottom:2rem;">
                        <div class="card">
                            <div class="label">Matières enseignées</div>
                            <div class="value">{{ $matieres->count() }}</div>
                        </div>
                        <div class="card">
                            <div class="label">Total étudiants</div>
                            <div class="value">{{ $matieres->sum(fn($m) => $m->students->count()) }}</div>
                        </div>
                        <div class="card">
                            <div class="label">Étudiants notés</div>
                            <div class="value highlight">
                                {{ $matieres->sum(fn($m) => $m->students->filter(fn($s) => $s->pivot->note !== null)->count()) }}
                            </div>
                        </div>
                    </div>

                    {{-- Per-matière CAROUSEL --}}
                    <div style="position:relative;">

                        {{-- Prev / Next buttons --}}
                        <button onclick="carouselMove(-1)" style="position:absolute; left:-18px; top:50%; transform:translateY(-50%); z-index:10; background:white; border:1px solid #ddd; border-radius:50%; width:36px; height:36px; font-size:1.1em; cursor:pointer; box-shadow:0 2px 6px rgba(0,0,0,0.12);">‹</button>
                        <button onclick="carouselMove(1)"  style="position:absolute; right:-18px; top:50%; transform:translateY(-50%); z-index:10; background:white; border:1px solid #ddd; border-radius:50%; width:36px; height:36px; font-size:1.1em; cursor:pointer; box-shadow:0 2px 6px rgba(0,0,0,0.12);">›</button>

                        {{-- Slide track --}}
                        <div id="carousel-track" style="
                            display: flex;
                            overflow: hidden;
                            scroll-behavior: smooth;
                            border-radius: 10px;
                        ">
                            @foreach($matieres as $matiere)
                                @php
                                    $noted   = $matiere->students->filter(fn($s) => $s->pivot->note !== null);
                                    $avgNote = $noted->count() ? round($noted->avg(fn($s) => $s->pivot->note), 2) : null;
                                    $admis   = $noted->filter(fn($s) => $s->pivot->note >= 10)->count();
                                    $ajourne = $noted->count() - $admis;
                                @endphp
                                <div class="carousel-slide" style="min-width:100%; flex-shrink:0; background:white; border-radius:10px; box-shadow:0 1px 6px rgba(0,0,0,0.09); overflow:hidden;">

                                    {{-- Matière header --}}
                                    <div style="background:#4f7dde; padding:14px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                                        <div>
                                            <span style="color:white; font-size:1.05em; font-weight:700;">{{ $matiere->nom }}</span>
                                            <span style="background:rgba(255,255,255,0.2); color:white; font-size:0.8em; padding:2px 9px; border-radius:20px; margin-left:10px;">Coef. {{ $matiere->coefficient }}</span>
                                        </div>
                                        <div style="display:flex; gap:16px; font-size:0.85em; color:rgba(255,255,255,0.9);">
                                            <span>👥 {{ $matiere->students->count() }} étudiants</span>
                                            @if($avgNote !== null)
                                                <span>📊 Moyenne : <strong>{{ $avgNote }}/20</strong></span>
                                            @endif
                                            <span style="color:#90ee90;">✓ {{ $admis }} admis</span>
                                            <span style="color:#ffb3b3;">✗ {{ $ajourne }} ajournés</span>
                                        </div>
                                    </div>

                                    {{-- Students table --}}
                                    @if($matiere->students->isEmpty())
                                        <p style="padding:16px 20px; color:#aaa; font-size:0.9em;">Aucun étudiant inscrit.</p>
                                    @else
                                        <table style="margin:0; border-radius:0; box-shadow:none;">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Étudiant</th>
                                                    <th>Classe</th>
                                                    <th style="width:120px;">Note /20</th>
                                                    <th style="width:160px;">Progression</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($matiere->students->sortByDesc(fn($s) => $s->pivot->note ?? -1) as $i => $s)
                                                    @php
                                                        $note   = $s->pivot->note;
                                                        $pct    = $note !== null ? min(100, ($note / 20) * 100) : 0;
                                                        $color  = $note === null ? '#ccc' : ($note >= 16 ? '#2ecc71' : ($note >= 10 ? '#4f7dde' : '#e74c3c'));
                                                        $status = $note === null ? '' : ($note >= 10 ? 'Admis' : 'Ajourné');
                                                    @endphp
                                                    <tr>
                                                        <td style="color:#aaa; font-size:0.8em;">{{ $i + 1 }}</td>
                                                        <td><strong>{{ $s->nom }}</strong> {{ $s->prenom }}</td>
                                                        <td style="color:#888; font-size:0.85em;">{{ $s->classe->nom ?? '—' }}</td>
                                                        <td>
                                                            @if($note !== null)
                                                                <strong style="color:{{ $color }}; font-size:1.05em;">{{ $note }}</strong>
                                                            @else
                                                                <em style="color:#bbb;">—</em>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($note !== null)
                                                                <div style="background:#eee; border-radius:20px; height:8px; overflow:hidden;">
                                                                    <div style="background:{{ $color }}; width:{{ $pct }}%; height:100%; border-radius:20px;"></div>
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($status === 'Admis')
                                                                <span style="background:#d4edda; color:#155724; padding:2px 9px; border-radius:20px; font-size:0.8em; font-weight:600;">Admis ✓</span>
                                                            @elseif($status === 'Ajourné')
                                                                <span style="background:#f8d7da; color:#721c24; padding:2px 9px; border-radius:20px; font-size:0.8em; font-weight:600;">Ajourné ✗</span>
                                                            @else
                                                                <span style="color:#bbb; font-size:0.82em;">pas encore noté</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        {{-- Dot indicators --}}
                        <div id="carousel-dots" style="display:flex; justify-content:center; gap:8px; margin-top:14px;">
                            @foreach($matieres as $i => $m)
                                <button onclick="carouselGoto({{ $i }})" class="dot" data-index="{{ $i }}"
                                    style="width:10px; height:10px; border-radius:50%; border:none; cursor:pointer; background:{{ $i===0 ? '#4f7dde' : '#ddd' }};"></button>
                            @endforeach
                        </div>
                    </div>

                    <script>
                        let current = 0;
                        const track  = document.getElementById('carousel-track');
                        const dots   = document.querySelectorAll('.dot');
                        const total  = dots.length;

                        function carouselGoto(index) {
                            current = Math.max(0, Math.min(index, total - 1));
                            track.scrollTo({ left: current * track.offsetWidth, behavior: 'smooth' });
                            dots.forEach((d, i) => d.style.background = i === current ? '#4f7dde' : '#ddd');
                        }
                        function carouselMove(dir) { carouselGoto(current + dir); }

                        // Touch / drag support
                        let startX = 0, dragging = false;
                        track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; dragging = true; });
                        track.addEventListener('touchend',   e => {
                            if (!dragging) return; dragging = false;
                            const diff = startX - e.changedTouches[0].clientX;
                            if (Math.abs(diff) > 50) carouselMove(diff > 0 ? 1 : -1);
                        });
                        track.addEventListener('mousedown',  e => { startX = e.clientX; dragging = true; track.style.cursor='grabbing'; });
                        track.addEventListener('mouseup',    e => {
                            if (!dragging) return; dragging = false; track.style.cursor='default';
                            const diff = startX - e.clientX;
                            if (Math.abs(diff) > 50) carouselMove(diff > 0 ? 1 : -1);
                        });
                        track.addEventListener('mouseleave', () => { dragging = false; track.style.cursor='default'; });
                    </script>
                @endif



            {{-- ===================== STUDENT VIEW ===================== --}}
            @elseif(auth()->user()->isStudent())

                @if($student)
                    <div class="student-header">
                        <h3>{{ $student->nom }} {{ $student->prenom }}</h3>
                        <p>Classe : {{ $student->classe->nom ?? 'N/A' }}</p>
                        @if($moyenne !== null)
                            <span class="moyenne-badge {{ $moyenne >= 10 ? 'badge-admis' : 'badge-ajourne' }}">
                                Moyenne : {{ round($moyenne, 2) }}/20 &mdash; {{ $moyenne >= 10 ? 'Admis ✓' : 'Ajourné ✗' }}
                            </span>
                        @endif
                    </div>

                    <p class="section-title">Mes Notes</p>

                    @if($matieres->isEmpty())
                        <p style="color:#888;">Aucune matière inscrite pour l'instant.</p>
                    @else
                        <table>
                            <thead>
                                <tr>
                                    <th>Matière</th>
                                    <th>Coefficient</th>
                                    <th>Note /20</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($matieres as $matiere)
                                <tr>
                                    <td>{{ $matiere->nom }}</td>
                                    <td>{{ $matiere->coefficient }}</td>
                                    <td>
                                        @if($matiere->pivot->note !== null)
                                            <strong>{{ $matiere->pivot->note }}</strong>
                                        @else
                                            <em style="color:#aaa;">—</em>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                @else
                    <p style="color:#888;">Aucun profil étudiant lié à ce compte.</p>
                @endif

            @endif

        </div>
    </div>
</x-app-layout>
