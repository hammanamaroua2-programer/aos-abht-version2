<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-gift" style="color:#7ab8f5;"></i> Mes aides sociales
    </x-slot>
    <x-slot name="subtitle">Aides que j'ai créées</x-slot>

    <x-slot name="topbarActions">
        @if(Auth::guard('adherent')->user()->isAdmin() || Auth::guard('adherent')->user()->isComptable())
        <a href="{{ route('aides.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nouvelle aide
        </a>
        @endif
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Grille des aides --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(350px,1fr)); gap:20px;">
        @forelse($aides as $aide)
        @php
            // Couleurs et icônes selon le type
            $types = [
                'entree_scolaire' => ['bg'=>'#1a3a5c,#2e75b6', 'icon'=>'fas fa-book'],
                'estivage'        => ['bg'=>'#1a5c3a,#16a085', 'icon'=>'fas fa-umbrella-beach'],
                'hajj'            => ['bg'=>'#4a1a5c,#8e44ad', 'icon'=>'fas fa-kaaba'],
                'naissance'       => ['bg'=>'#1a5c2a,#27ae60', 'icon'=>'fas fa-baby'],
                'mariage'         => ['bg'=>'#c0392b,#e74c3c', 'icon'=>'fas fa-ring'],
                'deces'           => ['bg'=>'#333,#666',       'icon'=>'fas fa-heart-broken'],
                'panier_ramadan'  => ['bg'=>'#c0392b,#f39c12', 'icon'=>'fas fa-moon'],
                'pret'            => ['bg'=>'#1a5c2a,#27ae60', 'icon'=>'fas fa-hand-holding-usd'],
                'autre'           => ['bg'=>'#666,#999',       'icon'=>'fas fa-gift'],
            ];
            $c = $types[$aide->type] ?? $types['autre'];
            $demandes = $aide->beneficiaires->where('statut', 'en_attente');
        @endphp
        <div class="card" style="overflow:hidden; transition:0.2s;">
            {{-- Entête colorée avec icône --}}
            <div style="background:linear-gradient(135deg,{{ $c['bg'] }}); padding:15px; color:white;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <i class="{{ $c['icon'] }}" style="font-size:28px;"></i>
                    <div>
                        <h5 style="margin:0; font-weight:800;">{{ $aide->titre }}</h5>
                        <div style="font-size:11px; opacity:0.8;">{{ $aide->type_label ?? $aide->type }}</div>
                    </div>
                </div>
            </div>

            <div style="padding:15px;">
                {{-- Description courte --}}
                @if($aide->description)
                <p style="font-size:12px; color:#555; margin-bottom:12px;">{{ Str::limit($aide->description, 80) }}</p>
                @endif

                {{-- Infos principales --}}
                <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                    <div>
                        <span style="font-size:11px; color:#888;">Montant fixe</span><br>
                        <strong style="color:#27ae60;">{{ number_format($aide->montant_fixe,0) }} DH</strong>
                    </div>
                    <div>
                        <span style="font-size:11px; color:#888;">Statut</span><br>
                        @if($aide->statut === 'ouvert')
                            <span style="background:#27ae60; color:white; padding:2px 10px; border-radius:20px; font-size:11px;">Ouvert</span>
                        @else
                            <span style="background:#e74c3c; color:white; padding:2px 10px; border-radius:20px; font-size:11px;">Fermé</span>
                        @endif
                    </div>
                </div>

                {{-- Demandes en attente --}}
                @if($demandes->count() > 0)
                <div style="margin-top:15px; border-top:1px solid #f0f4f8; padding-top:12px;">
                    <div style="font-weight:700; font-size:12px; margin-bottom:8px;">
                        <i class="fas fa-clock" style="color:#f39c12;"></i> Demandes en attente ({{ $demandes->count() }})
                    </div>
                    @foreach($demandes as $dem)
                    <div style="background:#fef9ee; border-radius:10px; padding:10px; margin-bottom:8px;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <strong>{{ $dem->adherent->prenom ?? '' }} {{ $dem->adherent->nom ?? '' }}</strong><br>
                                <small style="color:#f39c12;">{{ number_format($dem->montant_accorde,0) }} DH</small>
                            </div>
                            <div style="display:flex; gap:6px;">
                                <form action="{{ route('aides.approuver', $dem) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" style="padding:4px 8px;">
                                        <i class="fas fa-check"></i> Approuver
                                    </button>
                                </form>
                                <form action="{{ route('aides.refuser', $dem) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding:4px 8px;">
                                        <i class="fas fa-times"></i> Refuser
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div style="margin-top:15px; text-align:center; font-size:12px; color:#aaa;">
                    <i class="fas fa-inbox"></i> Aucune demande en attente
                </div>
                @endif

                {{-- Actions : modifier, détails, fermer --}}
                <div style="display:flex; gap:8px; margin-top:15px;">
                    <a href="{{ route('aides.edit', $aide) }}" class="btn btn-warning btn-sm" style="flex:1;">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('aides.show', $aide) }}" class="btn btn-info btn-sm" style="flex:1;">
                        <i class="fas fa-eye"></i> Détails
                    </a>
                    @if($aide->statut === 'ouvert')
                    <form action="{{ route('aides.fermer', $aide) }}" method="POST" style="flex:1;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">
                            <i class="fas fa-lock"></i> Fermer
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1; text-align:center; padding:60px; background:white; border-radius:16px;">
            <i class="fas fa-gift fa-3x" style="color:#ccc; margin-bottom:15px;"></i>
            <h4 style="color:#666;">Aucune aide créée</h4>
            <p class="text-muted">Vous n'avez pas encore créé d'aide sociale.</p>
            @if(Auth::guard('adherent')->user()->isAdmin() || Auth::guard('adherent')->user()->isComptable())
            <a href="{{ route('aides.create') }}" class="btn btn-primary">Créer ma première aide</a>
            @endif
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div style="margin-top:25px;">
        {{ $aides->links() }}
    </div>
</x-app-layout>
