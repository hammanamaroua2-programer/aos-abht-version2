<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-tachometer-alt" style="color:#7ab8f5;"></i> Tableau de Bord
    </x-slot>
    <x-slot name="subtitle">Vue d'ensemble — {{ now()->format('d/m/Y') }}</x-slot>

    {{-- Filter Bar --}}
    <div style="margin-bottom:25px;">
        <div style="background:linear-gradient(135deg,#0a1628 0%,#1a3a5c 40%,#2e75b6 100%);
            padding:20px 25px; border-radius:16px;
            box-shadow:0 8px 30px rgba(46,117,182,0.4);
            display:flex; align-items:center; gap:15px;
            position:relative; overflow:hidden;">
            {{-- Décoration --}}
            <div style="position:absolute; top:-40px; right:50px; width:180px; height:180px;
                background:rgba(255,255,255,0.04); border-radius:50%;"></div>
            <div style="z-index:1; display:flex; align-items:center; gap:8px; flex-shrink:0;">
                <div style="width:36px; height:36px; background:rgba(255,255,255,0.1);
                    border:1px solid rgba(255,255,255,0.2); border-radius:10px;
                    display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-sliders-h" style="color:#7ab8f5; font-size:14px;"></i>
                </div>
                <span style="color:white; font-weight:700; font-size:13px; letter-spacing:1px;">FILTRES</span>
            </div>
            <div style="width:1px; height:35px; background:rgba(255,255,255,0.15); z-index:1;"></div>
            @foreach([
                'filterAnnee' => ['icon'=>'fa-calendar-alt', 'options' => collect(range(date('Y'), date('Y')-5))->map(fn($y) => ['val'=>$y,'label'=>$y])],
            ] as $id => $cfg)
            <div style="z-index:1; position:relative;">
                <div style="position:absolute; top:50%; left:10px; transform:translateY(-50%);
                    color:#2e75b6; font-size:12px; pointer-events:none;">
                    <i class="fas {{ $cfg['icon'] }}"></i>
                </div>
                <select id="{{ $id }}" onchange="updateStats()"
                    style="background:linear-gradient(135deg,white,#f0f8ff); border:none; border-radius:10px;
                    color:#1a3a5c; padding:10px 16px 10px 32px; font-size:13px; font-weight:600;
                    cursor:pointer; outline:none; box-shadow:0 3px 12px rgba(0,0,0,0.15); min-width:140px;">
                    <option value="">Toutes années</option>
                    @for($y = date('Y'); $y >= date('Y')-5; $y--)
                    <option value="{{ $y }}" {{ date('Y')==$y?'selected':'' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            @endforeach
            <div style="z-index:1; position:relative;">
                <div style="position:absolute; top:50%; left:10px; transform:translateY(-50%);
                    color:#2e75b6; font-size:12px; pointer-events:none;">
                    <i class="fas fa-calendar"></i>
                </div>
                <select id="filterMois" onchange="updateStats()"
                    style="background:linear-gradient(135deg,white,#f0f8ff); border:none; border-radius:10px;
                    color:#1a3a5c; padding:10px 16px 10px 32px; font-size:13px; font-weight:600;
                    cursor:pointer; outline:none; box-shadow:0 3px 12px rgba(0,0,0,0.15); min-width:140px;">
                    <option value="">Tous les mois</option>
                    @foreach(['1'=>'Janvier','2'=>'Février','3'=>'Mars','4'=>'Avril','5'=>'Mai','6'=>'Juin','7'=>'Juillet','8'=>'Août','9'=>'Septembre','10'=>'Octobre','11'=>'Novembre','12'=>'Décembre'] as $v=>$l)
                    <option value="{{ $v }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            {{-- Filtre par type --}}
            <div style="z-index:1; position:relative;">
                <div style="position:absolute; top:50%; left:10px; transform:translateY(-50%);
                    color:#2e75b6; font-size:12px; pointer-events:none;">
                    <i class="fas fa-users"></i>
                </div>
                <select id="filterType" onchange="updateStats()"
                    style="background:linear-gradient(135deg,white,#f0f8ff); border:none; border-radius:10px;
                    color:#1a3a5c; padding:10px 16px 10px 32px; font-size:13px; font-weight:600;
                    cursor:pointer; outline:none; box-shadow:0 3px 12px rgba(0,0,0,0.15); min-width:150px;">
                    <option value="">Tous les types</option>
                    <option value="statutaire">Statutaires</option>
                    <option value="detache">Détachés</option>
                    <option value="retraite">Retraités</option>
                </select>
            </div>
            <button onclick="resetFilters()"
                style="padding:10px 18px; background:rgba(255,255,255,0.12);
                border:1px solid rgba(255,255,255,0.25); border-radius:10px;
                color:white; font-size:13px; cursor:pointer; z-index:1; font-weight:600;">
                <i class="fas fa-undo"></i> Réinitialiser
            </button>
            <div style="margin-left:auto; z-index:1; display:flex; align-items:center; gap:8px;
                background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15);
                padding:7px 14px; border-radius:20px;">
                <div style="width:8px; height:8px; background:#2ecc71; border-radius:50%;"></div>
                <span style="color:rgba(255,255,255,0.8); font-size:12px; font-weight:600;">
                    {{ now()->format('d/m/Y H:i') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a3a5c,#2e75b6,#7ab8f5);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#eef4fd;
                    color:#2e75b6; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:14px;"><i class="fas fa-users"></i></div>
                <div style="font-size:34px; font-weight:800; color:#1a3a5c;" id="totalAdherents">{{ $totalAdherents }}</div>
                <div style="font-size:13px; color:#888;">Total Adhérents</div>
                <span style="display:inline-block; margin-top:8px; font-size:11px; padding:3px 9px;
                    border-radius:20px; background:#edfaf1; color:#27ae60; font-weight:600;">
                    ✅ Actifs: {{ \App\Models\Adherent::where('statut','actif')->count() }}
                </span>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#c0392b,#f39c12);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#fef9ee;
                    color:#f39c12; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:14px;"><i class="fas fa-clock"></i></div>
                <div style="font-size:34px; font-weight:800; color:#1a3a5c;" id="enAttente">{{ $enAttente }}</div>
                <div style="font-size:13px; color:#888;">Adhérents en attente</div>
                <span style="display:inline-block; margin-top:8px; font-size:11px; padding:3px 9px;
                    border-radius:20px; background:#fef9ee; color:#f39c12; font-weight:600;">
                    ⏳ Pending
                </span>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#edfaf1;
                    color:#27ae60; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:14px;"><i class="fas fa-gift"></i></div>
                <div style="font-size:34px; font-weight:800; color:#1a3a5c;" id="totalDemandes">{{ $demandes }}</div>
                <div style="font-size:13px; color:#888;">Aides en attente</div>
                <span style="display:inline-block; margin-top:8px; font-size:11px; padding:3px 9px;
                    border-radius:20px; background:#edfaf1; color:#27ae60; font-weight:600;">
                    🎁 {{ \App\Models\Aide::count() }} aides créées
                </span>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#f5eef8;
                    color:#8e44ad; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:14px;"><i class="fas fa-calendar-check"></i></div>
                <div style="font-size:34px; font-weight:800; color:#1a3a5c;">{{ \App\Models\Evenement::count() }}</div>
                <div style="font-size:13px; color:#888;">Événements</div>
                <span style="display:inline-block; margin-top:8px; font-size:11px; padding:3px 9px;
                    border-radius:20px; background:#f5eef8; color:#8e44ad; font-weight:600;">
                    📅 {{ \App\Models\Evenement::where('statut','ouvert')->count() }} ouverts
                </span>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:25px;">
        <div class="card animate" style="padding:22px;">
            <div style="font-size:15px; font-weight:700; color:#1a3a5c; margin-bottom:20px;
                padding-bottom:14px; border-bottom:2px solid #f0f4f8;">
                📈 Évolution des Adhésions
            </div>
            <canvas id="adherentsChart" height="100"></canvas>
        </div>
        <div class="card animate" style="padding:22px;">
            <div style="font-size:15px; font-weight:700; color:#1a3a5c; margin-bottom:20px;
                padding-bottom:14px; border-bottom:2px solid #f0f4f8;">
                🥧 Types d'Adhérents
            </div>
            <canvas id="typesChart" height="180"></canvas>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:25px;">
        <div class="card animate" style="padding:22px;">
            <div style="font-size:15px; font-weight:700; color:#1a3a5c; margin-bottom:20px;
                padding-bottom:14px; border-bottom:2px solid #f0f4f8;">
                📊 Aides par Type
            </div>
            <canvas id="demandesChart" height="120"></canvas>
        </div>
        <div class="card animate" style="padding:22px;">
            <div style="font-size:15px; font-weight:700; color:#1a3a5c; margin-bottom:20px;
                padding-bottom:14px; border-bottom:2px solid #f0f4f8;">
                ✅ Statut des Bénéficiaires
            </div>
            <canvas id="statutChart" height="180"></canvas>
        </div>
    </div>

    {{-- Tables --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:25px;">
        <div class="card animate">
            <div class="card-header-blue">
                <h3><i class="fas fa-users"></i> Derniers Adhérents</h3>
                <a href="{{ route('adherents.index') }}" class="btn btn-sm"
                    style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
                    Voir tous →
                </a>
            </div>
            <table>
                <thead><tr><th>Nom</th><th>Type</th><th>Statut</th></tr></thead>
                <tbody>
                    @foreach(\App\Models\Adherent::latest()->take(5)->get() as $a)
                    <tr>
                        <td>
                            <strong style="color:#1a3a5c;">{{ $a->prenom }} {{ $a->nom }}</strong>
                            <div style="font-size:11px; color:#aaa;">{{ $a->matricule }}</div>
                        </td>
                        <td><span class="badge badge-info">{{ ucfirst($a->type) }}</span></td>
                        <td>
                            @if($a->statut==='actif') <span class="badge badge-success">Actif</span>
                            @elseif($a->statut==='en_attente') <span class="badge badge-warning">En attente</span>
                            @else <span class="badge badge-danger">Inactif</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card animate">
            <div class="card-header-blue">
                <h3><i class="fas fa-gift"></i> Dernières Aides</h3>
                <a href="{{ route('aides.index') }}" class="btn btn-sm"
                    style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
                    Voir toutes →
                </a>
            </div>
            <table>
                <thead><tr><th>Adhérent</th><th>Type</th><th>Montant</th><th>Statut</th></tr></thead>
                <tbody>
                    @php
                        try {
                            $dernieresAides = \App\Models\AideBeneficiaire::with('aide','adherent')
                                ->latest()->take(5)->get();
                        } catch(\Exception $e) { $dernieresAides = collect(); }
                    @endphp
                    @forelse($dernieresAides as $d)
                    <tr>
                        <td>
                            <strong style="color:#1a3a5c;">{{ $d->adherent->prenom ?? '—' }} {{ $d->adherent->nom ?? '' }}</strong>
                        </td>
                        <td style="font-size:12px;">{{ $d->aide->type_label ?? '—' }}</td>
                        <td style="font-weight:700; color:#27ae60;">{{ number_format($d->montant_accorde,0) }} DH</td>
                        <td>
                            @if($d->statut==='approuve') <span class="badge badge-success">Approuvée</span>
                            @elseif($d->statut==='en_attente') <span class="badge badge-warning">En attente</span>
                            @else <span class="badge badge-danger">Refusée</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center; color:#aaa; padding:20px;">Aucune aide</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Section Votes --}}
@php $user = Auth::guard('adherent')->user(); @endphp

<div class="card animate" style="overflow:hidden; margin-bottom:25px;">
    <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>

    {{-- Header --}}
    <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
        display:flex; align-items:center; justify-content:space-between;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                border-radius:10px; display:flex; align-items:center; justify-content:center;">
                <i class="fas fa-vote-yea" style="color:white;"></i>
            </div>
            <strong style="color:#1a3a5c; font-size:15px;">Votes</strong>
            <span style="background:#eef4fd; color:#2e75b6; padding:3px 10px;
                border-radius:20px; font-size:12px; font-weight:600;">
                {{ $votes->count() }} vote(s)
            </span>
        </div>
        {{-- Bouton de création (Admin uniquement) --}}
        @if($user->role === 'admin')
        <button onclick="toggleVoteForm()"
            style="padding:9px 18px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
            color:white; border:none; border-radius:10px; font-size:13px; font-weight:700;
            cursor:pointer; display:flex; align-items:center; gap:8px;
            box-shadow:0 4px 12px rgba(46,117,182,0.35);">
            <i class="fas fa-plus-circle"></i> Créer un Vote
        </button>
        @endif
    </div>

    {{-- Formulaire de création --}}
    @if($user->role === 'admin')
    <div id="createVoteDiv" style="display:none; background:#f8faff;
        border-bottom:2px solid #e8edf2; padding:28px;">
        <div style="max-width:720px; margin:0 auto;">
            <h4 style="color:#1a3a5c; margin:0 0 22px; font-size:16px; font-weight:800;
                display:flex; align-items:center; gap:10px;">
                <span style="width:32px; height:32px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                    border-radius:8px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-vote-yea" style="color:white; font-size:13px;"></i>
                </span>
                Nouveau Vote
            </h4>
            <form action="{{ route('votes.store') }}" method="POST">
                @csrf
                {{-- Question du vote --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block; font-size:11px; font-weight:800; color:#1a3a5c;
                        text-transform:uppercase; letter-spacing:0.8px; margin-bottom:8px;">
                        <i class="fas fa-question-circle" style="color:#2e75b6;"></i> Question *
                    </label>
                    <input type="text" name="question" required
                        placeholder="Ex: Approuvez-vous le budget 2025?"
                        style="width:100%; padding:13px 16px; border:2px solid #e8edf2;
                        border-radius:10px; font-size:14px; color:#1a3a5c; outline:none;
                        box-sizing:border-box; transition:border-color 0.2s;"
                        onfocus="this.style.borderColor='#2e75b6'"
                        onblur="this.style.borderColor='#e8edf2'">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:22px; margin-bottom:18px;">
                    {{-- Options du vote --}}
                    <div>
                        <label style="display:block; font-size:11px; font-weight:800; color:#1a3a5c;
                            text-transform:uppercase; letter-spacing:0.8px; margin-bottom:8px;">
                            <i class="fas fa-list" style="color:#2e75b6;"></i> Options *
                        </label>
                        <div id="voteOptions">
                            @foreach(['Oui ✅','Non ❌','Abstention 🤐'] as $opt)
                            <div style="display:flex; gap:8px; margin-bottom:8px;">
                                <input type="text" name="options[]" value="{{ $opt }}"
                                    style="flex:1; padding:10px 14px; border:2px solid #e8edf2;
                                    border-radius:8px; font-size:13px; outline:none;"
                                    onfocus="this.style.borderColor='#2e75b6'"
                                    onblur="this.style.borderColor='#e8edf2'">
                                <button type="button" onclick="this.parentElement.remove()"
                                    style="width:34px; height:38px; background:#fdf0ee; border:none;
                                    border-radius:8px; color:#e74c3c; cursor:pointer; font-size:16px; font-weight:bold;">
                                    ×
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addVoteOption()"
                            style="width:100%; padding:9px; background:#eef4fd;
                            border:2px dashed #2e75b6; border-radius:8px;
                            color:#2e75b6; font-size:12px; font-weight:700; cursor:pointer; margin-top:4px;">
                            <i class="fas fa-plus"></i> Ajouter une option
                        </button>
                    </div>

                    {{-- Paramètres de visibilité --}}
                    <div style="display:flex; flex-direction:column; gap:16px;">
                        {{-- Visible pour --}}
                        <div>
                            <label style="display:block; font-size:11px; font-weight:800; color:#1a3a5c;
                                text-transform:uppercase; letter-spacing:0.8px; margin-bottom:8px;">
                                <i class="fas fa-eye" style="color:#2e75b6;"></i> Visible pour
                            </label>
                            <div style="display:flex; gap:8px;">
                                @foreach(['bureau'=>'👥 Bureau seulement','tous'=>'🌍 Tous les membres'] as $val=>$lbl)
                                <label style="flex:1; cursor:pointer;">
                                    <input type="radio" name="visible_pour" value="{{ $val }}"
                                        {{ $val==='bureau'?'checked':'' }}
                                        onchange="updateRadioStyle(this)"
                                        style="display:none;">
                                    <div class="vr-btn vr-{{ $val }}"
                                        style="padding:10px 8px; border:2px solid {{ $val==='bureau'?'#2e75b6':'#e8edf2' }};
                                        border-radius:8px; text-align:center; font-size:11px; font-weight:700;
                                        color:{{ $val==='bureau'?'#2e75b6':'#888' }};
                                        background:{{ $val==='bureau'?'#eef4fd':'white' }};
                                        transition:all 0.2s;">
                                        {{ $lbl }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Date de fin --}}
                        <div>
                            <label style="display:block; font-size:11px; font-weight:800; color:#1a3a5c;
                                text-transform:uppercase; letter-spacing:0.8px; margin-bottom:8px;">
                                <i class="fas fa-calendar-times" style="color:#2e75b6;"></i>
                                Date de fin <span style="color:#aaa; font-weight:500;">(optionnel)</span>
                            </label>
                            <input type="date" name="date_fin"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                style="width:100%; padding:10px 14px; border:2px solid #e8edf2;
                                border-radius:8px; font-size:13px; color:#1a3a5c; outline:none;
                                box-sizing:border-box;"
                                onfocus="this.style.borderColor='#2e75b6'"
                                onblur="this.style.borderColor='#e8edf2'">
                        </div>
                    </div>
                </div>

                {{-- Boutons d'action --}}
                <div style="display:flex; gap:10px; justify-content:flex-end; padding-top:16px;
                    border-top:1px solid #e8edf2;">
                    <button type="button" onclick="toggleVoteForm()"
                        style="padding:11px 22px; background:white; border:2px solid #e8edf2;
                        border-radius:10px; color:#888; font-size:13px; font-weight:700; cursor:pointer;">
                        Annuler
                    </button>
                    <button type="submit"
                        style="padding:11px 28px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        border:none; border-radius:10px; color:white; font-size:13px; font-weight:700;
                        cursor:pointer; box-shadow:0 4px 12px rgba(46,117,182,0.4);
                        display:flex; align-items:center; gap:8px;">
                        <i class="fas fa-vote-yea"></i> Créer le Vote
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Liste des consultations --}}
    <div style="padding:20px;">
        @forelse($votes as $vote)
        @php
            $resultats  = $vote->resultats;
            $total      = array_sum($resultats);
            $ayantVote  = $vote->reponses->pluck('adherent_id')->toArray();
            $pasVote    = $membresBureau->whereNotIn('id', $ayantVote);
            $monChoix   = $vote->choixDe($user->id);
        @endphp

        <div style="border:1.5px solid #e8edf2; border-radius:14px; margin-bottom:18px;
            overflow:hidden; transition:all 0.3s;"
            onmouseover="this.style.boxShadow='0 4px 20px rgba(46,117,182,0.12)'; this.style.borderColor='#c0d8f0'"
            onmouseout="this.style.boxShadow='none'; this.style.borderColor='#e8edf2'">

            {{-- Header Vote --}}
            <div style="padding:18px 20px; background:linear-gradient(135deg,#f8faff,#fff);
                border-bottom:1px solid #f0f4f8;
                display:flex; align-items:flex-start; justify-content:space-between;">
                <div style="flex:1;">
                    <div style="font-weight:800; color:#1a3a5c; font-size:15px; margin-bottom:8px;">
                        {{ $vote->question }}
                    </div>
                    <div style="display:flex; gap:7px; flex-wrap:wrap; align-items:center;">
                        {{-- Visible pour --}}
                        <span style="background:{{ $vote->visible_pour==='bureau'?'#eef4fd':'#edfaf1' }};
                            color:{{ $vote->visible_pour==='bureau'?'#2e75b6':'#27ae60' }};
                            padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700;">
                            {{ $vote->visible_pour==='bureau'?'👥 Bureau':'🌍 Tous les membres' }}
                        </span>
                        {{-- Statut --}}
                        <span style="background:{{ $vote->statut==='ouvert'?'#edfaf1':'#fdf0ee' }};
                            color:{{ $vote->statut==='ouvert'?'#27ae60':'#e74c3c' }};
                            padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700;">
                            {{ $vote->statut==='ouvert'?'🟢 Ouvert':'🔒 Fermé' }}
                        </span>
                        {{-- Date fin --}}
                        @if($vote->date_fin)
                        <span style="background:#fef9ee; color:#f39c12; padding:3px 10px;
                            border-radius:20px; font-size:11px; font-weight:700;">
                            📅 Fin: {{ $vote->date_fin->format('d/m/Y') }}
                        </span>
                        @endif
                        {{-- Créé par --}}
                        <span style="background:#f5f5f5; color:#888; padding:3px 10px;
                            border-radius:20px; font-size:11px; font-weight:600;">
                            Par: {{ $vote->createur->prenom ?? '—' }}
                        </span>
                    </div>
                </div>
                {{-- Actions Admin --}}
                @if($user->role === 'admin')
                <div style="display:flex; gap:6px; margin-left:12px;">
                    @if($vote->statut === 'ouvert')
                    <form action="{{ route('votes.fermer', $vote) }}" method="POST">
                        @csrf
                        <button type="submit" title="Fermer"
                            style="padding:7px 14px; background:#fef9ee; border:1.5px solid #f39c12;
                            border-radius:8px; color:#f39c12; font-size:12px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-lock"></i> Fermer
                        </button>
                    </form>
                    @endif
                    <form action="{{ route('votes.destroy', $vote) }}" method="POST"
                        onsubmit="return confirm('Supprimer ce vote?')">
                        @csrf @method('DELETE')
                        <button type="submit" title="Supprimer"
                            style="padding:7px 12px; background:#fdf0ee; border:1.5px solid #e74c3c;
                            border-radius:8px; color:#e74c3c; font-size:12px; cursor:pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                @endif
            </div>

            {{-- Body: 3 colonnes --}}
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0;">

                {{-- === Colonne 1: Résultats + Voter === --}}
                <div style="padding:18px 20px; border-right:1px solid #f0f4f8;">
                    <div style="font-size:11px; color:#aaa; text-transform:uppercase;
                        letter-spacing:1px; margin-bottom:12px; font-weight:700;">
                        📊 Résultats ({{ $total }})
                    </div>

                    @foreach($vote->options as $option)
                    @php
                        $count = $resultats[$option] ?? 0;
                        $pct   = $total > 0 ? round($count/$total*100) : 0;
                        $isMyChoice = $monChoix === $option;
                    @endphp
                    <div style="margin-bottom:12px;">
                        <div style="display:flex; justify-content:space-between;
                            font-size:13px; margin-bottom:5px; align-items:center;">
                            <span style="font-weight:700; color:{{ $isMyChoice?'#2e75b6':'#555' }};
                                display:flex; align-items:center; gap:5px;">
                                @if($isMyChoice)
                                    <span style="background:#2e75b6; color:white; font-size:9px;
                                        padding:2px 6px; border-radius:10px; font-weight:700;">
                                        MON VOTE
                                    </span>
                                @endif
                                {{ $option }}
                            </span>
                            <span style="color:#888; font-weight:700; font-size:12px;">
                                {{ $count }} ({{ $pct }}%)
                            </span>
                        </div>
                        <div style="height:9px; background:#f0f4f8; border-radius:10px; overflow:hidden;">
                            <div style="height:100%; width:{{ $pct }}%;
                                background:{{ $isMyChoice?'linear-gradient(90deg,#27ae60,#2ecc71)':'linear-gradient(90deg,#1a3a5c,#2e75b6)' }};
                                border-radius:10px; transition:width 0.8s ease;"></div>
                        </div>

                        {{-- Participants par option --}}
                        @php
                            $votantsOption = $vote->reponses->where('choix', $option);
                        @endphp
                        @if($votantsOption->count() > 0)
                        <div style="margin-top:5px; display:flex; gap:4px; flex-wrap:wrap;">
                            @foreach($votantsOption as $rep)
                            <span title="{{ $rep->adherent->prenom ?? '' }} {{ $rep->adherent->nom ?? '' }}"
                                style="width:24px; height:24px; border-radius:50%;
                                background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                color:white; font-size:9px; font-weight:700;
                                display:flex; align-items:center; justify-content:center;
                                cursor:default;">
                                {{ strtoupper(substr($rep->adherent->prenom ?? '?', 0, 1)) }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach

                    {{-- Action de vote --}}
                    @if($vote->statut === 'ouvert' && $vote->peutVoter($user) && !$vote->aVote($user->id))
                    <div style="margin-top:14px; padding:14px; background:#f0f8ff;
                        border-radius:10px; border:1.5px dashed #2e75b6;">
                        <div style="font-size:11px; color:#2e75b6; margin-bottom:10px;
                            font-weight:800; text-transform:uppercase; letter-spacing:0.5px;">
                            🗳️ Votre vote:
                        </div>
                        <form action="{{ route('votes.voter', $vote) }}" method="POST">
                            @csrf
                            <div style="display:flex; flex-direction:column; gap:6px;">
                                @foreach($vote->options as $option)
                                <button type="submit" name="choix" value="{{ $option }}"
                                    style="padding:9px 14px; border:1.5px solid #2e75b6;
                                    border-radius:8px; background:white; color:#1a3a5c;
                                    font-size:12px; font-weight:700; cursor:pointer;
                                    text-align:left; transition:all 0.2s;"
                                    onmouseover="this.style.background='linear-gradient(135deg,#1a3a5c,#2e75b6)'; this.style.color='white'"
                                    onmouseout="this.style.background='white'; this.style.color='#1a3a5c'">
                                    {{ $option }}
                                </button>
                                @endforeach
                            </div>
                        </form>
                    </div>
                    @elseif($vote->aVote($user->id))
                    <div style="margin-top:12px; padding:10px 14px; background:#edfaf1;
                        border-radius:10px; font-size:12px; color:#27ae60; font-weight:700;
                        display:flex; align-items:center; gap:6px;">
                        ✅ Vous avez voté — <strong>{{ $monChoix }}</strong>
                    </div>
                    @elseif($vote->statut === 'ferme')
                    <div style="margin-top:12px; padding:10px 14px; background:#fdf0ee;
                        border-radius:10px; font-size:12px; color:#e74c3c; font-weight:700;">
                        🔒 Vote fermé
                    </div>
                    @endif
                </div>

                {{-- Colonne 2: Participation --}}
                <div style="padding:18px 20px; border-right:1px solid #f0f4f8;">
                    <div style="font-size:11px; color:#aaa; text-transform:uppercase;
                        letter-spacing:1px; margin-bottom:12px; font-weight:700;">
                        👥 Participation ({{ count($ayantVote) }}/{{ $membresBureau->count() }})
                    </div>

                    {{-- Détail des votes par option --}}
                    @foreach($vote->options as $option)
    @php
        $votantsCetteOption = $vote->reponses->where('choix', $option);
        $couleurs = [
            0 => ['bg'=>'#edfaf1','color'=>'#27ae60','border'=>'#27ae60'],
            1 => ['bg'=>'#fdf0ee','color'=>'#e74c3c','border'=>'#e74c3c'],
            2 => ['bg'=>'#eef4fd','color'=>'#2e75b6','border'=>'#2e75b6'],
            3 => ['bg'=>'#fef9ee','color'=>'#f39c12','border'=>'#f39c12'],
        ];
        $idx = array_search($option, $vote->options);
        $c = $couleurs[$idx % 4];
    @endphp
    @if($votantsCetteOption->count() > 0)
    <div style="margin-bottom:12px;">
        <div style="font-size:11px; font-weight:800; color:{{ $c['color'] }};
            margin-bottom:6px; display:flex; align-items:center; gap:6px;">
            <span style="width:8px; height:8px; border-radius:50%;
                background:{{ $c['color'] }}; display:inline-block;"></span>
            {{ $option }} ({{ $votantsCetteOption->count() }})
        </div>
        <div style="padding:8px 10px; background:{{ $c['bg'] }};
            border-radius:8px; border-left:3px solid {{ $c['border'] }};">
            @foreach($votantsCetteOption as $rep)
            <div style="display:flex; align-items:center; gap:7px; padding:4px 0;
                border-bottom:1px solid rgba(0,0,0,0.04);">
                <div style="width:26px; height:26px; border-radius:50%; flex-shrink:0;
                    background:{{ $c['color'] }}; display:flex; align-items:center;
                    justify-content:center; color:white; font-size:10px; font-weight:800;">
                    {{ strtoupper(substr($rep->adherent->prenom ?? '?', 0, 1)) }}
                </div>
                <div>
                    <div style="font-size:12px; font-weight:700; color:#1a3a5c;">
                        {{ $rep->adherent->prenom ?? '—' }} {{ $rep->adherent->nom ?? '' }}
                    </div>
                    <div style="font-size:10px; color:#aaa;">
                        {{ $rep->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                <span style="margin-left:auto; font-size:11px;
                    color:{{ $c['color'] }}; font-weight:800;">
                    {{ $option }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @endforeach

    {{-- Adhérents n'ayant pas encore voté --}}
    @php
        $pasEncoreVote = $membresBureau->whereNotIn('id', $ayantVote);
    @endphp
    @if($pasEncoreVote->count() > 0)
    <div style="margin-top:10px;">
        <div style="font-size:11px; font-weight:800; color:#f39c12;
            margin-bottom:6px; display:flex; align-items:center; gap:6px;">
            <span style="width:8px; height:8px; border-radius:50%;
                background:#f39c12; display:inline-block;"></span>
            👁️ Pas encore voté ({{ $pasEncoreVote->count() }})
        </div>
        <div style="padding:8px 10px; background:#fef9ee;
            border-radius:8px; border-left:3px solid #f39c12;">
            @foreach($pasEncoreVote as $mb)
            <div style="display:flex; align-items:center; gap:7px; padding:4px 0;
                border-bottom:1px solid rgba(0,0,0,0.04);">
                <div style="width:26px; height:26px; border-radius:50%; flex-shrink:0;
                    background:linear-gradient(135deg,#bbb,#ddd);
                    display:flex; align-items:center; justify-content:center;
                    color:white; font-size:10px; font-weight:800;">
                    {{ strtoupper(substr($mb->prenom, 0, 1)) }}
                </div>
                <div style="font-size:12px; font-weight:700; color:#1a3a5c;">
                    {{ $mb->prenom }} {{ $mb->nom }}
                </div>
                <span style="margin-left:auto; font-size:11px;
                    color:#f39c12; font-weight:700;">⏳</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Confirmation de participation complète --}}
    @if($pasEncoreVote->count() === 0 && $membresBureau->count() > 0)
    <div style="margin-top:10px; padding:10px; background:#edfaf1;
        border-radius:8px; text-align:center; font-size:12px;
        color:#27ae60; font-weight:700;">
        🎉 Tout le monde a voté!
    </div>
    @endif

    {{-- إذا لا يوجد أعضاء bureau --}}
    @if($membresBureau->count() === 0)
    <div style="text-align:center; padding:20px; color:#aaa; font-size:12px;">
        Aucun membre bureau.<br>
        <a href="{{ route('parametres.index') }}" style="color:#2e75b6; font-weight:600;">
            Configurer →
        </a>
    </div>
    @endif
</div>

                {{-- === Colonne 3: Commentaires === --}}
                <div style="padding:18px 20px;">
                    <div style="font-size:11px; color:#aaa; text-transform:uppercase;
                        letter-spacing:1px; margin-bottom:12px; font-weight:700;">
                        💬 Commentaires ({{ $vote->commentaires->count() }})
                    </div>

                    {{-- Liste commentaires --}}
                    <div style="max-height:220px; overflow-y:auto; margin-bottom:12px;">
                        @forelse($vote->commentaires as $com)
                        <div style="padding:10px 12px; background:#f8faff; border-radius:10px;
                            margin-bottom:8px; border-left:3px solid #2e75b6; position:relative;">
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:5px;">
                                <div style="width:24px; height:24px; border-radius:50%;
                                    background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                    color:white; font-size:9px; font-weight:800;
                                    display:flex; align-items:center; justify-content:center;">
                                    {{ strtoupper(substr($com->adherent->prenom ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <span style="font-size:12px; font-weight:700; color:#1a3a5c;">
                                        {{ $com->adherent->prenom ?? '—' }} {{ $com->adherent->nom ?? '' }}
                                    </span>
                                    <span style="font-size:10px; color:#aaa; margin-left:6px;">
                                        {{ $com->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                {{-- حذف التعليق --}}
                                @if($user->role === 'admin' || $com->adherent_id === $user->id)
                                <form action="{{ route('votes.commentaires.supprimer', $com) }}"
                                    method="POST" style="margin-left:auto;"
                                    onsubmit="return confirm('Supprimer?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="background:none; border:none; color:#ccc;
                                        cursor:pointer; font-size:12px; padding:2px 5px;"
                                        onmouseover="this.style.color='#e74c3c'"
                                        onmouseout="this.style.color='#ccc'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                            <div style="font-size:12px; color:#555; line-height:1.5;">
                                {{ $com->contenu }}
                            </div>
                        </div>
                        @empty
                        <div style="text-align:center; padding:20px; color:#ccc; font-size:12px;">
                            <i class="fas fa-comment-slash fa-2x" style="display:block; margin-bottom:8px;"></i>
                            Aucun commentaire
                        </div>
                        @endforelse
                    </div>

                    {{-- إضافة تعليق --}}
                    @if($vote->peutVoir($user))
                    <form action="{{ route('votes.commenter', $vote) }}" method="POST">
                        @csrf
                        <div style="display:flex; gap:8px; align-items:flex-end;">
                            <textarea name="contenu" rows="2" required
                                placeholder="Votre commentaire..."
                                style="flex:1; padding:10px 12px; border:2px solid #e8edf2;
                                border-radius:10px; font-size:12px; resize:none; outline:none;
                                transition:border-color 0.2s; font-family:inherit;"
                                onfocus="this.style.borderColor='#2e75b6'"
                                onblur="this.style.borderColor='#e8edf2'"></textarea>
                            <button type="submit"
                                style="padding:10px 14px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                border:none; border-radius:10px; color:white; font-size:13px;
                                cursor:pointer; flex-shrink:0; box-shadow:0 3px 10px rgba(46,117,182,0.35);">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    @endif
                </div>

            </div>{{-- end grid 3 col --}}
        </div>{{-- end vote card --}}
        @empty
        <div style="text-align:center; padding:50px; color:#aaa;">
            <i class="fas fa-vote-yea fa-3x" style="display:block; margin-bottom:15px; color:#ddd;"></i>
            <div style="font-size:15px; font-weight:600; margin-bottom:6px;">Aucun vote créé</div>
            @if($user->role === 'admin')
            <div style="font-size:13px;">Cliquez sur "Créer un Vote" pour commencer</div>
            @endif
        </div>
        @endforelse
    </div>
</div>

{{-- ===== Scripts ===== --}}
<script>
function toggleVoteForm() {
    const div = document.getElementById('createVoteDiv');
    const isHidden = div.style.display === 'none' || div.style.display === '';
    div.style.display = isHidden ? 'block' : 'none';
}

function addVoteOption() {
    const container = document.getElementById('voteOptions');
    const div = document.createElement('div');
    div.style.cssText = 'display:flex; gap:8px; margin-bottom:8px;';
    div.innerHTML = `
        <input type="text" name="options[]" placeholder="Nouvelle option"
            style="flex:1; padding:10px 14px; border:2px solid #e8edf2;
            border-radius:8px; font-size:13px; outline:none;"
            onfocus="this.style.borderColor='#2e75b6'"
            onblur="this.style.borderColor='#e8edf2'">
        <button type="button" onclick="this.parentElement.remove()"
            style="width:34px; height:38px; background:#fdf0ee; border:none;
            border-radius:8px; color:#e74c3c; cursor:pointer; font-size:16px; font-weight:bold;">×</button>
    `;
    container.appendChild(div);
    container.querySelector('input:last-of-type')?.focus();
}

function updateRadioStyle(radio) {
    // Réinitialisation des styles
    document.querySelectorAll('input[name="visible_pour"]').forEach(r => {
        const btn = r.nextElementSibling;
        if (btn) {
            btn.style.borderColor = '#e8edf2';
            btn.style.color = '#888';
            btn.style.background = 'white';
        }
    });
    // Activation de l'élément sélectionné
    const activeBtn = radio.nextElementSibling;
    if (activeBtn) {
        activeBtn.style.borderColor = '#2e75b6';
        activeBtn.style.color = '#2e75b6';
        activeBtn.style.background = '#eef4fd';
    }
}
</script>

    <x-slot name="scripts">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        // Chart 1 — Adhésions
        const ctx1 = document.getElementById('adherentsChart').getContext('2d');
        const g1 = ctx1.createLinearGradient(0,0,0,300);
        g1.addColorStop(0,'rgba(46,117,182,0.3)');
        g1.addColorStop(1,'rgba(46,117,182,0)');
        const adherentsChart = new Chart(ctx1, {
            type:'line',
            data:{
                labels:['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'],
                datasets:[{
                    label:'Adhérents',
                    data:[{{ $adhesionsParMois[1]??0 }},{{ $adhesionsParMois[2]??0 }},{{ $adhesionsParMois[3]??0 }},{{ $adhesionsParMois[4]??0 }},{{ $adhesionsParMois[5]??0 }},{{ $adhesionsParMois[6]??0 }},{{ $adhesionsParMois[7]??0 }},{{ $adhesionsParMois[8]??0 }},{{ $adhesionsParMois[9]??0 }},{{ $adhesionsParMois[10]??0 }},{{ $adhesionsParMois[11]??0 }},{{ $adhesionsParMois[12]??0 }}],
                    borderColor:'#2e75b6', backgroundColor:g1,
                    tension:0.4, fill:true, pointBackgroundColor:'#7ab8f5', pointRadius:4,
                }]
            },
            options:{
                responsive:true,
                plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1a3a5c'} },
                scales:{
                    x:{ grid:{color:'#f0f4f8'}, ticks:{color:'#aaa',font:{size:11}} },
                    y:{ grid:{color:'#f0f4f8'}, ticks:{color:'#aaa',stepSize:1} }
                }
            }
        });

        // Chart 2 — Types
        new Chart(document.getElementById('typesChart'),{
            type:'doughnut',
            data:{
                labels:['Statutaires','Détachés','Retraités'],
                datasets:[{
                    data:[{{ $statutaires }},{{ $detaches }},{{ $retraites }}],
                    backgroundColor:['#2e75b6','#f39c12','#27ae60'],
                    borderColor:'white', borderWidth:3,
                }]
            },
            options:{
                responsive:true,
                plugins:{
                    legend:{position:'bottom',labels:{color:'#555',padding:12,font:{size:11},usePointStyle:true}},
                    tooltip:{backgroundColor:'#1a3a5c'}
                },
                cutout:'65%',
            }
        });

        // Chart 3 — Aides par type
        new Chart(document.getElementById('demandesChart'),{
            type:'bar',
            data:{
                labels:['Scolaire','Hajj','Naissance','Mariage','Décès','Ramadan','Estivage','Prêt','Autre'],
                datasets:[{
                    label:'Aides',
                    data:[
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','entree_scolaire'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','hajj'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','naissance'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','mariage'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','deces'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','panier_ramadan'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','estivage'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','pret'))->count() }},
                        {{ \App\Models\AideBeneficiaire::whereHas('aide',fn($q)=>$q->where('type','autre'))->count() }},
                    ],
                    backgroundColor:['rgba(46,117,182,0.8)','rgba(142,68,173,0.8)','rgba(39,174,96,0.8)',
                        'rgba(231,76,60,0.8)','rgba(51,51,51,0.8)','rgba(243,156,18,0.8)',
                        'rgba(22,160,133,0.8)','rgba(39,174,96,0.6)','rgba(136,136,136,0.8)'],
                    borderRadius:6,
                }]
            },
            options:{
                responsive:true,
                plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1a3a5c'} },
                scales:{
                    x:{ grid:{display:false}, ticks:{color:'#888',font:{size:10}} },
                    y:{ grid:{color:'#f0f4f8'}, ticks:{color:'#aaa',stepSize:1} }
                }
            }
        });

        // Chart 4 — Statut bénéficiaires
        new Chart(document.getElementById('statutChart'),{
            type:'pie',
            data:{
                labels:['Approuvées','En attente','Refusées'],
                datasets:[{
                    data:[
                        {{ \App\Models\AideBeneficiaire::where('statut','approuve')->count() }},
                        {{ \App\Models\AideBeneficiaire::where('statut','en_attente')->count() }},
                        {{ \App\Models\AideBeneficiaire::where('statut','refuse')->count() }},
                    ],
                    backgroundColor:['rgba(39,174,96,0.85)','rgba(243,156,18,0.85)','rgba(231,76,60,0.85)'],
                    borderColor:'white', borderWidth:3,
                }]
            },
            options:{
                responsive:true,
                plugins:{
                    legend:{position:'bottom',labels:{color:'#555',padding:12,font:{size:11},usePointStyle:true}},
                    tooltip:{backgroundColor:'#1a3a5c'}
                }
            }
        });

        function updateStats() {
            const annee = document.getElementById('filterAnnee').value;
            const mois = document.getElementById('filterMois').value;
            const type = document.getElementById('filterType').value;
            fetch(`/api/dashboard-stats?annee=${annee}&mois=${mois}&type=${type}`)
                .then(r=>r.json())
                .then(data=>{
                    document.getElementById('totalAdherents').textContent = data.totalAdherents;
                    document.getElementById('enAttente').textContent = data.enAttente;
                    document.getElementById('totalDemandes').textContent = data.demandes;
                    adherentsChart.data.datasets[0].data = data.adhesionsParMois;
                    adherentsChart.update();
                }).catch(()=>{});
        }

        function resetFilters() {
            document.getElementById('filterAnnee').value = '{{ date("Y") }}';
            document.getElementById('filterMois').value = '';
            document.getElementById('filterType').value = '';
            updateStats();
        }
        </script>
    </x-slot>

</x-app-layout>
