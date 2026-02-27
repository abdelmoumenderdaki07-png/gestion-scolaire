<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Relevé de Notes
            </h2>
            <button onclick="window.print()" style="padding:6px 16px; background:#4f7dde; color:white; border:none; border-radius:6px; cursor:pointer; font-size:0.9em;">
                🖨 Imprimer
            </button>
        </div>
    </x-slot>

    <style>
        .releve-wrap { padding: 2rem; max-width: 780px; margin: 0 auto; }

        /* Print styles */
        @media print {
            nav, header, button { display: none !important; }
            .releve-wrap { padding: 0; max-width: 100%; }
            body { background: white; }
        }

        .releve-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.09);
            overflow: hidden;
        }

        /* Header band */
        .releve-header {
            background: #4f7dde;
            color: white;
            padding: 28px 32px;
        }
        .releve-header h1 {
            margin: 0 0 4px;
            font-size: 1.4em;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .releve-header p { margin: 0; font-size: 0.92em; opacity: 0.85; }
        .releve-header .school { font-size: 0.8em; opacity: 0.7; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.08em; }

        /* Info block */
        .releve-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .releve-info-item {
            padding: 14px 28px;
            border-right: 1px solid #f0f0f0;
        }
        .releve-info-item:last-child { border-right: none; }
        .releve-info-item .lbl { font-size: 0.75em; color: #aaa; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 2px; }
        .releve-info-item .val { font-size: 1em; font-weight: 600; color: #333; }

        /* Notes table */
        .releve-table { width: 100%; border-collapse: collapse; }
        .releve-table th {
            background: #f7f8fa;
            padding: 10px 20px;
            text-align: left;
            font-size: 0.78em;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #eee;
        }
        .releve-table td {
            padding: 11px 20px;
            border-bottom: 1px solid #f4f4f4;
            font-size: 0.92em;
        }
        .releve-table tr:last-child td { border-bottom: none; }
        .releve-table tr:hover td { background: #fafbff; }

        /* Progress bar */
        .bar-wrap { background: #eee; border-radius: 20px; height: 7px; width: 100px; overflow: hidden; display: inline-block; vertical-align: middle; margin-left: 8px; }
        .bar-fill  { height: 100%; border-radius: 20px; }

        /* Résumé footer */
        .releve-footer {
            background: #f7f8fa;
            padding: 20px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-top: 2px solid #e8e8e8;
        }
        .moyenne-big { font-size: 2em; font-weight: 800; }
        .mention-badge {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1em;
        }
    </style>

    <div class="py-8">
        <div class="releve-wrap">
            <div class="releve-card">

                {{-- Header --}}
                <div class="releve-header">
                    <div class="school">Établissement scolaire</div>
                    <h1>Relevé de Notes</h1>
                    <p>Année scolaire {{ date('Y') - 1 }} &ndash; {{ date('Y') }}</p>
                </div>

                {{-- Student info --}}
                <div class="releve-info">
                    <div class="releve-info-item">
                        <div class="lbl">Nom complet</div>
                        <div class="val">{{ $student->nom }} {{ $student->prenom }}</div>
                    </div>
                    <div class="releve-info-item">
                        <div class="lbl">Classe</div>
                        <div class="val">{{ $student->classe->nom ?? 'N/A' }}</div>
                    </div>
                </div>

                {{-- Notes table --}}
                <table class="releve-table">
                    <thead>
                        <tr>
                            <th>Matière</th>
                            <th style="text-align:center;">Coefficient</th>
                            <th style="text-align:center;">Note /20</th>
                            <th>Progression</th>
                            <th style="text-align:center;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->matieres as $matiere)
                            @php
                                $note  = $matiere->pivot->note;
                                $pct   = $note !== null ? min(100, ($note / 20) * 100) : 0;
                                $color = $note === null ? '#ccc'
                                       : ($note >= 16 ? '#2ecc71'
                                       : ($note >= 10 ? '#4f7dde' : '#e74c3c'));
                            @endphp
                            <tr>
                                <td><strong>{{ $matiere->nom }}</strong></td>
                                <td style="text-align:center; color:#888;">{{ $matiere->coefficient }}</td>
                                <td style="text-align:center;">
                                    @if($note !== null)
                                        <strong style="color:{{ $color }}; font-size:1.1em;">{{ $note }}</strong>
                                    @else
                                        <em style="color:#bbb;">—</em>
                                    @endif
                                </td>
                                <td>
                                    @if($note !== null)
                                        <div class="bar-wrap">
                                            <div class="bar-fill" style="background:{{ $color }}; width:{{ $pct }}%;"></div>
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    @if($note === null)
                                        <span style="color:#bbb; font-size:0.82em;">Non noté</span>
                                    @elseif($note >= 10)
                                        <span style="background:#d4edda; color:#155724; padding:2px 10px; border-radius:20px; font-size:0.8em; font-weight:600;">Admis</span>
                                    @else
                                        <span style="background:#f8d7da; color:#721c24; padding:2px 10px; border-radius:20px; font-size:0.8em; font-weight:600;">Ajourné</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Footer: moyenne + mention --}}
                <div class="releve-footer">
                    <div>
                        <div style="font-size:0.78em; color:#aaa; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:2px;">Moyenne générale (pondérée)</div>
                        @if($moyenne !== null)
                            @php
                                $mc = $moyenne >= 16 ? '#2ecc71' : ($moyenne >= 10 ? '#4f7dde' : '#e74c3c');
                            @endphp
                            <span class="moyenne-big" style="color:{{ $mc }};">{{ $moyenne }}</span>
                            <span style="color:#aaa; font-size:1em;"> / 20</span>
                        @else
                            <span style="color:#bbb;">N/A</span>
                        @endif
                    </div>
                    <div>
                        <div style="font-size:0.78em; color:#aaa; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:6px;">Mention</div>
                        @php
                            $mentionColors = [
                                'Très Bien'  => ['bg' => '#d4edda', 'text' => '#155724'],
                                'Bien'       => ['bg' => '#cce5ff', 'text' => '#004085'],
                                'Assez Bien' => ['bg' => '#fff3cd', 'text' => '#856404'],
                                'Passable'   => ['bg' => '#e2e3e5', 'text' => '#383d41'],
                                'Ajourné'    => ['bg' => '#f8d7da', 'text' => '#721c24'],
                                'Non évalué' => ['bg' => '#f0f0f0', 'text' => '#aaa'],
                            ];
                            $mc = $mentionColors[$mention] ?? ['bg' => '#eee', 'text' => '#666'];
                        @endphp
                        <span class="mention-badge" style="background:{{ $mc['bg'] }}; color:{{ $mc['text'] }};">
                            {{ $mention }}
                        </span>
                    </div>
                </div>

            </div>

            <div style="margin-top:1rem; text-align:right;">
                <a href="{{ url()->previous() }}" style="color:#4f7dde; font-size:0.9em;">← Retour</a>
            </div>
        </div>
    </div>
</x-app-layout>
