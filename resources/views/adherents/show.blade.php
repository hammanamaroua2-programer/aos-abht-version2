<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-user" style="color:#7ab8f5;"></i> Fiche Adhérent
    </x-slot>
    <x-slot name="subtitle">{{ $adherent->prenom }} {{ $adherent->nom }}</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('adherents.index') }}" class="btn btn-sm"
            style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        <a href="{{ route('adherents.edit', $adherent) }}" class="btn btn-sm"
            style="background:rgba(243,156,18,0.2); color:#f39c12; border:1px solid rgba(243,156,18,0.3);">
            <i class="fas fa-edit"></i> Modifier
        </a>
    </x-slot>

    {{-- Header --}}
    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
        border-radius:20px; padding:30px; margin-bottom:25px;
        box-shadow:0 8px 30px rgba(46,117,182,0.3); position:relative; overflow:hidden;">
        <div style="position:absolute; top:-50px; right:-50px; width:200px; height:200px;
            background:rgba(255,255,255,0.03); border-radius:50%;"></div>
        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            <div style="width:80px; height:80px; background:rgba(255,255,255,0.15);
                border:2px solid rgba(255,255,255,0.2); border-radius:50%;
                display:flex; align-items:center; justify-content:center;
                font-size:32px; font-weight:800; color:white; flex-shrink:0;">
                {{ strtoupper(substr($adherent->prenom,0,1)) }}
            </div>
            <div style="flex:1;">
                <h2 style="color:white; font-size:24px; font-weight:800; margin-bottom:6px;">
                    {{ $adherent->prenom }} {{ $adherent->nom }}
                </h2>
                <div style="display:flex; gap:12px; flex-wrap:wrap; font-size:13px; color:rgba(255,255,255,0.7);">
                    <span><i class="fas fa-envelope" style="color:#7ab8f5;"></i> {{ $adherent->email }}</span>
                    <span><i class="fas fa-id-card" style="color:#7ab8f5;"></i> {{ $adherent->cin }}</span>
                    <span><i class="fas fa-hashtag" style="color:#7ab8f5;"></i> {{ $adherent->matricule }}</span>
                </div>
            </div>
            <div style="text-align:right; flex-shrink:0;">
                @if($adherent->statut === 'actif')
                    <span style="background:rgba(39,174,96,0.2); color:#2ecc71; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;
                        border:1px solid rgba(39,174,96,0.3);">✅ Actif</span>
                @elseif($adherent->statut === 'en_attente')
                    <span style="background:rgba(243,156,18,0.2); color:#f39c12; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;
                        border:1px solid rgba(243,156,18,0.3);">⏳ En attente</span>
                @else
                    <span style="background:rgba(231,76,60,0.2); color:#e74c3c; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;">❌ Inactif</span>
                @endif
                <div style="margin-top:10px; font-size:22px; font-weight:800; color:white;">
                    {{ $adherent->montant_cotisation }} DH
                    <div style="font-size:12px; color:rgba(255,255,255,0.5); font-weight:400;">Cotisation</div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

        {{-- Infos Personnelles --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; gap:10px;">
                <i class="fas fa-user" style="color:#2e75b6; font-size:18px;"></i>
                <strong style="color:#1a3a5c;">Informations Personnelles</strong>
            </div>
            <div style="padding:20px;">
                @foreach([
    ['icon'=>'fas fa-user','label'=>'Nom complet','value'=>$adherent->prenom.' '.$adherent->nom],
    ['icon'=>'fas fa-id-card','label'=>'CIN','value'=>$adherent->cin],
    ['icon'=>'fas fa-envelope','label'=>'Email personnel','value'=>$adherent->email_personnelle ?? '—'],
    ['icon'=>'fas fa-phone','label'=>'Téléphone','value'=>$adherent->telephone ?? '—'],
    ['icon'=>'fas fa-map-marker-alt','label'=>'Adresse','value'=>$adherent->adresse ?? '—'],
] as $info)
                <div style="display:flex; align-items:center; gap:12px; padding:12px 0;
                    border-bottom:1px solid #f5f7fa;">
                    <div style="width:36px; height:36px; border-radius:10px; background:#eef4fd;
                        display:flex; align-items:center; justify-content:center;
                        color:#2e75b6; font-size:14px; flex-shrink:0;">
                        <i class="{{ $info['icon'] }}"></i>
                    </div>
                    <div>
                        <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">
                            {{ $info['label'] }}
                        </div>
                        <div style="font-size:14px; font-weight:600; color:#1a3a5c;">
                            {{ $info['value'] }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Infos Professionnelles --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; gap:10px;">
                <i class="fas fa-briefcase" style="color:#27ae60; font-size:18px;"></i>
                <strong style="color:#1a3a5c;">Informations Professionnelles</strong>
            </div>
            <div style="padding:20px;">
                @foreach([
                    ['icon'=>'fas fa-hashtag','label'=>'Matricule','value'=>$adherent->matricule],
                    ['icon'=>'fas fa-user-tie','label'=>'Grade','value'=>$adherent->grade],
                    ['icon'=>'fas fa-layer-group','label'=>'Échelle','value'=>$adherent->echelle],
                    ['icon'=>'fas fa-users','label'=>'Type','value'=>ucfirst($adherent->type)],
                    ['icon'=>'fas fa-shield-alt','label'=>'Rôle','value'=>ucfirst($adherent->role)],
                    ['icon'=>'fas fa-calendar','label'=>'Date adhésion','value'=>$adherent->date_adhesion ? $adherent->date_adhesion->format('d/m/Y') : '—'],
                ] as $info)
                <div style="display:flex; align-items:center; gap:12px; padding:10px 0;
                    border-bottom:1px solid #f5f7fa;">
                    <div style="width:34px; height:34px; border-radius:10px; background:#edfaf1;
                        display:flex; align-items:center; justify-content:center;
                        color:#27ae60; font-size:13px; flex-shrink:0;">
                        <i class="{{ $info['icon'] }}"></i>
                    </div>
                    <div>
                        <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">
                            {{ $info['label'] }}
                        </div>
                        <div style="font-size:13px; font-weight:600; color:#1a3a5c;">
                            {{ $info['value'] }}
                        </div>
                    </div>
                </div>
                @endforeach

                {{-- Cotisation --}}
                <div style="margin-top:15px; padding:14px; background:linear-gradient(135deg,#edfaf1,#f8fffb);
                    border-radius:12px; border:1px solid #a8e6c0; text-align:center;">
                    <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:1px;">
                        Cotisation calculée
                    </div>
                    <div style="font-size:28px; font-weight:800; color:#27ae60;">
                        {{ $adherent->montant_cotisation }} DH
                    </div>
                </div>

                {{-- Confirmer paiement --}}
                @if(!$adherent->paiement_confirme)
                <form action="{{ route('adherents.confirmerPaiement', $adherent) }}"
                    method="POST" style="margin-top:12px;">
                    @csrf
                    <button type="submit" class="btn btn-success" style="width:100%;">
                        <i class="fas fa-check"></i> Confirmer le paiement
                    </button>
                </form>
                @else
                <div style="margin-top:12px; padding:10px; background:#edfaf1;
                    border-radius:10px; text-align:center; color:#27ae60; font-weight:600; font-size:13px;">
                    ✅ Paiement confirmé
                </div>
                @endif
            </div>
        </div>

    </div>

</x-app-layout>
