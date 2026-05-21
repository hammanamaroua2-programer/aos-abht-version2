<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-home" style="color:#7ab8f5;"></i> Mon Espace
    </x-slot>
    <x-slot name="subtitle">Bienvenue {{ Auth::guard('adherent')->user()->prenom }} !</x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- En-tête du profil --}}
    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
        border-radius:20px; padding:25px 30px; margin-bottom:25px;
        box-shadow:0 8px 30px rgba(46,117,182,0.3); position:relative; overflow:hidden;">
        <div style="position:absolute; top:-40px; right:-40px; width:180px; height:180px;
            background:rgba(255,255,255,0.04); border-radius:50%;"></div>
        <div style="position:absolute; bottom:-60px; right:150px; width:150px; height:150px;
            background:rgba(255,255,255,0.03); border-radius:50%;"></div>

        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            <div style="width:70px; height:70px; background:rgba(255,255,255,0.15);
                border:2px solid rgba(255,255,255,0.25); border-radius:50%;
                display:flex; align-items:center; justify-content:center;
                font-size:28px; font-weight:800; color:white; flex-shrink:0;
                box-shadow:0 0 20px rgba(46,117,182,0.4);">
                {{ strtoupper(substr(Auth::guard('adherent')->user()->prenom, 0, 1)) }}
            </div>
            <div style="flex:1;">
                <h2 style="color:white; font-size:22px; font-weight:800; margin-bottom:4px;">
                    {{ Auth::guard('adherent')->user()->prenom }}
                    {{ Auth::guard('adherent')->user()->nom }}
                </h2>
                <div style="display:flex; gap:15px; flex-wrap:wrap; font-size:12px; color:rgba(255,255,255,0.65);">
                    <span><i class="fas fa-id-card" style="color:#7ab8f5;"></i> {{ Auth::guard('adherent')->user()->cin }}</span>
                    <span><i class="fas fa-briefcase" style="color:#7ab8f5;"></i> {{ Auth::guard('adherent')->user()->grade }}</span>
                    <span><i class="fas fa-layer-group" style="color:#7ab8f5;"></i> Échelle {{ Auth::guard('adherent')->user()->echelle }}</span>
                    <span><i class="fas fa-hashtag" style="color:#7ab8f5;"></i> {{ Auth::guard('adherent')->user()->matricule }}</span>
                </div>
            </div>
            <div style="text-align:right; flex-shrink:0; z-index:1;">
                <div style="font-size:11px; color:rgba(255,255,255,0.5); margin-bottom:3px;">Cotisation</div>
                <div style="font-size:28px; font-weight:800; color:white;">
                    {{ Auth::guard('adherent')->user()->montant_cotisation }} DH
                </div>
                <div style="margin-top:8px;">
                    @if(Auth::guard('adherent')->user()->statut === 'actif')
                        <span style="background:rgba(39,174,96,0.2); color:#2ecc71; padding:4px 12px;
                            border-radius:20px; font-size:12px; font-weight:700;
                            border:1px solid rgba(39,174,96,0.3);">✅ Actif</span>
                    @else
                        <span style="background:rgba(243,156,18,0.2); color:#f39c12; padding:4px 12px;
                            border-radius:20px; font-size:12px; font-weight:700;">⏳ En attente</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes statistiques --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px;">
                <div style="width:42px; height:42px; border-radius:10px; background:#eef4fd;
                    color:#2e75b6; font-size:17px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:10px;">
                    <i class="fas fa-gift"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ $nbMesAides }}
                </div>
                <div style="font-size:12px; color:#888;">Mes Aides</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:18px;">
                <div style="width:42px; height:42px; border-radius:10px; background:#edfaf1;
                    color:#27ae60; font-size:17px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:10px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ $nbApprouvees }}
                </div>
                <div style="font-size:12px; color:#888;">Approuvées</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:18px;">
                <div style="width:42px; height:42px; border-radius:10px; background:#f5eef8;
                    color:#8e44ad; font-size:17px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:10px;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ $nbEvenements }}
                </div>
                <div style="font-size:12px; color:#888;">Événements</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a5c3a,#16a085);"></div>
            <div style="padding:18px;">
                <div style="width:42px; height:42px; border-radius:10px; background:#eafaf1;
                    color:#16a085; font-size:17px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:10px;">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ $nbCommissions }}
                </div>
                <div style="font-size:12px; color:#888;">Commissions</div>
            </div>
        </div>
    </div>

    {{-- Aides disponibles --}}
    @if($aidesDisponibles->count() > 0)
    <div class="card animate" style="overflow:hidden; margin-bottom:25px;">
        <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
        <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
            display:flex; align-items:center; justify-content:space-between;">
            <strong style="color:#1a3a5c;">
                <i class="fas fa-bell" style="color:#27ae60;"></i>
                Aides Disponibles — Demandez maintenant !
                <span style="background:#edfaf1; color:#27ae60; padding:2px 8px;
                    border-radius:10px; font-size:12px; margin-left:6px;">
                    {{ $aidesDisponibles->count() }}
                </span>
            </strong>
            <a href="{{ route('mes.aides') }}" class="btn-view-all">Voir toutes →</a>
        </div>
        <div style="padding:20px; display:grid; grid-template-columns:repeat(3,1fr); gap:15px;">
            @foreach($aidesDisponibles as $aide)
            <div style="border:2px solid #e8edf2; border-radius:14px; padding:18px;
                transition:all 0.3s; text-align:center;"
                onmouseover="this.style.borderColor='#27ae60'; this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(39,174,96,0.15)'"
                onmouseout="this.style.borderColor='#e8edf2'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="font-size:28px; margin-bottom:8px;">
                    @switch($aide->type)
                        @case('entree_scolaire') 🎒 @break
                        @case('hajj') 🕌 @break
                        @case('naissance') 👶 @break
                        @case('mariage') 💍 @break
                        @case('deces') 🖤 @break
                        @case('panier_ramadan') 🌙 @break
                        @case('pret') 💰 @break
                        @default 📋
                    @endswitch
                </div>
                <div style="font-weight:700; color:#1a3a5c; font-size:13px; margin-bottom:5px;">
                    {{ Str::limit($aide->titre, 25) }}
                </div>
                <div style="font-size:20px; font-weight:800; color:#27ae60; margin-bottom:10px;">
                    {{ number_format($aide->montant_fixe, 0) }} DH
                </div>
                <form action="{{ route('aides.demander', $aide) }}" method="POST">
                    @csrf
                    <button type="submit" style="width:100%; padding:8px;
                        background:linear-gradient(135deg,#1a5c2a,#27ae60);
                        border:none; border-radius:8px; color:white;
                        font-size:12px; font-weight:700; cursor:pointer; transition:all 0.3s;">
                        <i class="fas fa-hand-holding-heart"></i> Demander
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Événements à venir --}}
    @if($evenementsDisponibles->count() > 0)
    <div class="card animate" style="overflow:hidden; margin-bottom:25px;">
        <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
        <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
            display:flex; align-items:center; justify-content:space-between;">
            <strong style="color:#1a3a5c;">
                <i class="fas fa-calendar-alt" style="color:#8e44ad;"></i>
                Événements à venir
                <span style="background:#f5eef8; color:#8e44ad; padding:2px 8px;
                    border-radius:10px; font-size:12px; margin-left:6px;">
                    {{ $evenementsDisponibles->count() }}
                </span>
            </strong>
            <a href="{{ route('evenements.index') }}" class="btn-view-all">Voir tous →</a>
        </div>
        <div style="padding:20px; display:grid; grid-template-columns:repeat(3,1fr); gap:15px;">
            @foreach($evenementsDisponibles as $ev)
            <div style="border:2px solid #e8edf2; border-radius:14px; padding:18px;
                transition:all 0.3s;"
                onmouseover="this.style.borderColor='#8e44ad'; this.style.transform='translateY(-4px)'"
                onmouseout="this.style.borderColor='#e8edf2'; this.style.transform='translateY(0)'">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                    <div style="width:42px; height:42px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                        border-radius:10px; display:flex; flex-direction:column;
                        align-items:center; justify-content:center; color:white; flex-shrink:0;">
                        <div style="font-size:9px; line-height:1;">{{ strtoupper($ev->date_evenement->format('M')) }}</div>
                        <div style="font-size:16px; font-weight:800; line-height:1;">{{ $ev->date_evenement->format('d') }}</div>
                    </div>
                    <div>
                        <div style="font-weight:700; color:#1a3a5c; font-size:13px;">{{ Str::limit($ev->titre, 20) }}</div>
                        @if($ev->lieu)
                        <div style="font-size:11px; color:#aaa;">
                            <i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i> {{ Str::limit($ev->lieu, 15) }}
                        </div>
                        @endif
                    </div>
                </div>
                <div style="font-size:12px; color:#888; margin-bottom:10px;">
                    <i class="fas fa-users" style="color:#8e44ad;"></i>
                    {{ $ev->places_restantes }} places restantes
                </div>
                <a href="{{ route('evenements.show', $ev) }}"
                    style="display:block; text-align:center; padding:8px;
                    background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                    border-radius:8px; color:white; font-size:12px;
                    font-weight:700; text-decoration:none;">
                    <i class="fas fa-eye"></i> Voir & S'inscrire
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Historique récent --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px; margin-bottom:25px;">

        {{-- Mes dernières aides --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; justify-content:space-between;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-gift" style="color:#27ae60;"></i> Mes dernières aides
                </strong>
                <a href="{{ route('mes.aides') }}" class="btn-view-all">Voir toutes →</a>
            </div>
            <div>
                @forelse($mesDernieresAides as $ben)
                <div style="padding:12px 20px; border-bottom:1px solid #f5f7fa;
                    display:flex; align-items:center; gap:10px;"
                    onmouseover="this.style.background='#f8faff'"
                    onmouseout="this.style.background='white'">
                    <div style="font-size:20px; flex-shrink:0;">
                        @switch($ben->aide->type ?? 'autre')
                            @case('entree_scolaire') 🎒 @break
                            @case('hajj') 🕌 @break
                            @case('naissance') 👶 @break
                            @case('mariage') 💍 @break
                            @case('deces') 🖤 @break
                            @case('panier_ramadan') 🌙 @break
                            @default 📋
                        @endswitch
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                            {{ $ben->aide->titre ?? '—' }}
                        </div>
                        <div style="font-size:11px; color:#aaa;">
                            {{ $ben->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                    <div style="text-align:right;">
                        @if($ben->statut === 'approuve')
                            <div style="font-weight:800; color:#27ae60; font-size:13px;">+{{ number_format($ben->montant_accorde, 0) }} DH</div>
                            <span class="badge badge-success" style="font-size:10px;">✅</span>
                        @elseif($ben->statut === 'en_attente')
                            <span class="badge badge-warning">⏳ Attente</span>
                        @else
                            <span class="badge badge-danger">❌ Refusé</span>
                        @endif
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:30px; color:#aaa;">
                    <i class="fas fa-gift fa-2x" style="display:block; margin-bottom:8px;"></i>
                    Aucune aide
                </div>
                @endforelse
            </div>
        </div>

        {{-- Mes événements --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; justify-content:space-between;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-calendar-check" style="color:#8e44ad;"></i> Mes événements
                </strong>
                <a href="{{ route('evenements.index') }}" class="btn-view-all">Voir tous →</a>
            </div>
            <div>
                @forelse($mesInscriptions as $inscription)
                <div style="padding:12px 20px; border-bottom:1px solid #f5f7fa;
                    display:flex; align-items:center; gap:10px;"
                    onmouseover="this.style.background='#f8faff'"
                    onmouseout="this.style.background='white'">
                    <div style="width:40px; height:40px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                        border-radius:10px; display:flex; flex-direction:column;
                        align-items:center; justify-content:center; color:white; flex-shrink:0;">
                        <div style="font-size:8px; line-height:1;">{{ strtoupper($inscription->evenement->date_evenement->format('M')) }}</div>
                        <div style="font-size:14px; font-weight:800; line-height:1;">{{ $inscription->evenement->date_evenement->format('d') }}</div>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                            {{ $inscription->evenement->titre }}
                        </div>
                        @if($inscription->evenement->lieu)
                        <div style="font-size:11px; color:#aaa;">
                            <i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i>
                            {{ $inscription->evenement->lieu }}
                        </div>
                        @endif
                    </div>
                    <span class="badge badge-success" style="font-size:10px;">✅ Inscrit</span>
                </div>
                @empty
                <div style="text-align:center; padding:30px; color:#aaa;">
                    <i class="fas fa-calendar-times fa-2x" style="display:block; margin-bottom:8px;"></i>
                    Aucune inscription
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Section Votes --}}
    @php
        $user = Auth::guard('adherent')->user();
    @endphp

    @if($votes->count() > 0)
    <div class="card animate" style="overflow:hidden; margin-top:25px;">
        <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
        <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
            display:flex; align-items:center; gap:10px;">
            <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                border-radius:10px; display:flex; align-items:center; justify-content:center;">
                <i class="fas fa-vote-yea" style="color:white;"></i>
            </div>
            <strong style="color:#1a3a5c; font-size:15px;">Votes</strong>
            <span style="background:#eef4fd; color:#2e75b6; padding:3px 10px;
                border-radius:20px; font-size:12px; font-weight:600;">
                {{ $votes->count() }}
            </span>
        </div>

        <div style="padding:20px;">
            @foreach($votes as $vote)
            @php
                $resultats = $vote->resultats;
                $total     = array_sum($resultats);
                $monChoix  = $vote->choixDe($user->id);
            @endphp
            <div style="border:1.5px solid #e8edf2; border-radius:14px; margin-bottom:18px;
                overflow:hidden;">

                {{-- En-tête du vote --}}
                <div style="padding:16px 20px; background:#f8faff; border-bottom:1px solid #f0f4f8;">
                    <div style="font-weight:800; color:#1a3a5c; font-size:14px; margin-bottom:8px;">
                        {{ $vote->question }}
                    </div>
                    <div style="display:flex; gap:7px; flex-wrap:wrap;">
                        <span style="background:{{ $vote->visible_pour==='bureau'?'#eef4fd':'#edfaf1' }};
                            color:{{ $vote->visible_pour==='bureau'?'#2e75b6':'#27ae60' }};
                            padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700;">
                            {{ $vote->visible_pour==='bureau'?'👥 Bureau':'🌍 Tous' }}
                        </span>
                        <span style="background:{{ $vote->statut==='ouvert'?'#edfaf1':'#fdf0ee' }};
                            color:{{ $vote->statut==='ouvert'?'#27ae60':'#e74c3c' }};
                            padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700;">
                            {{ $vote->statut==='ouvert'?'🟢 Ouvert':'🔒 Fermé' }}
                        </span>
                        @if($vote->date_fin)
                        <span style="background:#fef9ee; color:#f39c12; padding:3px 10px;
                            border-radius:20px; font-size:11px; font-weight:700;">
                            📅 {{ $vote->date_fin->format('d/m/Y') }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Corps du vote --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0;">

                    {{-- Résultats et Action de vote --}}
                    <div style="padding:16px 20px; border-right:1px solid #f0f4f8;">
                        <div style="font-size:11px; color:#aaa; font-weight:700;
                            text-transform:uppercase; letter-spacing:1px; margin-bottom:10px;">
                            📊 Résultats ({{ $total }})
                        </div>

                        @foreach($vote->options as $option)
                        @php
                            $count = $resultats[$option] ?? 0;
                            $pct   = $total > 0 ? round($count/$total*100) : 0;
                            $isMyChoice = $monChoix === $option;
                        @endphp
                        <div style="margin-bottom:10px;">
                            <div style="display:flex; justify-content:space-between;
                                font-size:12px; margin-bottom:4px; align-items:center;">
                                <span style="font-weight:700;
                                    color:{{ $isMyChoice?'#2e75b6':'#555' }};
                                    display:flex; align-items:center; gap:5px;">
                                    @if($isMyChoice)
                                    <span style="background:#2e75b6; color:white; font-size:9px;
                                        padding:1px 6px; border-radius:10px;">MON VOTE</span>
                                    @endif
                                    {{ $option }}
                                </span>
                                <span style="color:#aaa; font-size:11px;">{{ $count }} ({{ $pct }}%)</span>
                            </div>
                            <div style="height:8px; background:#f0f4f8; border-radius:10px; overflow:hidden;">
                                <div style="height:100%; width:{{ $pct }}%;
                                    background:{{ $isMyChoice?'linear-gradient(90deg,#27ae60,#2ecc71)':'linear-gradient(90deg,#1a3a5c,#2e75b6)' }};
                                    border-radius:10px; transition:width 0.8s;"></div>
                            </div>
                        </div>
                        @endforeach

                        @if($vote->statut==='ouvert' && $vote->peutVoter($user) && !$vote->aVote($user->id))
                        <div style="margin-top:12px; padding:12px; background:#f0f8ff;
                            border-radius:10px; border:1.5px dashed #2e75b6;">
                            <div style="font-size:11px; color:#2e75b6; font-weight:800;
                                margin-bottom:8px; text-transform:uppercase;">🗳️ Votre vote :</div>
                            <form action="{{ route('votes.voter', $vote) }}" method="POST">
                                @csrf
                                <div style="display:flex; flex-direction:column; gap:6px;">
                                    @foreach($vote->options as $option)
                                    <button type="submit" name="choix" value="{{ $option }}"
                                        style="padding:9px 14px; border:1.5px solid #2e75b6;
                                        border-radius:8px; background:white; color:#1a3a5c;
                                        font-size:12px; font-weight:700; cursor:pointer;
                                        text-align:left; transition:all 0.2s;"
                                        onmouseover="this.style.background='#1a3a5c'; this.style.color='white'"
                                        onmouseout="this.style.background='white'; this.style.color='#1a3a5c'">
                                        {{ $option }}
                                    </button>
                                    @endforeach
                                </div>
                            </form>
                        </div>
                        @elseif($vote->aVote($user->id))
                        <div style="margin-top:10px; padding:10px; background:#edfaf1;
                            border-radius:10px; font-size:12px; color:#27ae60; font-weight:700;">
                            ✅ Vous avez voté — <strong>{{ $monChoix }}</strong>
                        </div>
                        @elseif($vote->statut==='ferme')
                        <div style="margin-top:10px; padding:10px; background:#fdf0ee;
                            border-radius:10px; font-size:12px; color:#e74c3c; font-weight:700;">
                            🔒 Vote fermé
                        </div>
                        @elseif($vote->visible_pour==='bureau' && !$user->is_bureau)
                        <div style="margin-top:10px; padding:10px; background:#fef9ee;
                            border-radius:10px; font-size:12px; color:#f39c12; font-weight:700;">
                            👥 Réservé au Bureau
                        </div>
                        @endif
                    </div>

                    {{-- Commentaires --}}
                    <div style="padding:16px 20px;">
                        <div style="font-size:11px; color:#aaa; font-weight:700;
                            text-transform:uppercase; letter-spacing:1px; margin-bottom:10px;">
                            💬 Commentaires ({{ $vote->commentaires->count() }})
                        </div>

                        <div style="max-height:180px; overflow-y:auto; margin-bottom:10px;">
                            @forelse($vote->commentaires as $com)
                            <div style="padding:8px 10px; background:#f8faff; border-radius:8px;
                                margin-bottom:6px; border-left:3px solid #2e75b6;">
                                <div style="display:flex; align-items:center; gap:6px; margin-bottom:4px;">
                                    <div style="width:22px; height:22px; border-radius:50%;
                                        background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                        color:white; font-size:9px; font-weight:800;
                                        display:flex; align-items:center; justify-content:center;">
                                        {{ strtoupper(substr($com->adherent->prenom ?? '?', 0, 1)) }}
                                    </div>
                                    <span style="font-size:11px; font-weight:700; color:#1a3a5c;">
                                        {{ $com->adherent->prenom ?? '—' }}
                                    </span>
                                    <span style="font-size:10px; color:#aaa; margin-left:auto;">
                                        {{ $com->created_at->diffForHumans() }}
                                    </span>
                                    @if($com->adherent_id === $user->id)
                                    <form action="{{ route('votes.commentaires.supprimer', $com) }}"
                                        method="POST" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            style="background:none; border:none; color:#ddd;
                                            cursor:pointer; font-size:11px;"
                                            onmouseover="this.style.color='#e74c3c'"
                                            onmouseout="this.style.color='#ddd'">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                                <div style="font-size:12px; color:#555;">{{ $com->contenu }}</div>
                            </div>
                            @empty
                            <div style="text-align:center; padding:15px; color:#ccc; font-size:12px;">
                                <i class="fas fa-comment-slash"></i> Aucun commentaire
                            </div>
                            @endforelse
                        </div>

                        <form action="{{ route('votes.commenter', $vote) }}" method="POST">
                            @csrf
                            <div style="display:flex; gap:8px; align-items:flex-end;">
                                <textarea name="contenu" rows="2" required
                                    placeholder="Votre commentaire..."
                                    style="flex:1; padding:8px 12px; border:2px solid #e8edf2;
                                    border-radius:8px; font-size:12px; resize:none; outline:none;
                                    font-family:inherit; transition:border-color 0.2s;"
                                    onfocus="this.style.borderColor='#2e75b6'"
                                    onblur="this.style.borderColor='#e8edf2'"></textarea>
                                <button type="submit"
                                    style="padding:8px 12px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                    border:none; border-radius:8px; color:white;
                                    cursor:pointer; flex-shrink:0;">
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
