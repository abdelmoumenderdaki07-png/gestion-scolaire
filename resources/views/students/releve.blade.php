<x-app-layout>
    <x-slot name="header">Relevé de notes</x-slot>

    <style>
        @media print {
            .topbar, .page-title, .no-print { display: none !important; }
            .main { padding: 0; }
        }
        .releve { background: white; border: 1px solid #ddd; max-width: 680px; padding: 20px; border-radius: 4px; }
        .releve-head { border-bottom: 2px solid #2c6e49; margin-bottom: 14px; padding-bottom: 10px; }
        .releve-head h2 { margin: 0 0 4px; font-size: 1.1em; color: #2c6e49; }
        .releve-head p { margin: 0; font-size: 0.85em; color: #555; }
        .info { display: flex; gap: 30px; margin-bottom: 14px; font-size: 0.87em; }
        .info strong { display: block; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #e8f5e9; padding: 7px 10px; text-align: left; font-size: 0.82em; border-bottom: 1px solid #ccc; }
        td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 0.86em; }
        tr:last-child td { border-bottom: none; }
        .footer { background: #f5f5f5; border-top: 1px solid #ddd; padding: 12px 10px; margin-top: 10px; display: flex; justify-content: space-between; font-size: 0.9em; }
        .footer strong { font-size: 1.1em; color: #2c6e49; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 0.82em; font-weight: bold; }
        .badge-ok { background: #e8f5e9; color: #2c6e49; }
        .badge-fail { background: #ffebee; color: #c62828; }
        .top-actions { margin-bottom: 10px; display: flex; gap: 8px; }
        .btn { padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.85em; text-decoration: none; }
        .btn-green { background: #2c6e49; color: white; }
        .btn-gray { background: #666; color: white; }
    </style>

    <div class="top-actions no-print">
        <button class="btn btn-green" onclick="window.print()">Imprimer</button>
        <a href="{{ url()->previous() }}" class="btn btn-gray">Retour</a>
    </div>

    <div class="releve">
        <div class="releve-head">
            <h2>Relevé de Notes</h2>
            <p>Année scolaire {{ date('Y') - 1 }} – {{ date('Y') }}</p>
        </div>

        <div class="info">
            <div><strong>Étudiant</strong>{{ $student->nom }} {{ $student->prenom }}</div>
            <div><strong>Classe</strong>{{ $student->classe->nom ?? 'N/A' }}</div>
            <div><strong>N° Étudiant</strong>{{ $student->id }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Matière</th>
                    <th>Coefficient</th>
                    <th>Note /20</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->matieres as $m)
                <tr>
                    <td>{{ $m->nom }}</td>
                    <td>{{ $m->coefficient }}</td>
                    <td>
                        @if($m->pivot->note !== null)
                            <strong>{{ $m->pivot->note }}</strong>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($m->pivot->note !== null)
                            <span class="badge {{ $m->pivot->note >= 10 ? 'badge-ok' : 'badge-fail' }}">{{ $m->pivot->note >= 10 ? 'Admis' : 'Ajourné' }}</span>
                        @else
                            <span style="color:#aaa; font-size:0.85em;">Non noté</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <div>
                Moyenne générale :
                @if($moyenne !== null)
                    <strong>{{ $moyenne }}/20</strong>
                @else
                    <span style="color:#aaa;">N/A</span>
                @endif
            </div>
            <div>
                Mention :
                @php
                    $cols = ['Très Bien'=>'badge-ok','Bien'=>'badge-ok','Assez Bien'=>'badge-ok','Passable'=>'','Ajourné'=>'badge-fail','Non évalué'=>''];
                    $cls = $cols[$mention] ?? '';
                @endphp
                <span class="badge {{ $cls }}">{{ $mention }}</span>
            </div>
        </div>
    </div>
</x-app-layout>
