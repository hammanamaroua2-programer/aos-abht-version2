<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-calendar-alt" style="color:#7ab8f5;"></i> Événements
    </x-slot>
    <x-slot name="subtitle">Gestion des événements</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('evenements.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nouvel Événement
        </a>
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

    {{-- Stats --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;">
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a3a5c,#2e75b6);">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Total</div>
                <div class="info-box-number">{{ $evenements->total() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a5c2a,#27ae60);">
                <i class="fas fa-door-open"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Ouverts</div>
                <div class="info-box-number">{{ $evenements->where('statut','ouvert')->count() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#4a1a5c,#8e44ad);">
                <i class="fas fa-users"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Inscrits</div>
                <div class="info-box-number">
                    {{ \App\Models\EvenementInscription::where('statut','inscrit')->count() }}
                </div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#c0392b,#e74c3c);">
                <i class="fas fa-calendar-times"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Fermés/Annulés</div>
                <div class="info-box-number">{{ $evenements->whereIn('statut',['ferme','annule'])->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Events Grid --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px;">
        @forelse($evenements as $evenement)
        <div class="card animate" style="overflow:hidden; transition:all 0.3s;"
            onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(46,117,182,0.15)'"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.07)'">

            {{-- Color top bar --}}
            @if($evenement->statut === 'ouvert')
                <div style="height:5px; background:linear-gradient(90deg,#1a5c2a,#27ae60,#2ecc71);"></div>
            @elseif($evenement->statut === 'ferme')
                <div style="height:5px; background:linear-gradient(90deg,#c0392b,#e74c3c);"></div>
            @else
                <div style="height:5px; background:linear-gradient(90deg,#888,#aaa);"></div>
            @endif

            <div style="padding:20px;">
                {{-- Header --}}
                <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:15px;">
                    <div style="flex:1;">
                        <h5 style="font-weight:800; color:#1a3a5c; font-size:16px; margin-bottom:4px;">
                            {{ $evenement->titre }}
                        </h5>
                        @if($evenement->lieu)
                        <div style="font-size:12px; color:#aaa;">
                            <i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i>
                            {{ $evenement->lieu }}
                        </div>
                        @endif
                    </div>
                    @if($evenement->statut === 'ouvert')
                        <span class="badge badge-success">🟢 Ouvert</span>
                    @elseif($evenement->statut === 'ferme')
                        <span class="badge badge-danger">🔒 Fermé</span>
                    @else
                        <span class="badge badge-secondary">❌ Annulé</span>
                    @endif
                </div>

                {{-- Date & Time --}}
                <div style="background:linear-gradient(135deg,#f8faff,#eef4fd);
                    border-radius:10px; padding:12px; margin-bottom:15px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:42px; height:42px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border-radius:10px; display:flex; flex-direction:column;
                            align-items:center; justify-content:center; flex-shrink:0;">
                            <div style="color:rgba(255,255,255,0.7); font-size:9px; line-height:1;">
                                {{ strtoupper(substr($evenement->date_evenement->format('M'), 0, 3)) }}
                            </div>
                            <div style="color:white; font-size:16px; font-weight:800; line-height:1;">
                                {{ $evenement->date_evenement->format('d') }}
                            </div>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c; font-size:13px;">
                                {{ $evenement->date_evenement->format('d/m/Y') }}
                            </div>
                            @if($evenement->heure_debut)
                            <div style="font-size:11px; color:#888;">
                                {{ $evenement->heure_debut }}
                                @if($evenement->heure_fin) → {{ $evenement->heure_fin }} @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Places --}}
                <div style="margin-bottom:15px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                        <span style="font-size:12px; color:#888;">Places disponibles</span>
                        <span style="font-size:12px; font-weight:700; color:#1a3a5c;">
                            {{ $evenement->places_restantes }} / {{ $evenement->places_total }}
                        </span>
                    </div>
                    <div style="height:6px; background:#f0f4f8; border-radius:10px; overflow:hidden;">
                        @php
                            $pct = $evenement->places_total > 0
                                ? (($evenement->places_total - $evenement->places_restantes) / $evenement->places_total * 100)
                                : 0;
                        @endphp
                        <div style="height:100%; width:{{ $pct }}%; border-radius:10px;
                            background:linear-gradient(90deg,#2e75b6,#27ae60);
                            transition:width 0.5s ease;"></div>
                    </div>
                </div>

                {{-- Actions --}}
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('evenements.show', $evenement) }}"
                        class="btn btn-info btn-sm" style="flex:1; text-align:center;">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                    @if(Auth::guard('adherent')->user()->isAdmin())
                    <a href="{{ route('evenements.edit', $evenement) }}"
                        class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('evenements.destroy', $evenement) }}"
                        method="POST" style="display:inline;"
                        onsubmit="return confirm('Supprimer?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;">
            <div class="card" style="text-align:center; padding:60px;">
                <i class="fas fa-calendar-times fa-3x" style="color:#ddd; margin-bottom:15px; display:block;"></i>
                <h5 style="color:#aaa;">Aucun événement</h5>
                @if(Auth::guard('adherent')->user()->isAdmin())
                <a href="{{ route('evenements.create') }}" class="btn btn-primary" style="margin-top:15px;">
                    <i class="fas fa-plus"></i> Créer le premier événement
                </a>
                @endif
            </div>
        </div>
        @endforelse
    </div>

    <div style="margin-top:20px;">{{ $evenements->links() }}</div>

</x-app-layout>
