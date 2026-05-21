<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-users-cog" style="color:#7ab8f5;"></i> {{ $commission->nom }}
    </x-slot>
    <x-slot name="subtitle">{{ $commission->type_label }}</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('commissions.index') }}" class="btn btn-sm"
            style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        @if(Auth::guard('adherent')->user()->isAdmin())
        <a href="{{ route('commissions.edit', $commission) }}" class="btn btn-sm"
            style="background:rgba(243,156,18,0.2); color:#f39c12; border:1px solid rgba(243,156,18,0.3);">
            <i class="fas fa-edit"></i> Modifier
        </a>
        @endif
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger animate">
            <i class="fas fa-times-circle"></i> {{ session('error') }}
        </div>
    @endif

    @php
        $user = Auth::guard('adherent')->user();
        $colors = [
            'sociale'    => ['from'=>'#1a5c2a','to'=>'#27ae60'],
            'culturelle' => ['from'=>'#4a1a5c','to'=>'#8e44ad'],
            'financiere' => ['from'=>'#1a3a5c','to'=>'#2e75b6'],
            'sportive'   => ['from'=>'#922b21','to'=>'#e74c3c'],
            'autre'      => ['from'=>'#555','to'=>'#888'],
        ];
        $c = $colors[$commission->type] ?? $colors['autre'];
        $emojis = ['sociale'=>'🤝','culturelle'=>'🎭','financiere'=>'💰','sportive'=>'⚽','autre'=>'📋'];
    @endphp

    {{-- Header --}}
    <div style="background:linear-gradient(135deg,{{ $c['from'] }},{{ $c['to'] }});
        border-radius:20px; padding:30px; margin-bottom:25px;
        box-shadow:0 8px 30px rgba(0,0,0,0.2); position:relative; overflow:hidden;">
        <div style="position:absolute; top:-50px; right:-50px; width:200px; height:200px;
            background:rgba(255,255,255,0.05); border-radius:50%;"></div>
        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            <div style="width:70px; height:70px; background:rgba(255,255,255,0.15);
                border:2px solid rgba(255,255,255,0.2); border-radius:16px;
                display:flex; align-items:center; justify-content:center;
                font-size:32px; flex-shrink:0;">
                {{ $emojis[$commission->type] ?? '📋' }}
            </div>
            <div style="flex:1;">
                <h2 style="color:white; font-size:24px; font-weight:800; margin-bottom:6px;">
                    {{ $commission->nom }}
                </h2>
                <div style="display:flex; gap:12px; flex-wrap:wrap; font-size:13px; color:rgba(255,255,255,0.75);">
                    <span><i class="fas fa-crown" style="color:#f39c12;"></i>
                        {{ $commission->president->prenom ?? '—' }} {{ $commission->president->nom ?? '' }}
                    </span>
                    <span><i class="fas fa-users" style="color:white;"></i>
                        {{ $commission->membresAcceptes->count() }} membres
                    </span>
                    <span><i class="fas fa-bullhorn" style="color:white;"></i>
                        {{ $commission->annonces->count() }} annonces
                    </span>
                </div>
            </div>
            <div style="text-align:right;">
                @if($commission->statut === 'active')
                    <span style="background:rgba(255,255,255,0.2); color:white; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;">✅ Active</span>
                @else
                    <span style="background:rgba(0,0,0,0.2); color:rgba(255,255,255,0.7); padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;">⏸️ Inactive</span>
                @endif

                {{-- Rejoindre --}}
                @if(!$isMembre && !$isPresident && !$user->isAdmin())
                @php
                    $dejaDemandeStatut = $commission->membres()
                        ->where('adherent_id', $user->id)->first();
                @endphp
                @if($dejaDemandeStatut && $dejaDemandeStatut->statut === 'en_attente')
                    <div style="margin-top:10px; font-size:12px; color:rgba(255,255,255,0.7);">
                        ⏳ Demande en attente
                    </div>
                @elseif(!$dejaDemandeStatut)
                    <form action="{{ route('commissions.rejoindre', $commission) }}" method="POST" style="margin-top:10px;">
                        @csrf
                        <button type="submit" style="padding:8px 18px; background:rgba(255,255,255,0.2);
                            border:1px solid rgba(255,255,255,0.4); border-radius:10px;
                            color:white; font-size:13px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.3)'"
                            onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                            <i class="fas fa-user-plus"></i> Rejoindre
                        </button>
                    </form>
                @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div style="display:flex; gap:5px; margin-bottom:20px; background:white;
        padding:6px; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,0.06);">
        @foreach(['membres'=>['icon'=>'fas fa-users','label'=>'Membres'],
                  'annonces'=>['icon'=>'fas fa-bullhorn','label'=>'Annonces'],
                  'reunions'=>['icon'=>'fas fa-calendar','label'=>'Réunions'],
                  'votes'=>['icon'=>'fas fa-vote-yea','label'=>'Votes']] as $tab => $info)
        <button onclick="showTab('{{ $tab }}')" id="tab_{{ $tab }}"
            style="flex:1; padding:10px; border:none; border-radius:10px; cursor:pointer;
            font-size:13px; font-weight:600; transition:all 0.3s;
            background:{{ $tab === 'membres' ? 'linear-gradient(135deg,#1a3a5c,#2e75b6)' : 'transparent' }};
            color:{{ $tab === 'membres' ? 'white' : '#888' }};">
            <i class="{{ $info['icon'] }}"></i> {{ $info['label'] }}
        </button>
        @endforeach
    </div>

    {{-- TAB: Membres --}}
    <div id="content_membres">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Liste membres --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; justify-content:space-between;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-users" style="color:#2e75b6;"></i>
                        Membres ({{ $commission->membresAcceptes->count() }})
                    </strong>
                </div>
                <div style="max-height:400px; overflow-y:auto;">
                    @forelse($commission->membres->where('statut','accepte') as $membre)
                    <div style="padding:12px 20px; border-bottom:1px solid #f5f7fa;
                        display:flex; align-items:center; gap:12px;"
                        onmouseover="this.style.background='#f8faff'"
                        onmouseout="this.style.background='white'">
                        <div style="width:38px; height:38px; border-radius:50%;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            display:flex; align-items:center; justify-content:center;
                            color:white; font-size:14px; font-weight:700; flex-shrink:0;">
                            @if($membre->role === 'president') 👑
                            @else {{ strtoupper(substr($membre->adherent->prenom ?? 'A',0,1)) }}
                            @endif
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                {{ $membre->adherent->prenom ?? '—' }} {{ $membre->adherent->nom ?? '' }}
                            </div>
                            <div style="font-size:11px; color:#aaa;">{{ $membre->adherent->grade ?? '' }}</div>
                        </div>
                        <span class="badge {{ $membre->role==='president' ? 'badge-warning' : 'badge-info' }}">
                            {{ ucfirst($membre->role) }}
                        </span>
                        @if(($isPresident || $user->isAdmin()) && $membre->role !== 'president')
                        <form action="{{ route('commissions.retirerMembre', $membre) }}"
                            method="POST" onsubmit="return confirm('Retirer?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                    @empty
                    <div style="text-align:center; padding:30px; color:#aaa;">Aucun membre</div>
                    @endforelse
                </div>
            </div>

            <div style="display:flex; flex-direction:column; gap:20px;">

                {{-- En attente --}}
                @if($isPresident || $user->isAdmin())
                @php $enAttente = $commission->membres->where('statut','en_attente'); @endphp
                @if($enAttente->count() > 0)
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#c0392b,#f39c12);"></div>
                    <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                        <strong style="color:#1a3a5c;">
                            <i class="fas fa-clock" style="color:#f39c12;"></i>
                            Demandes en attente ({{ $enAttente->count() }})
                        </strong>
                    </div>
                    @foreach($enAttente as $membre)
                    <div style="padding:12px 20px; border-bottom:1px solid #f5f7fa;
                        display:flex; align-items:center; gap:10px;">
                        <div style="width:34px; height:34px; border-radius:50%;
                            background:linear-gradient(135deg,#f39c12,#f1c40f);
                            display:flex; align-items:center; justify-content:center;
                            color:white; font-size:13px; flex-shrink:0;">
                            {{ strtoupper(substr($membre->adherent->prenom ?? 'A',0,1)) }}
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                {{ $membre->adherent->prenom ?? '—' }} {{ $membre->adherent->nom ?? '' }}
                            </div>
                        </div>
                        <form action="{{ route('commissions.accepterMembre', $membre) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        <form action="{{ route('commissions.refuserMembre', $membre) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- Ajouter membre direct --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                    <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                        <strong style="color:#1a3a5c;">
                            <i class="fas fa-user-plus" style="color:#27ae60;"></i>
                            Ajouter membre
                        </strong>
                    </div>
                    <div style="padding:20px;">
                        <form action="{{ route('commissions.ajouterMembre', $commission) }}" method="POST">
                            @csrf
                            <div style="margin-bottom:12px;">
                                <select name="adherent_id" class="form-control" required>
                                    <option value="">-- Choisir adhérent --</option>
                                    @foreach($adherents as $adherent)
                                        @if(!in_array($adherent->id, $dejaMembre))
                                        <option value="{{ $adherent->id }}">
                                            {{ $adherent->nom }} {{ $adherent->prenom }}
                                        </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success" style="width:100%;">
                                <i class="fas fa-plus"></i> Ajouter
                            </button>
                        </form>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

    {{-- TAB: Annonces --}}
    <div id="content_annonces" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Liste annonces --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-bullhorn" style="color:#8e44ad;"></i>
                        Annonces ({{ $commission->annonces->count() }})
                    </strong>
                </div>
                <div style="max-height:500px; overflow-y:auto;">
                    @forelse($commission->annonces->sortByDesc('created_at') as $annonce)
                    <div style="padding:18px 20px; border-bottom:1px solid #f5f7fa;">
                        <div style="display:flex; align-items:flex-start; gap:10px; margin-bottom:8px;">
                            <div style="width:36px; height:36px; border-radius:10px; flex-shrink:0;
                                background:{{ $annonce->type==='inscription_ouverte' ? 'linear-gradient(135deg,#1a5c2a,#27ae60)' : 'linear-gradient(135deg,#4a1a5c,#8e44ad)' }};
                                display:flex; align-items:center; justify-content:center; font-size:16px;">
                                {{ $annonce->type==='inscription_ouverte' ? '📝' : '📢' }}
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight:700; color:#1a3a5c; font-size:14px;">{{ $annonce->titre }}</div>
                                <div style="font-size:11px; color:#aaa;">
                                    {{ $annonce->auteur->prenom ?? '' }} — {{ $annonce->created_at->format('d/m/Y') }}
                                </div>
                            </div>
                            @if($annonce->type === 'inscription_ouverte')
                                <span class="badge badge-success">Inscription</span>
                            @endif
                        </div>
                        <p style="font-size:13px; color:#555; margin:0; line-height:1.6;">
                            {{ $annonce->contenu }}
                        </p>
                        @if($annonce->date_limite)
                        <div style="margin-top:8px; font-size:11px; color:#f39c12;">
                            <i class="fas fa-clock"></i> Limite: {{ $annonce->date_limite->format('d/m/Y') }}
                        </div>
                        @endif
                    </div>
                    @empty
                    <div style="text-align:center; padding:30px; color:#aaa;">Aucune annonce</div>
                    @endforelse
                </div>
            </div>

            {{-- Publier annonce --}}
            @if($isPresident || $user->isAdmin())
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-plus" style="color:#8e44ad;"></i>
                        Publier une annonce
                    </strong>
                </div>
                <div style="padding:20px;">
                    <form action="{{ route('commissions.annonce', $commission) }}" method="POST">
                        @csrf
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Titre *</label>
                            <input type="text" name="titre" class="form-control" required placeholder="Titre de l'annonce">
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Contenu *</label>
                            <textarea name="contenu" class="form-control" rows="3" required placeholder="Contenu..."></textarea>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                            <div>
                                <label class="field-label">Type</label>
                                <select name="type" class="form-control" onchange="toggleInscription(this)">
                                    <option value="annonce">📢 Annonce</option>
                                    <option value="inscription_ouverte">📝 Inscription ouverte</option>
                                </select>
                            </div>
                            <div id="maxInscritsDiv" style="display:none;">
                                <label class="field-label">Max inscrits</label>
                                <input type="number" name="max_inscrits" class="form-control" min="1" placeholder="Illimité">
                            </div>
                        </div>
                        <div style="margin-bottom:12px;" id="dateLimiteDiv" style="display:none;">
                            <label class="field-label">Date limite</label>
                            <input type="date" name="date_limite" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;
                            background:linear-gradient(135deg,#4a1a5c,#8e44ad); border:none;">
                            <i class="fas fa-paper-plane"></i> Publier
                        </button>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- TAB: Réunions --}}
    <div id="content_reunions" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Liste réunions --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-calendar" style="color:#27ae60;"></i>
                        Réunions ({{ $commission->reunions->count() }})
                    </strong>
                </div>
                <div style="max-height:500px; overflow-y:auto;">
                    @forelse($commission->reunions->sortByDesc('date_reunion') as $reunion)
                    <div style="padding:15px 20px; border-bottom:1px solid #f5f7fa;">
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                            <div style="width:42px; height:42px; border-radius:10px; flex-shrink:0;
                                background:{{ $reunion->statut==='terminee' ? 'linear-gradient(135deg,#1a5c2a,#27ae60)' : ($reunion->statut==='annulee' ? 'linear-gradient(135deg,#922b21,#e74c3c)' : 'linear-gradient(135deg,#c0392b,#f39c12)') }};
                                display:flex; flex-direction:column; align-items:center;
                                justify-content:center; color:white;">
                                <div style="font-size:9px; line-height:1;">{{ strtoupper($reunion->date_reunion->format('M')) }}</div>
                                <div style="font-size:16px; font-weight:800; line-height:1;">{{ $reunion->date_reunion->format('d') }}</div>
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight:700; color:#1a3a5c; font-size:13px;">{{ $reunion->titre }}</div>
                                @if($reunion->lieu)
                                <div style="font-size:11px; color:#aaa;">
                                    <i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i>
                                    {{ $reunion->lieu }}
                                </div>
                                @endif
                            </div>
                            <span class="badge badge-{{ $reunion->statut_badge }}">
                                {{ ucfirst($reunion->statut) }}
                            </span>
                        </div>
                        @if($reunion->ordre_du_jour)
                        <div style="font-size:12px; color:#666; margin-bottom:6px;">
                            <strong>Ordre du jour:</strong> {{ $reunion->ordre_du_jour }}
                        </div>
                        @endif
                        @if($reunion->compte_rendu)
                        <div style="font-size:12px; color:#27ae60;">
                            <i class="fas fa-file-alt"></i> Compte-rendu disponible
                        </div>
                        @elseif(($isPresident || $user->isAdmin()) && $reunion->statut === 'planifiee')
                        <button onclick="showCompteRendu({{ $reunion->id }})"
                            style="margin-top:5px; font-size:11px; color:#2e75b6;
                            background:none; border:none; cursor:pointer; font-weight:600;">
                            + Ajouter compte-rendu
                        </button>
                        <div id="cr_{{ $reunion->id }}" style="display:none; margin-top:8px;">
                            <form action="{{ route('commissions.compteRendu', $reunion) }}" method="POST">
                                @csrf
                                <textarea name="compte_rendu" class="form-control" rows="2"
                                    placeholder="Compte-rendu..." style="margin-bottom:6px;"></textarea>
                                <button type="submit" class="btn btn-success btn-sm">Enregistrer</button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div style="text-align:center; padding:30px; color:#aaa;">Aucune réunion</div>
                    @endforelse
                </div>
            </div>

            {{-- Planifier réunion --}}
            @if($isPresident || $user->isAdmin())
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-plus" style="color:#27ae60;"></i>
                        Planifier une réunion
                    </strong>
                </div>
                <div style="padding:20px;">
                    <form action="{{ route('commissions.reunion', $commission) }}" method="POST">
                        @csrf
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Titre *</label>
                            <input type="text" name="titre" class="form-control" required placeholder="Ex: Réunion mensuelle">
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                            <div>
                                <label class="field-label">Date *</label>
                                <input type="date" name="date_reunion" class="form-control" required>
                            </div>
                            <div>
                                <label class="field-label">Heure</label>
                                <input type="time" name="heure" class="form-control">
                            </div>
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Lieu</label>
                            <input type="text" name="lieu" class="form-control" placeholder="Ex: Salle de réunion">
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Ordre du jour</label>
                            <textarea name="ordre_du_jour" class="form-control" rows="2" placeholder="Points à aborder..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success" style="width:100%;">
                            <i class="fas fa-calendar-plus"></i> Planifier
                        </button>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- TAB: Votes --}}
    <div id="content_votes" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Liste votes --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-vote-yea" style="color:#2e75b6;"></i>
                        Votes ({{ $commission->votes->count() }})
                    </strong>
                </div>
                <div style="max-height:500px; overflow-y:auto;">
                    @forelse($commission->votes->sortByDesc('created_at') as $vote)
                    <div style="padding:18px 20px; border-bottom:1px solid #f5f7fa;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                            <div style="font-weight:700; color:#1a3a5c; font-size:14px;">{{ $vote->question }}</div>
                            <span class="badge {{ $vote->statut==='ouvert' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($vote->statut) }}
                            </span>
                        </div>

                        @php $resultats = $vote->resultats; $total = array_sum($resultats); @endphp

                        {{-- Résultats --}}
                        @foreach($vote->options as $option)
                        @php $count = $resultats[$option] ?? 0; $pct = $total > 0 ? round($count/$total*100) : 0; @endphp
                        <div style="margin-bottom:8px;">
                            <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:3px;">
                                <span style="color:#555; font-weight:600;">{{ $option }}</span>
                                <span style="color:#888;">{{ $count }} ({{ $pct }}%)</span>
                            </div>
                            <div style="height:6px; background:#f0f4f8; border-radius:10px; overflow:hidden;">
                                <div style="height:100%; width:{{ $pct }}%; background:linear-gradient(90deg,#1a3a5c,#2e75b6); border-radius:10px; transition:width 0.8s ease;"></div>
                            </div>
                        </div>
                        @endforeach

                        {{-- Voter --}}
                        @if($vote->statut === 'ouvert' && ($isMembre || $isPresident) && !$vote->aVote($user->id))
                        <form action="{{ route('commissions.voter', $vote) }}" method="POST"
                            style="margin-top:10px; display:flex; gap:5px; flex-wrap:wrap;">
                            @csrf
                            @foreach($vote->options as $option)
                            <button type="submit" name="choix" value="{{ $option }}"
                                class="btn btn-info btn-sm">
                                {{ $option }}
                            </button>
                            @endforeach
                        </form>
                        @elseif($vote->aVote($user->id))
                        <div style="margin-top:8px; font-size:12px; color:#27ae60;">
                            ✅ Vous avez voté
                        </div>
                        @endif
                    </div>
                    @empty
                    <div style="text-align:center; padding:30px; color:#aaa;">Aucun vote</div>
                    @endforelse
                </div>
            </div>

            {{-- Créer vote --}}
            @if($isPresident || $user->isAdmin())
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-plus" style="color:#2e75b6;"></i>
                        Créer un vote
                    </strong>
                </div>
                <div style="padding:20px;">
                    <form action="{{ route('commissions.vote', $commission) }}" method="POST">
                        @csrf
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Question *</label>
                            <input type="text" name="question" class="form-control" required
                                placeholder="Ex: Approuvez-vous ce projet?">
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Options (min. 2)</label>
                            <div id="optionsContainer">
                                <input type="text" name="options[]" class="form-control"
                                    style="margin-bottom:8px;" placeholder="Option 1" value="Oui">
                                <input type="text" name="options[]" class="form-control"
                                    style="margin-bottom:8px;" placeholder="Option 2" value="Non">
                                <input type="text" name="options[]" class="form-control"
                                    style="margin-bottom:8px;" placeholder="Option 3" value="Abstention">
                            </div>
                            <button type="button" onclick="addOption()"
                                style="font-size:12px; color:#2e75b6; background:none; border:none;
                                cursor:pointer; font-weight:600;">
                                + Ajouter option
                            </button>
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Date de fin</label>
                            <input type="date" name="date_fin" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6); border:none;">
                            <i class="fas fa-vote-yea"></i> Créer le vote
                        </button>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>

    <x-slot name="styles">
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #e8edf2; border-radius: 10px;
            font-size: 13px; color: #333; outline: none;
            transition: all 0.3s; background: #fafbfd;
        }
        .form-control:focus {
            border-color: #2e75b6;
            box-shadow: 0 0 0 3px rgba(46,117,182,0.1);
            background: white;
        }
        .field-label {
            display: block; font-size: 11px; font-weight: 700;
            color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;
        }
    </x-slot>

    <x-slot name="scripts">
        <script>
        function showTab(tab) {
            ['membres','annonces','reunions','votes'].forEach(t => {
                document.getElementById('content_' + t).style.display = 'none';
                const btn = document.getElementById('tab_' + t);
                btn.style.background = 'transparent';
                btn.style.color = '#888';
            });
            document.getElementById('content_' + tab).style.display = 'block';
            const activeBtn = document.getElementById('tab_' + tab);
            activeBtn.style.background = 'linear-gradient(135deg,#1a3a5c,#2e75b6)';
            activeBtn.style.color = 'white';
        }

        function toggleInscription(select) {
            const show = select.value === 'inscription_ouverte';
            document.getElementById('maxInscritsDiv').style.display = show ? 'block' : 'none';
            document.getElementById('dateLimiteDiv').style.display = show ? 'block' : 'none';
        }

        function showCompteRendu(id) {
            document.getElementById('cr_' + id).style.display = 'block';
        }

        function addOption() {
            const container = document.getElementById('optionsContainer');
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.className = 'form-control';
            input.style.marginBottom = '8px';
            input.placeholder = 'Nouvelle option';
            container.appendChild(input);
        }
        </script>
    </x-slot>

</x-app-layout>
