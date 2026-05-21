<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-users-cog" style="color:#7ab8f5;"></i> Commissions
    </x-slot>
    <x-slot name="subtitle">Gestion des commissions</x-slot>

    <x-slot name="topbarActions">
        @if(Auth::guard('adherent')->user()->isAdmin())
        <a href="{{ route('commissions.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nouvelle Commission
        </a>
        @endif
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;">
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a3a5c,#2e75b6);">
                <i class="fas fa-users-cog"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Total</div>
                <div class="info-box-number">{{ $commissions->total() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a5c2a,#27ae60);">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Actives</div>
                <div class="info-box-number">{{ $commissions->where('statut','active')->count() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#4a1a5c,#8e44ad);">
                <i class="fas fa-users"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Total Membres</div>
                <div class="info-box-number">
                    {{ \App\Models\CommissionMembre::where('statut','accepte')->count() }}
                </div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#c0392b,#e74c3c);">
                <i class="fas fa-clock"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">En attente</div>
                <div class="info-box-number">
                    {{ \App\Models\CommissionMembre::where('statut','en_attente')->count() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Commissions Grid --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px;">
        @forelse($commissions as $commission)
        <div class="card animate" style="overflow:hidden; transition:all 0.3s;"
            onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(46,117,182,0.15)'"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.07)'">

            {{-- Color bar --}}
            @php
                $colors = [
                    'sociale'    => 'linear-gradient(90deg,#1a5c2a,#27ae60)',
                    'culturelle' => 'linear-gradient(90deg,#4a1a5c,#8e44ad)',
                    'financiere' => 'linear-gradient(90deg,#1a3a5c,#2e75b6)',
                    'sportive'   => 'linear-gradient(90deg,#c0392b,#e74c3c)',
                    'autre'      => 'linear-gradient(90deg,#666,#999)',
                ];
                $emojis = [
                    'sociale'    => '🤝',
                    'culturelle' => '🎭',
                    'financiere' => '💰',
                    'sportive'   => '⚽',
                    'autre'      => '📋',
                ];
            @endphp
            <div style="height:5px; background:{{ $colors[$commission->type] ?? 'linear-gradient(90deg,#1a3a5c,#2e75b6)' }};"></div>

            <div style="padding:20px;">
                {{-- Header --}}
                <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:15px;">
                    <div style="width:50px; height:50px; border-radius:12px; flex-shrink:0;
                        background:{{ $colors[$commission->type] ?? 'linear-gradient(135deg,#1a3a5c,#2e75b6)' }};
                        display:flex; align-items:center; justify-content:center; font-size:22px;
                        box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                        {{ $emojis[$commission->type] ?? '📋' }}
                    </div>
                    <div style="flex:1;">
                        <h5 style="font-weight:800; color:#1a3a5c; font-size:15px; margin-bottom:3px;">
                            {{ $commission->nom }}
                        </h5>
                        <div style="font-size:12px; color:#aaa;">{{ $commission->type_label }}</div>
                    </div>
                    @if($commission->statut === 'active')
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </div>

                {{-- Description --}}
                @if($commission->description)
                <p style="font-size:13px; color:#666; margin-bottom:15px; line-height:1.5;">
                    {{ Str::limit($commission->description, 80) }}
                </p>
                @endif

                {{-- Président --}}
                <div style="display:flex; align-items:center; gap:8px; padding:10px;
                    background:#f8faff; border-radius:10px; margin-bottom:15px;">
                    <div style="width:30px; height:30px; border-radius:50%;
                        background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        display:flex; align-items:center; justify-content:center;
                        color:white; font-size:12px; flex-shrink:0;">
                        👑
                    </div>
                    <div>
                        <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">Président</div>
                        <div style="font-size:13px; font-weight:600; color:#1a3a5c;">
                            {{ $commission->president->prenom ?? '—' }} {{ $commission->president->nom ?? '' }}
                        </div>
                    </div>
                    <div style="margin-left:auto; text-align:right;">
                        <div style="font-size:10px; color:#aaa;">Membres</div>
                        <div style="font-size:16px; font-weight:800; color:#2e75b6;">
                            {{ $commission->membresAcceptes->count() }}
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('commissions.show', $commission) }}"
                        class="btn btn-info btn-sm" style="flex:1; text-align:center;">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                    @if(Auth::guard('adherent')->user()->isAdmin())
                    <a href="{{ route('commissions.edit', $commission) }}"
                        class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('commissions.destroy', $commission) }}"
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
                <i class="fas fa-users-cog fa-3x" style="color:#ddd; margin-bottom:15px; display:block;"></i>
                <h5 style="color:#aaa;">Aucune commission</h5>
                @if(Auth::guard('adherent')->user()->isAdmin())
                <a href="{{ route('commissions.create') }}" class="btn btn-primary" style="margin-top:15px;">
                    <i class="fas fa-plus"></i> Créer la première commission
                </a>
                @endif
            </div>
        </div>
        @endforelse
    </div>

    <div style="margin-top:20px;">{{ $commissions->links() }}</div>

</x-app-layout>
