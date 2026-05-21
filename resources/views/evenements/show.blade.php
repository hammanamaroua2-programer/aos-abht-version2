<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-calendar-alt" style="color:#7ab8f5;"></i> {{ $evenement->titre }}
    </x-slot>
    <x-slot name="subtitle">Détails de l'événement</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('evenements.index') }}" class="btn btn-sm"
            style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        @if(Auth::guard('adherent')->user()->isAdmin())
        <a href="{{ route('evenements.edit', $evenement) }}" class="btn btn-sm"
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

    {{-- Header --}}
    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
        border-radius:20px; padding:30px; margin-bottom:25px;
        box-shadow:0 8px 30px rgba(46,117,182,0.3); position:relative; overflow:hidden;">
        <div style="position:absolute; top:-50px; right:-50px; width:200px; height:200px;
            background:rgba(255,255,255,0.03); border-radius:50%;"></div>
        <div style="position:absolute; bottom:-60px; left:100px; width:180px; height:180px;
            background:rgba(255,255,255,0.02); border-radius:50%;"></div>

        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            <div style="width:70px; height:70px; background:rgba(255,255,255,0.1);
                border:2px solid rgba(255,255,255,0.2); border-radius:16px;
                display:flex; align-items:center; justify-content:center; font-size:30px;
                flex-shrink:0;">
                📅
            </div>
            <div style="flex:1;">
                <h2 style="color:white; font-size:24px; font-weight:800; margin-bottom:8px;">
                    {{ $evenement->titre }}
                </h2>
                <div style="display:flex; gap:15px; flex-wrap:wrap; font-size:13px; color:rgba(255,255,255,0.7);">
                    <span><i class="fas fa-calendar" style="color:#7ab8f5;"></i> {{ $evenement->date_evenement->format('d/m/Y') }}</span>
                    @if($evenement->heure_debut)
                    <span><i class="fas fa-clock" style="color:#f39c12;"></i> {{ $evenement->heure_debut }}@if($evenement->heure_fin) → {{ $evenement->heure_fin }}@endif</span>
                    @endif
                    @if($evenement->lieu)
                    <span><i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i> {{ $evenement->lieu }}</span>
                    @endif
                </div>
            </div>
            <div style="text-align:right; flex-shrink:0;">
                @if($evenement->statut === 'ouvert')
                    <span style="background:rgba(39,174,96,0.2); color:#2ecc71; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;
                        border:1px solid rgba(39,174,96,0.3);">🟢 Ouvert</span>
                @elseif($evenement->statut === 'ferme')
                    <span style="background:rgba(231,76,60,0.2); color:#e74c3c; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;
                        border:1px solid rgba(231,76,60,0.3);">🔒 Fermé</span>
                @else
                    <span style="background:rgba(136,136,136,0.2); color:#aaa; padding:6px 16px;
                        border-radius:20px; font-size:13px; font-weight:700;">❌ Annulé</span>
                @endif
                <div style="margin-top:10px; font-size:22px; font-weight:800; color:white;">
                    {{ $evenement->places_restantes }}
                    <span style="font-size:13px; color:rgba(255,255,255,0.5);">/ {{ $evenement->places_total }} places</span>
                </div>
            </div>
        </div>

        {{-- Progress bar --}}
        @php $pct = $evenement->places_total > 0 ? (($evenement->places_total - $evenement->places_restantes) / $evenement->places_total * 100) : 0; @endphp
        <div style="margin-top:20px; position:relative; z-index:1;">
            <div style="display:flex; justify-content:space-between; margin-bottom:6px;
                font-size:12px; color:rgba(255,255,255,0.6);">
                <span>{{ $evenement->places_total - $evenement->places_restantes }} inscrits</span>
                <span>{{ round($pct) }}% occupé</span>
            </div>
            <div style="height:8px; background:rgba(255,255,255,0.1); border-radius:10px; overflow:hidden;">
                <div style="height:100%; width:{{ $pct }}%; border-radius:10px;
                    background:linear-gradient(90deg,#2ecc71,#27ae60);
                    transition:width 1s ease;"></div>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

        {{-- Infos + Action --}}
        <div style="display:flex; flex-direction:column; gap:25px;">

            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <i class="fas fa-info-circle" style="color:#2e75b6; font-size:18px;"></i>
                    <strong style="color:#1a3a5c;">Description & Détails</strong>
                </div>
                <div style="padding:22px;">
                    <p style="color:#555; line-height:1.7;">{{ $evenement->description ?? 'Aucune description.' }}</p>
                    <hr style="border-color:#f0f4f8; margin:15px 0;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div style="padding:12px; background:#f8faff; border-radius:10px; text-align:center;">
                            <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">Places totales</div>
                            <div style="font-size:22px; font-weight:800; color:#1a3a5c;">{{ $evenement->places_total }}</div>
                        </div>
                        <div style="padding:12px; background:#edfaf1; border-radius:10px; text-align:center;">
                            <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">Restantes</div>
                            <div style="font-size:22px; font-weight:800; color:#27ae60;">{{ $evenement->places_restantes }}</div>
                        </div>
                    </div>
                    <div style="margin-top:12px; padding:12px; background:#f8faff; border-radius:10px;">
                        <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">Créé par</div>
                        <div style="font-size:14px; font-weight:600; color:#1a3a5c;">
                            {{ $evenement->createur->prenom ?? '—' }} {{ $evenement->createur->nom ?? '' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Membre/Admin --}}
            @if(Auth::guard('adherent')->user()->isAdmin())
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <i class="fas fa-cog" style="color:#27ae60; font-size:18px;"></i>
                    <strong style="color:#1a3a5c;">Actions Admin</strong>
                </div>
                <div style="padding:22px; display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="{{ route('evenements.edit', $evenement) }}"
                        class="btn btn-warning" style="flex:1;">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <form action="{{ route('evenements.destroy', $evenement) }}"
                        method="POST" onsubmit="return confirm('Supprimer?')" style="flex:1;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" style="width:100%;">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                <div style="padding:22px;">
                    @if($isInscrit)
                        <div style="text-align:center; padding:15px; background:#edfaf1;
                            border-radius:12px; margin-bottom:15px;">
                            <div style="font-size:30px; margin-bottom:5px;">✅</div>
                            <div style="font-weight:700; color:#27ae60;">Vous êtes inscrit!</div>
                        </div>
                        <form action="{{ route('evenements.annuler', $evenement) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning" style="width:100%;">
                                <i class="fas fa-times"></i> Annuler mon inscription
                            </button>
                        </form>
                    @elseif($evenement->statut === 'ouvert' && $evenement->places_restantes > 0)
                        <form action="{{ route('evenements.inscrire', $evenement) }}" method="POST">
                            @csrf
                            <button type="submit"
                                style="width:100%; padding:16px; border:none; border-radius:12px;
                                background:linear-gradient(135deg,#1a5c2a,#27ae60);
                                color:white; font-size:15px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                                onmouseover="this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.transform='translateY(0)'">
                                <i class="fas fa-check"></i> S'inscrire à cet événement
                            </button>
                        </form>
                    @else
                        <div style="text-align:center; padding:15px; background:#fef9ee;
                            border-radius:12px; color:#f39c12; font-weight:600;">
                            <i class="fas fa-exclamation-triangle"></i>
                            Inscription non disponible
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>

        {{-- Liste inscrits --}}
        @if(Auth::guard('adherent')->user()->isAdmin())
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <i class="fas fa-users" style="color:#8e44ad; font-size:18px;"></i>
                    <strong style="color:#1a3a5c;">
                        Inscrits ({{ $evenement->inscriptions->where('statut','inscrit')->count() }})
                    </strong>
                </div>
            </div>
            <div style="overflow-y:auto; max-height:500px;">
                @forelse($evenement->inscriptions as $inscription)
                <div style="padding:12px 20px; border-bottom:1px solid #f5f7fa;
                    display:flex; align-items:center; gap:12px; transition:all 0.2s;"
                    onmouseover="this.style.background='#f8faff'"
                    onmouseout="this.style.background='white'">
                    <div style="width:38px; height:38px; border-radius:50%;
                        background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                        display:flex; align-items:center; justify-content:center;
                        color:white; font-size:14px; font-weight:700; flex-shrink:0;">
                        {{ strtoupper(substr($inscription->adherent->prenom ?? 'A', 0, 1)) }}
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                            {{ $inscription->adherent->prenom ?? '—' }}
                            {{ $inscription->adherent->nom ?? '' }}
                        </div>
                        <div style="font-size:11px; color:#aaa;">
                            {{ $inscription->adherent->matricule ?? '' }}
                        </div>
                    </div>
                    <span class="badge {{ $inscription->statut === 'inscrit' ? 'badge-success' : 'badge-danger' }}">
                        {{ ucfirst($inscription->statut) }}
                    </span>
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#aaa;">
                    <i class="fas fa-users fa-2x" style="display:block; margin-bottom:10px;"></i>
                    Aucun inscrit
        </div>
        @endforelse
    </div>
</div>
@endif
    </div>

    <x-slot name="styles">
        .field-label {
            display: block; font-size: 11px; font-weight: 700;
            color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 7px;
        }
    </x-slot>

</x-app-layout>
