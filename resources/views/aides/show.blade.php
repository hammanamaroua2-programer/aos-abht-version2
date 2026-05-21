<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-gift" style="color:#7ab8f5;"></i> {{ $aide->titre }}
    </x-slot>
    <x-slot name="subtitle">{{ $aide->type_label }}</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('aides.index') }}" class="btn btn-sm"
            style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        @if(Auth::guard('adherent')->user()->isAdmin() || Auth::guard('adherent')->user()->isComptable())
        <a href="{{ route('aides.edit', $aide) }}" class="btn btn-sm"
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
        $emojis = ['entree_scolaire'=>'🎒','hajj'=>'🕌','naissance'=>'👶',
            'mariage'=>'💍','deces'=>'🖤','panier_ramadan'=>'🌙',
            'estivage'=>'🏖️','pret'=>'💰','autre'=>'📋'];
    @endphp

    {{-- Entête --}}
    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
        border-radius:20px; padding:30px; margin-bottom:25px;
        box-shadow:0 8px 30px rgba(46,117,182,0.3); position:relative; overflow:hidden;">
        <div style="position:absolute; top:-50px; right:-50px; width:200px; height:200px;
            background:rgba(255,255,255,0.03); border-radius:50%;"></div>

        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            {{-- Icône --}}
            <div style="width:80px; height:80px; border-radius:16px; overflow:hidden; flex-shrink:0;
                border:2px solid rgba(255,255,255,0.2); box-shadow:0 4px 15px rgba(0,0,0,0.2);">
                @if($aide->photo)
                    <img src="{{ asset('photos/aides/' . $aide->photo) }}"
                        style="width:100%; height:100%; object-fit:cover;">
                @else
                    <div style="width:100%; height:100%; background:rgba(255,255,255,0.15);
                        display:flex; align-items:center; justify-content:center; font-size:36px;">
                        {{ $emojis[$aide->type] ?? '📋' }}
                    </div>
                @endif
            </div>

            <div style="flex:1;">
                <h2 style="color:white; font-size:24px; font-weight:800; margin-bottom:6px;">
                    {{ $aide->titre }}
                </h2>
                <div style="display:flex; gap:12px; flex-wrap:wrap; font-size:13px; color:rgba(255,255,255,0.7);">
                    <span><i class="fas fa-tag" style="color:#7ab8f5;"></i> {{ $aide->type_label }}</span>
                    @if($aide->date_limite)
                    <span><i class="fas fa-calendar" style="color:#f39c12;"></i> Limite: {{ $aide->date_limite->format('d/m/Y') }}</span>
                    @endif
                    @if($aide->max_beneficiaires)
                    <span><i class="fas fa-users" style="color:#2ecc71;"></i> Max: {{ $aide->max_beneficiaires }}</span>
                    @endif
                </div>
            </div>

            <div style="text-align:right; flex-shrink:0;">
                @if($aide->statut === 'ouvert')
                    <span style="background:rgba(39,174,96,0.2); color:#2ecc71; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;
                        border:1px solid rgba(39,174,96,0.3);">🟢 Ouvert</span>
                @else
                    <span style="background:rgba(231,76,60,0.2); color:#e74c3c; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;">🔒 Fermé</span>
                @endif
                <div style="margin-top:10px; font-size:28px; font-weight:800; color:white;">
                    {{ number_format($aide->montant_fixe, 0) }} DH
                </div>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

        {{-- Contenu --}}
        <div style="display:flex; flex-direction:column; gap:25px;">

            {{-- Description --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <i class="fas fa-info-circle" style="color:#2e75b6; font-size:18px;"></i>
                    <strong style="color:#1a3a5c;">Description</strong>
                </div>
                <div style="padding:20px;">
                    <p style="color:#555; line-height:1.7; margin-bottom:15px;">
                        {{ $aide->description ?? 'Aucune description.' }}
                    </p>

                    {{-- Illustration --}}
                    @if($aide->photo)
                    <img src="{{ asset('photos/aides/' . $aide->photo) }}"
                        style="width:100%; border-radius:12px; object-fit:cover; max-height:250px;
                        box-shadow:0 4px 15px rgba(0,0,0,0.1); margin-bottom:15px;">
                    @endif

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div style="padding:12px; background:#f8faff; border-radius:10px; text-align:center;">
                            <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">Montant</div>
                            <div style="font-size:22px; font-weight:800; color:#27ae60;">{{ number_format($aide->montant_fixe,0) }} DH</div>
                        </div>
                        <div style="padding:12px; background:#f8faff; border-radius:10px; text-align:center;">
                            <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">Bénéficiaires</div>
                            <div style="font-size:22px; font-weight:800; color:#2e75b6;">
                                {{ $aide->beneficiaires->where('statut','approuve')->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            @if(!$user->isAdmin() && !$user->isComptable())
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                <div style="padding:20px;">
                    @php
                        $monStatut = $aide->beneficiaires->where('adherent_id', $user->id)->first();
                        $modes = explode(',', $aide->modes ?? $aide->mode);
                    @endphp

                    @if($monStatut)
                        @if($monStatut->statut === 'approuve')
                            @if($aide->type === 'estivage' && !$monStatut->choix_fait)
                                {{-- Choix --}}
                                <div style="padding:15px; background:linear-gradient(135deg,#eafaf1,#f0fdf6);
                                    border-radius:12px; border:1.5px solid #a8e6c0;">
                                    <div style="font-size:14px; font-weight:800; color:#16a085; margin-bottom:4px;
                                        display:flex; align-items:center; gap:8px;">
                                        🏖️ Aide Estivage Acceptée
                                    </div>
                                    <div style="font-size:12px; color:#888; margin-bottom:14px;">
                                        Montant: <strong style="color:#27ae60;">{{ number_format($monStatut->montant_accorde,0) }} DH</strong>
                                        — Faites votre choix ci-dessous
                                    </div>
                                    <form action="{{ route('aides.estivageChoix', $monStatut) }}" method="POST">
                                        @csrf
                                        <div style="margin-bottom:10px;">
                                            <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                                                letter-spacing:1px; display:block; margin-bottom:6px;">Type d'aide</label>
                                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                                <label id="label_cheque_m{{ $monStatut->id }}"
                                                    style="border:2px solid #27ae60; background:linear-gradient(135deg,#edfaf1,#f8fffb);
                                                    border-radius:10px; padding:12px; cursor:pointer; text-align:center;
                                                    font-size:13px; font-weight:700; transition:all 0.3s;"
                                                    onclick="toggleEstivage('m{{ $monStatut->id }}', 'cheque')">
                                                    <input type="radio" name="estivage_type" value="cheque" checked style="display:none;">
                                                    🏦 Chèque
                                                </label>
                                                <label id="label_appartement_m{{ $monStatut->id }}"
                                                    style="border:2px solid #e8edf2; border-radius:10px; padding:12px;
                                                    cursor:pointer; text-align:center; font-size:13px; font-weight:700;
                                                    transition:all 0.3s;"
                                                    onclick="toggleEstivage('m{{ $monStatut->id }}', 'appartement')">
                                                    <input type="radio" name="estivage_type" value="appartement" style="display:none;">
                                                    🏠 Appartement
                                                </label>
                                            </div>
                                        </div>
                                        @php
                                            try { $villesEst = \App\Models\Parametre::getJson('villes_estivage', []); } catch(\Exception $e){ $villesEst = []; }
                                            try { $moisEst = \App\Models\Parametre::getJson('mois_estivage', []); } catch(\Exception $e){ $moisEst = []; }
                                        @endphp
                                        <div id="appart_m{{ $monStatut->id }}" style="display:none; margin-bottom:10px;">
                                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                                <div>
                                                    <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                                                        letter-spacing:1px; display:block; margin-bottom:4px;">Ville</label>
                                                    <select name="estivage_ville" class="form-control"
                                                        style="width:100%; padding:8px 12px; border:1.5px solid #e8edf2;
                                                        border-radius:8px; font-size:13px; outline:none;">
                                                        <option value="">-- Choisir une ville --</option>
                                                        @foreach($villesEst as $v)
                                                        <option value="{{ $v['nom'] }}">{{ $v['nom'] }} — {{ $v['montant'] }} DH</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                                                        letter-spacing:1px; display:block; margin-bottom:4px;">Mois</label>
                                                    <select name="estivage_mois" class="form-control"
                                                        style="width:100%; padding:8px 12px; border:1.5px solid #e8edf2;
                                                        border-radius:8px; font-size:13px; outline:none;">
                                                        <option value="">-- Choisir un mois --</option>
                                                        @foreach($moisEst as $m)
                                                        <option value="{{ $m }}">{{ $m }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" style="width:100%; padding:10px; border:none;
                                            border-radius:10px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                                            color:white; font-size:13px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                                            onmouseover="this.style.transform='translateY(-2px)'"
                                            onmouseout="this.style.transform='translateY(0)'">
                                            <i class="fas fa-check"></i> Confirmer le choix
                                        </button>
                                    </form>
                                </div>
                            @elseif($aide->type === 'estivage' && $monStatut->choix_fait)
                                {{-- Validé --}}
                                <div style="text-align:center; padding:15px; background:#edfaf1; border-radius:12px;">
                                    <div style="font-size:30px; margin-bottom:5px;">✅</div>
                                    <div style="font-weight:700; color:#27ae60;">Aide Estivage Acceptée</div>
                                    <div style="font-size:14px; color:#888; margin-top:5px;">
                                        Montant: <strong>{{ number_format($monStatut->montant_accorde,0) }} DH</strong>
                                    </div>
                                    <div style="margin-top:8px; padding:8px 14px; background:white;
                                        border-radius:8px; font-size:12px; color:#16a085; font-weight:600;
                                        display:inline-flex; align-items:center; gap:6px;">
                                        {{ $monStatut->estivage_type === 'appartement'
                                            ? '🏠 Appartement — '.$monStatut->estivage_ville.' — '.$monStatut->estivage_mois
                                            : '🏦 Chèque' }}
                                    </div>
                                </div>
                            @else
                                {{-- Accordé --}}
                                <div style="text-align:center; padding:15px; background:#edfaf1; border-radius:12px;">
                                    <div style="font-size:30px; margin-bottom:5px;">✅</div>
                                    <div style="font-weight:700; color:#27ae60;">Vous bénéficiez de cette aide!</div>
                                    <div style="font-size:14px; color:#888; margin-top:5px;">
                                        Montant: <strong>{{ number_format($monStatut->montant_accorde,0) }} DH</strong>
                                    </div>
                                </div>
                            @endif
                        @elseif($monStatut->statut === 'en_attente')
                            <div style="text-align:center; padding:15px; background:#fef9ee; border-radius:12px;">
                                <div style="font-size:30px; margin-bottom:5px;">⏳</div>
                                <div style="font-weight:700; color:#f39c12;">Demande en attente</div>
                            </div>
                        @else
                            <div style="text-align:center; padding:15px; background:#fdf0ee; border-radius:12px;">
                                <div style="font-size:30px; margin-bottom:5px;">❌</div>
                                <div style="font-weight:700; color:#e74c3c;">Demande refusée</div>
                            </div>
                        @endif
                    @elseif($aide->statut === 'ouvert' && in_array('annonce', $modes))
                        <form action="{{ route('aides.demander', $aide) }}" method="POST">
                            @csrf
                            <button type="submit" style="width:100%; padding:16px; border:none;
                                border-radius:12px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                                color:white; font-size:15px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                                onmouseover="this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.transform='translateY(0)'">
                                <i class="fas fa-hand-holding-heart"></i> Demander cette aide
                            </button>
                        </form>
                    @else
                        <div style="text-align:center; padding:15px; background:#fef9ee;
                            border-radius:12px; color:#f39c12; font-weight:600;">
                            <i class="fas fa-exclamation-triangle"></i> Non disponible
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>

        {{-- Liste --}}
        @if($user->isAdmin() || $user->isComptable())
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; justify-content:space-between;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-users" style="color:#8e44ad;"></i>
                    Bénéficiaires ({{ $aide->beneficiaires->count() }})
                </strong>
            </div>

            {{-- Filtres --}}
            <div style="display:flex; border-bottom:1px solid #f0f4f8;">
                @foreach(['en_attente'=>['label'=>'En attente','color'=>'#f39c12'],
                          'approuve'=>['label'=>'Approuvés','color'=>'#27ae60'],
                          'refuse'=>['label'=>'Refusés','color'=>'#e74c3c']] as $statut => $info)
                @php $count = $aide->beneficiaires->where('statut',$statut)->count(); @endphp
                <button onclick="filterBen('{{ $statut }}')" id="btnBen_{{ $statut }}"
                    style="flex:1; padding:10px; border:none; background:{{ $statut==='en_attente'?'#fef9ee':'white' }};
                    color:{{ $info['color'] }}; font-size:12px; font-weight:600; cursor:pointer;
                    border-bottom:2px solid {{ $statut==='en_attente' ? $info['color'] : 'transparent' }};
                    transition:all 0.3s;">
                    {{ $info['label'] }} ({{ $count }})
                </button>
                @endforeach
            </div>

            <div style="max-height:400px; overflow-y:auto;">
                @forelse($aide->beneficiaires as $ben)
                <div class="ben-item ben-{{ $ben->statut }}"
                    style="padding:12px 20px; border-bottom:1px solid #f5f7fa;
                    {{ $ben->statut !== 'en_attente' ? 'display:none;' : '' }}"
                    onmouseover="this.style.background='#f8faff'"
                    onmouseout="this.style.background='white'">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:36px; height:36px; border-radius:50%; flex-shrink:0;
                            background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            display:flex; align-items:center; justify-content:center;
                            color:white; font-size:13px; font-weight:700;">
                            {{ strtoupper(substr($ben->adherent->prenom ?? 'A',0,1)) }}
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                {{ $ben->adherent->prenom ?? '—' }} {{ $ben->adherent->nom ?? '' }}
                            </div>
                            <div style="font-size:11px; color:#aaa;">
                                {{ $ben->adherent->matricule ?? '' }}
                                @if($ben->numero_cheque)
                                    • Chèque: {{ $ben->numero_cheque }}
                                @endif
                            </div>
                        </div>
                        <div style="font-weight:800; color:#27ae60; font-size:13px;">
                            {{ number_format($ben->montant_accorde,0) }} DH
                        </div>
                    </div>

                    @if($ben->statut === 'en_attente')
                    <div style="display:flex; gap:6px; margin-top:8px; padding-left:46px;">
                        <form action="{{ route('aides.approuver', $ben) }}" method="POST" style="flex:1;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" style="width:100%;">
                                <i class="fas fa-check"></i> Approuver
                            </button>
                        </form>
                        <form action="{{ route('aides.refuser', $ben) }}" method="POST" style="flex:1;">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">
                                <i class="fas fa-times"></i> Refuser
                            </button>
                        </form>
                    </div>
                    @endif
                    {{-- Estivage --}}
@if($ben->statut === 'approuve' && $aide->type === 'estivage' && !$ben->choix_fait)
<div style="margin-top:10px; padding:16px; background:linear-gradient(135deg,#eafaf1,#f0fdf6);
    border-radius:12px; border:1.5px solid #a8e6c0;">
    <div style="font-size:13px; font-weight:800; color:#16a085; margin-bottom:12px;
        display:flex; align-items:center; gap:8px;">
        🏖️ Aide Estivage Acceptée — Faites votre choix
    </div>
    <form action="{{ route('aides.estivageChoix', $ben) }}" method="POST">
        @csrf
        <div style="margin-bottom:10px;">
            <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                letter-spacing:1px; display:block; margin-bottom:6px;">Type d'aide</label>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <label id="label_cheque_{{ $ben->id }}"
                    style="border:2px solid #27ae60; background:linear-gradient(135deg,#edfaf1,#f8fffb);
                    border-radius:10px; padding:12px; cursor:pointer; text-align:center;
                    font-size:13px; font-weight:700; transition:all 0.3s;"
                    onclick="toggleEstivage({{ $ben->id }}, 'cheque')">
                    <input type="radio" name="estivage_type" value="cheque" checked style="display:none;">
                    🏦 Chèque
                </label>
                <label id="label_appartement_{{ $ben->id }}"
                    style="border:2px solid #e8edf2; border-radius:10px; padding:12px;
                    cursor:pointer; text-align:center; font-size:13px; font-weight:700;
                    transition:all 0.3s;"
                    onclick="toggleEstivage({{ $ben->id }}, 'appartement')">
                    <input type="radio" name="estivage_type" value="appartement" style="display:none;">
                    🏠 Appartement
                </label>
            </div>
        </div>
        @php
            try { $villesEst = \App\Models\Parametre::getJson('villes_estivage', []); } catch(\Exception $e){ $villesEst = []; }
            try { $moisEst = \App\Models\Parametre::getJson('mois_estivage', []); } catch(\Exception $e){ $moisEst = []; }
        @endphp
        <div id="appart_{{ $ben->id }}" style="display:none; margin-bottom:10px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div>
                    <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                        letter-spacing:1px; display:block; margin-bottom:4px;">Ville</label>
                    <select name="estivage_ville" class="form-control"
                        style="width:100%; padding:8px 12px; border:1.5px solid #e8edf2;
                        border-radius:8px; font-size:13px; outline:none;">
                        <option value="">-- Choisir une ville --</option>
                        @foreach($villesEst as $v)
                        <option value="{{ $v['nom'] }}">{{ $v['nom'] }} — {{ $v['montant'] }} DH</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                        letter-spacing:1px; display:block; margin-bottom:4px;">Mois</label>
                    <select name="estivage_mois" class="form-control"
                        style="width:100%; padding:8px 12px; border:1.5px solid #e8edf2;
                        border-radius:8px; font-size:13px; outline:none;">
                        <option value="">-- Choisir un mois --</option>
                        @foreach($moisEst as $m)
                        <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <button type="submit" style="width:100%; padding:10px; border:none;
            border-radius:10px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
            color:white; font-size:13px; font-weight:700; cursor:pointer; transition:all 0.3s;"
            onmouseover="this.style.transform='translateY(-2px)'"
            onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-check"></i> Confirmer le choix
        </button>
    </form>
</div>
@elseif($ben->statut === 'approuve' && $aide->type === 'estivage' && $ben->choix_fait)
<div style="margin-top:8px; padding:10px 14px; background:#edfaf1;
    border-radius:8px; font-size:12px; color:#16a085; font-weight:600;
    display:flex; align-items:center; gap:8px;">
    ✅ Choix confirmé:
    {{ $ben->estivage_type === 'appartement'
        ? '🏠 Appartement — '.$ben->estivage_ville.' — '.$ben->estivage_mois
        : '🏦 Chèque' }}
</div>
@endif
                </div>
                @empty
                <div style="text-align:center; padding:30px; color:#aaa;">Aucun bénéficiaire</div>
                @endforelse
            </div>
        </div>
        @endif

    </div>

    <x-slot name="scripts">
        <script>
        function filterBen(statut) {
            document.querySelectorAll('.ben-item').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.ben-' + statut).forEach(el => el.style.display = 'block');

            const colors = {en_attente:'#f39c12', approuve:'#27ae60', refuse:'#e74c3c'};
            const bgs = {en_attente:'#fef9ee', approuve:'#edfaf1', refuse:'#fdf0ee'};

            ['en_attente','approuve','refuse'].forEach(s => {
                const btn = document.getElementById('btnBen_' + s);
                btn.style.borderBottomColor = s === statut ? colors[s] : 'transparent';
                btn.style.background = s === statut ? bgs[s] : 'white';
            });
        }

        function toggleEstivage(benId, type) {
            const appart = document.getElementById('appart_' + benId);
            const labelCheque = document.getElementById('label_cheque_' + benId);
            const labelAppart = document.getElementById('label_appartement_' + benId);

            if (type === 'appartement') {
                appart.style.display = 'block';
                labelAppart.style.borderColor = '#27ae60';
                labelAppart.style.background = 'linear-gradient(135deg,#edfaf1,#f8fffb)';
                labelCheque.style.borderColor = '#e8edf2';
                labelCheque.style.background = 'white';
            } else {
                appart.style.display = 'none';
                labelCheque.style.borderColor = '#27ae60';
                labelCheque.style.background = 'linear-gradient(135deg,#edfaf1,#f8fffb)';
                labelAppart.style.borderColor = '#e8edf2';
                labelAppart.style.background = 'white';
            }

            labelCheque.querySelector('input').checked = (type === 'cheque');
            labelAppart.querySelector('input').checked = (type === 'appartement');
        }
        </script>
    </x-slot>

</x-app-layout>
