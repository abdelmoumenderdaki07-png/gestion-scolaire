<x-app-layout>
    <x-slot name="header">Tableau de bord</x-slot>

    <style>
        .stats { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .stat { background: white; border: 1px solid #ddd; padding: 14px 18px; border-radius: 4px; min-width: 120px; }
        .stat .n { font-size: 1.8em; font-weight: bold; color: #2c6e49; }
        .stat .l { font-size: 0.8em; color: #666; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; background: white; border: 1px solid #ddd; }
        th { background: #e8f5e9; padding: 8px 10px; text-align: left; font-size: 0.85em; border-bottom: 1px solid #ddd; }
        td { padding: 8px 10px; border-bottom: 1px solid #eee; font-size: 0.88em; }
        tr:last-child td { border-bottom: none; }
        .section-title { font-weight: bold; margin: 16px 0 8px; font-size: 0.95em; }
        .info-box { background: white; border: 1px solid #ddd; padding: 14px; border-radius: 4px; margin-bottom: 14px; font-size: 0.9em; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 0.8em; font-weight: bold; }
        .badge-ok { background: #e8f5e9; color: #2c6e49; }
        .badge-fail { background: #ffebee; color: #c62828; }
    </style>

    {{-- ADMIN --}}
    @if(auth()->user()->isAdmin())
        <div class="stats">
            <div class="stat"><div class="n">{{ $students }}</div><div class="l">Étudiants</div></div>
            <div class="stat"><div class="n">{{ $classes }}</div><div class="l">Classes</div></div>
            <div class="stat"><div class="n">{{ $teachers }}</div><div class="l">Enseignants</div></div>
            <div class="stat"><div class="n">{{ $matieres }}</div><div class="l">Matières</div></div>
            <div class="stat"><div class="n" style="color:#555;">{{ $moyenne_generale !== null ? round($moyenne_generale, 2) : 'N/A' }}</div><div class="l">Moyenne générale</div></div>
            @if($bestClasse)
            <div class="stat"><div class="n" style="color:#555; font-size:1.1em;">{{ $bestClasse->nom }}</div><div class="l">Meilleure classe ({{ round($bestClasse->moyenne, 2) }}/20)</div></div>
            @endif
        </div>

    {{-- TEACHER --}}
    @elseif(auth()->user()->isTeacher())
        @if($matieres->isEmpty())
            <p>Aucune matière assignée.</p>
        @else
            @foreach($matieres as $matiere)
                @php
                    $noted = $matiere->students->filter(fn($s) => $s->pivot->note !== null);
                    $avg   = $noted->count() ? round($noted->avg(fn($s) => $s->pivot->note), 2) : null;
                @endphp
                <div class="section-title">{{ $matiere->nom }} (coef. {{ $matiere->coefficient }}) @if($avg) — Moyenne : {{ $avg }}/20 @endif</div>
                @if($matiere->students->isEmpty())
                    <p style="color:#888; font-size:0.9em;">Aucun étudiant.</p>
                @else
                    <table>
                        <thead><tr><th>#</th><th>Étudiant</th><th>Classe</th><th>Note /20</th><th>Statut</th></tr></thead>
                        <tbody>
                            @foreach($matiere->students->sortByDesc(fn($s) => $s->pivot->note ?? -1) as $i => $s)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $s->nom }} {{ $s->prenom }}</td>
                                    <td>{{ $s->classe->nom ?? '—' }}</td>
                                    <td>{{ $s->pivot->note ?? '—' }}</td>
                                    <td>
                                        @if($s->pivot->note !== null)
                                            <span class="badge {{ $s->pivot->note >= 10 ? 'badge-ok' : 'badge-fail' }}">{{ $s->pivot->note >= 10 ? 'Admis' : 'Ajourné' }}</span>
                                        @else
                                            <span style="color:#aaa;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                @endif
            @endforeach
        @endif

    {{-- STUDENT --}}
    @elseif(auth()->user()->isStudent())
        @if($student)
            <div class="info-box">
                <strong>{{ $student->nom }} {{ $student->prenom }}</strong><br>
                Classe : {{ $student->classe->nom ?? 'N/A' }}<br>
                @if($moyenne !== null)
                    Moyenne : <strong>{{ round($moyenne, 2) }}/20</strong>
                    <span class="badge {{ $moyenne >= 10 ? 'badge-ok' : 'badge-fail' }}">{{ $moyenne >= 10 ? 'Admis' : 'Ajourné' }}</span>
                @endif
            </div>

            <div class="section-title">Mes notes</div>
            <table>
                <thead><tr><th>Matière</th><th>Coefficient</th><th>Note /20</th></tr></thead>
                <tbody>
                    @foreach($matieres as $m)
                    <tr>
                        <td>{{ $m->nom }}</td>
                        <td>{{ $m->coefficient }}</td>
                        <td>{{ $m->pivot->note ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Aucun profil étudiant associé.</p>
        @endif
    @endif
</x-app-layout>
