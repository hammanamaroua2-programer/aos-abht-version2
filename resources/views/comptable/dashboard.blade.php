<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-calculator" style="color:#7ab8f5;"></i> Espace Comptable
    </x-slot>
    <x-slot name="subtitle">Gestion financière complète</x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @php
        try {
            $budget = \App\Models\Budget::anneeEnCours();
            $totalDepenses = \App\Models\Depense::whereYear('date_depense', date('Y'))->sum('montant');
            $totalPrets = \App\Models\Pret::where('statut','en_cours')->sum('montant_restant');
            $totalAides = \App\Models\Depense::whereYear('date_depense', date('Y'))->where('categorie','aide')->sum('montant');
            $dernieresDepenses = \App\Models\Depense::with('auteur')->latest()->take(8)->get();
            $prets = \App\Models\Pret::with('adherent')->where('statut','en_cours')->take(5)->get();
            $depensesParMois = \App\Models\Depense::whereYear('date_depense', date('Y'))
                ->selectRaw('MONTH(date_depense) as mois, sum(montant) as total')
                ->groupBy('mois')->pluck('total','mois');
        } catch(\Exception $e) {
            $budget = null;
            $totalDepenses = $totalPrets = $totalAides = 0;
            $dernieresDepenses = collect();
            $prets = collect();
            $depensesParMois = collect();
        }
    @endphp

    {{-- Alert Budget --}}
    @if($budget && $budget->is_alerte && $budget->montant_total > 0)
    <div style="background:linear-gradient(135deg,#922b21,#e74c3c);
        border-radius:14px; padding:16px 22px; margin-bottom:20px;
        display:flex; align-items:center; gap:15px;
        box-shadow:0 4px 15px rgba(231,76,60,0.3);">
        <i class="fas fa-exclamation-triangle" style="color:white; font-size:24px;"></i>
        <div>
            <div style="color:white; font-weight:700;">⚠️ Alerte Budget!</div>
            <div style="color:rgba(255,255,255,0.8); font-size:13px;">
                Il ne reste que <strong>{{ $budget->pourcentage_restant }}%</strong>
                — {{ number_format($budget->montant_restant, 2) }} DH
            </div>
        </div>
        <a href="{{ route('financier.index') }}" style="margin-left:auto; padding:8px 16px;
            background:rgba(255,255,255,0.2); border:1px solid rgba(255,255,255,0.3);
            border-radius:8px; color:white; font-size:13px; font-weight:700; text-decoration:none;">
            Gérer →
        </a>
    </div>
    @endif

    {{-- Stats Cards --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#eef4fd;
                    color:#2e75b6; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-wallet"></i>
                </div>
                <div style="font-size:26px; font-weight:800; color:#1a3a5c;">
                    {{ $budget ? number_format($budget->montant_total, 0) : 0 }} DH
                </div>
                <div style="font-size:12px; color:#888;">Budget {{ date('Y') }}</div>
                @if($budget && $budget->montant_total > 0)
                <div style="margin-top:8px; height:5px; background:#f0f4f8; border-radius:10px;">
                    <div style="height:100%; width:{{ $budget->pourcentage_restant }}%;
                        background:{{ $budget->couleur }}; border-radius:10px;"></div>
                </div>
                <div style="font-size:11px; color:#aaa; margin-top:3px;">
                    {{ $budget->pourcentage_restant }}% restant
                </div>
                @endif
            </div>
        </div>

        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#27ae60,#2ecc71);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#edfaf1;
                    color:#27ae60; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-coins"></i>
                </div>
                <div style="font-size:26px; font-weight:800; color:#1a3a5c;">
                    {{ $budget ? number_format($budget->montant_restant, 0) : 0 }} DH
                </div>
                <div style="font-size:12px; color:#888;">Budget Restant</div>
            </div>
        </div>

        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#e74c3c,#c0392b);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#fdf0ee;
                    color:#e74c3c; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-receipt"></i>
                </div>
                <div style="font-size:26px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($totalDepenses, 0) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Total Dépenses</div>
            </div>
        </div>

        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#f39c12,#e67e22);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#fef9ee;
                    color:#f39c12; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div style="font-size:26px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($totalPrets, 0) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Prêts en cours</div>
            </div>
        </div>
    </div>

    {{-- Charts + Tables --}}
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:25px; margin-bottom:25px;">

        {{-- Chart dépenses par mois --}}
        <div class="card animate" style="padding:22px;">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
                <div>
                    <div style="font-weight:700; color:#1a3a5c; font-size:15px;">📊 Dépenses Mensuelles</div>
                    <div style="font-size:12px; color:#aaa;">{{ date('Y') }}</div>
                </div>
                <a href="{{ route('financier.index') }}" class="btn btn-info btn-sm">
                    <i class="fas fa-external-link-alt"></i> Détails
                </a>
            </div>
            <canvas id="depensesChart" height="120"></canvas>
        </div>

        {{-- Budget gauge --}}
        <div class="card animate" style="padding:22px;">
            <div style="font-weight:700; color:#1a3a5c; font-size:15px; margin-bottom:20px;">
                💰 État du Budget
            </div>
            <div style="text-align:center; padding:20px;">
                <div style="position:relative; width:150px; height:150px; margin:0 auto 15px;">
                    <canvas id="budgetGauge" width="150" height="150"></canvas>
                    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
                        text-align:center;">
                        <div style="font-size:22px; font-weight:800; color:#1a3a5c;">
                            {{ $budget ? $budget->pourcentage_restant : 0 }}%
                        </div>
                        <div style="font-size:10px; color:#aaa;">restant</div>
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; text-align:center;">
                    <div style="padding:10px; background:#edfaf1; border-radius:10px;">
                        <div style="font-size:10px; color:#888;">Restant</div>
                        <div style="font-weight:800; color:#27ae60; font-size:14px;">
                            {{ $budget ? number_format($budget->montant_restant, 0) : 0 }} DH
                        </div>
                    </div>
                    <div style="padding:10px; background:#fdf0ee; border-radius:10px;">
                        <div style="font-size:10px; color:#888;">Dépensé</div>
                        <div style="font-weight:800; color:#e74c3c; font-size:14px;">
                            {{ $budget ? number_format($budget->montant_depense, 0) : 0 }} DH
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Dernières dépenses + Prêts --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

        {{-- Dernières dépenses --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#e74c3c,#c0392b);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; justify-content:space-between;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-receipt" style="color:#e74c3c;"></i>
                    Dernières Dépenses
                </strong>
                <a href="{{ route('financier.index') }}" class="btn-view-all">Voir toutes →</a>
            </div>
            <div>
                @forelse($dernieresDepenses as $depense)
                <div style="padding:12px 20px; border-bottom:1px solid #f5f7fa;
                    display:flex; align-items:center; gap:10px;"
                    onmouseover="this.style.background='#f8faff'"
                    onmouseout="this.style.background='white'">
                    <div style="width:34px; height:34px; border-radius:8px; flex-shrink:0;
                        background:{{ $depense->type==='auto' ? '#fdf0ee' : '#eef4fd' }};
                        display:flex; align-items:center; justify-content:center; font-size:16px;">
                        {{ $depense->categorie_icon }}
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600; color:#1a3a5c; font-size:12px;">
                            {{ Str::limit($depense->titre, 35) }}
                        </div>
                        <div style="font-size:10px; color:#aaa;">
                            {{ $depense->date_depense->format('d/m/Y') }}
                            @if($depense->type === 'auto')
                                <span style="color:#e74c3c;">• Auto</span>
                            @endif
                        </div>
                    </div>
                    <strong style="color:#e74c3c; font-size:13px; flex-shrink:0;">
                        -{{ number_format($depense->montant, 0) }} DH
                    </strong>
                </div>
                @empty
                <div style="text-align:center; padding:30px; color:#aaa;">Aucune dépense</div>
                @endforelse
            </div>
        </div>

        {{-- Prêts en cours --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#f39c12,#e67e22);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; justify-content:space-between;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-hand-holding-usd" style="color:#f39c12;"></i>
                    Prêts en cours
                </strong>
                <a href="{{ route('financier.index') }}" class="btn-view-all">Voir tous →</a>
            </div>
            <div>
                @forelse($prets as $pret)
                <div style="padding:13px 20px; border-bottom:1px solid #f5f7fa;"
                    onmouseover="this.style.background='#f8faff'"
                    onmouseout="this.style.background='white'">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">
                        <div style="width:32px; height:32px; border-radius:50%; flex-shrink:0;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            display:flex; align-items:center; justify-content:center;
                            color:white; font-size:12px; font-weight:700;">
                            {{ strtoupper(substr($pret->adherent->prenom ?? 'A',0,1)) }}
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:600; color:#1a3a5c; font-size:12px;">
                                {{ $pret->adherent->prenom ?? '—' }} {{ $pret->adherent->nom ?? '' }}
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-weight:800; color:#f39c12; font-size:12px;">
                                {{ number_format($pret->montant_restant, 0) }} DH
                            </div>
                            <div style="font-size:10px; color:#aaa;">restant</div>
                        </div>
                    </div>
                    <div style="height:4px; background:#f0f4f8; border-radius:10px; overflow:hidden;">
                        <div style="height:100%; width:{{ $pret->pourcentage_rembourse }}%;
                            background:linear-gradient(90deg,#27ae60,#2ecc71); border-radius:10px;"></div>
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:30px; color:#aaa;">Aucun prêt en cours</div>
                @endforelse
            </div>
        </div>

    </div>

    <x-slot name="scripts">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        // Chart dépenses mensuelles
        new Chart(document.getElementById('depensesChart'), {
            type: 'bar',
            data: {
                labels: ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'],
                datasets: [{
                    label: 'Dépenses (DH)',
                    data: [
                        @for($i=1; $i<=12; $i++)
                        {{ $depensesParMois[$i] ?? 0 }},
                        @endfor
                    ],
                    backgroundColor: 'rgba(231,76,60,0.7)',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#aaa', font: { size: 10 } } },
                    y: { grid: { color: '#f0f4f8' }, ticks: { color: '#aaa' } }
                }
            }
        });

        // Budget gauge
        new Chart(document.getElementById('budgetGauge'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [
                        {{ $budget ? (100 - $budget->pourcentage_restant) : 0 }},
                        {{ $budget ? $budget->pourcentage_restant : 100 }},
                    ],
                    backgroundColor: ['#e74c3c', '#27ae60'],
                    borderColor: 'white',
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                cutout: '70%',
            }
        });
        </script>
    </x-slot>
{{-- Votes — Comptable يرى فقط votes visible pour "tous" --}}
@php
    $userComptable = Auth::guard('adherent')->user();
    $votesComptable = \App\Models\Vote::with(['reponses.adherent','commentaires.adherent'])
        ->where('visible_pour','tous')
        ->where('statut','ouvert')
        ->latest()->get();
@endphp

@if($votesComptable->count() > 0)
<div class="card animate" style="overflow:hidden; margin-top:25px;">
    <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
    <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
        display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
            border-radius:10px; display:flex; align-items:center; justify-content:center;">
            <i class="fas fa-vote-yea" style="color:white;"></i>
        </div>
        <strong style="color:#1a3a5c; font-size:15px;">Votes ouverts</strong>
        <span style="background:#eef4fd; color:#2e75b6; padding:3px 10px;
            border-radius:20px; font-size:12px; font-weight:600;">
            {{ $votesComptable->count() }}
        </span>
    </div>
    <div style="padding:20px;">
        @foreach($votesComptable as $vote)
        @php
            $resultats = $vote->resultats;
            $total     = array_sum($resultats);
            $monChoix  = $vote->choixDe($userComptable->id);
        @endphp
        <div style="border:1.5px solid #e8edf2; border-radius:14px;
            margin-bottom:15px; overflow:hidden;">
            <div style="padding:14px 18px; background:#f8faff; border-bottom:1px solid #f0f4f8;">
                <div style="font-weight:800; color:#1a3a5c; font-size:14px;">
                    {{ $vote->question }}
                </div>
                @if($vote->date_fin)
                <div style="font-size:11px; color:#f39c12; margin-top:4px;">
                    📅 Fin: {{ $vote->date_fin->format('d/m/Y') }}
                </div>
                @endif
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:0;">
                {{-- Résultats --}}
                <div style="padding:15px 18px; border-right:1px solid #f0f4f8;">
                    @foreach($vote->options as $option)
                    @php
                        $count = $resultats[$option] ?? 0;
                        $pct   = $total > 0 ? round($count/$total*100) : 0;
                        $isMyChoice = $monChoix === $option;
                    @endphp
                    <div style="margin-bottom:8px;">
                        <div style="display:flex; justify-content:space-between;
                            font-size:12px; margin-bottom:3px;">
                            <span style="font-weight:700; color:{{ $isMyChoice?'#2e75b6':'#555' }};">
                                @if($isMyChoice) <span style="background:#2e75b6; color:white;
                                    font-size:9px; padding:1px 5px; border-radius:8px;">✓</span>
                                @endif
                                {{ $option }}
                            </span>
                            <span style="color:#aaa; font-size:11px;">{{ $count }} ({{ $pct }}%)</span>
                        </div>
                        <div style="height:7px; background:#f0f4f8; border-radius:10px; overflow:hidden;">
                            <div style="height:100%; width:{{ $pct }}%;
                                background:{{ $isMyChoice?'linear-gradient(90deg,#27ae60,#2ecc71)':'linear-gradient(90deg,#1a3a5c,#2e75b6)' }};
                                border-radius:10px;"></div>
                        </div>
                    </div>
                    @endforeach

                    {{-- التصويت --}}
                    @if(!$vote->aVote($userComptable->id))
                    <div style="margin-top:10px; padding:10px; background:#f0f8ff;
                        border-radius:8px; border:1.5px dashed #2e75b6;">
                        <form action="{{ route('votes.voter', $vote) }}" method="POST">
                            @csrf
                            <div style="display:flex; flex-wrap:wrap; gap:6px;">
                                @foreach($vote->options as $option)
                                <button type="submit" name="choix" value="{{ $option }}"
                                    style="padding:7px 14px; border:1.5px solid #2e75b6;
                                    border-radius:7px; background:white; color:#1a3a5c;
                                    font-size:12px; font-weight:700; cursor:pointer; transition:all 0.2s;"
                                    onmouseover="this.style.background='#1a3a5c'; this.style.color='white'"
                                    onmouseout="this.style.background='white'; this.style.color='#1a3a5c'">
                                    {{ $option }}
                                </button>
                                @endforeach
                            </div>
                        </form>
                    </div>
                    @else
                    <div style="margin-top:8px; padding:8px; background:#edfaf1;
                        border-radius:8px; font-size:12px; color:#27ae60; font-weight:700;">
                        ✅ Voté — {{ $monChoix }}
                    </div>
                    @endif
                </div>

                {{-- Commentaires --}}
                <div style="padding:15px 18px;">
                    <div style="font-size:11px; color:#aaa; font-weight:700;
                        text-transform:uppercase; margin-bottom:8px;">
                        💬 ({{ $vote->commentaires->count() }})
                    </div>
                    <div style="max-height:150px; overflow-y:auto; margin-bottom:8px;">
                        @forelse($vote->commentaires as $com)
                        <div style="padding:7px 10px; background:#f8faff; border-radius:8px;
                            margin-bottom:5px; border-left:2px solid #2e75b6;">
                            <div style="font-size:11px; font-weight:700; color:#1a3a5c; margin-bottom:2px;">
                                {{ $com->adherent->prenom??'—' }}
                                <span style="color:#aaa; font-weight:400; font-size:10px;">
                                    · {{ $com->created_at->diffForHumans() }}
                                </span>
                                @if($com->adherent_id === $userComptable->id)
                                <form action="{{ route('votes.commentaires.supprimer', $com) }}"
                                    method="POST" style="display:inline;"
                                    onsubmit="return confirm('Supprimer?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:none; border:none;
                                        color:#ddd; cursor:pointer; font-size:10px; float:right;"
                                        onmouseover="this.style.color='#e74c3c'"
                                        onmouseout="this.style.color='#ddd'">×</button>
                                </form>
                                @endif
                            </div>
                            <div style="font-size:11px; color:#555;">{{ $com->contenu }}</div>
                        </div>
                        @empty
                        <div style="color:#ccc; font-size:11px; text-align:center; padding:10px;">
                            Aucun commentaire
                        </div>
                        @endforelse
                    </div>
                    <form action="{{ route('votes.commenter', $vote) }}" method="POST">
                        @csrf
                        <div style="display:flex; gap:6px;">
                            <input type="text" name="contenu" required
                                placeholder="Commenter..."
                                style="flex:1; padding:8px 10px; border:2px solid #e8edf2;
                                border-radius:8px; font-size:12px; outline:none;"
                                onfocus="this.style.borderColor='#2e75b6'"
                                onblur="this.style.borderColor='#e8edf2'">
                            <button type="submit"
                                style="padding:8px 12px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                border:none; border-radius:8px; color:white; cursor:pointer;">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
</x-app-layout>
