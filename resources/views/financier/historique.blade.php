<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-history" style="color:#7ab8f5;"></i> Mon Historique Financier
    </x-slot>
    <x-slot name="subtitle">Mes aides et prêts</x-slot>

    {{-- Stats --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:25px;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#edfaf1;
                    display:flex; align-items:center; justify-content:center;
                    color:#27ae60; font-size:19px; margin-bottom:12px;">
                    <i class="fas fa-gift"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($totalRecu, 2) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Total Aides Reçues</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#f39c12,#e67e22);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#fef9ee;
                    display:flex; align-items:center; justify-content:center;
                    color:#f39c12; font-size:19px; margin-bottom:12px;">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($totalPrets, 2) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Total Prêts</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#2e75b6,#7ab8f5);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#eef4fd;
                    display:flex; align-items:center; justify-content:center;
                    color:#2e75b6; font-size:19px; margin-bottom:12px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($totalRembourse, 2) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Total Remboursé</div>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

        {{-- Mes Aides --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-gift" style="color:#27ae60;"></i>
                    Mes Aides Reçues ({{ $mesAides->count() }})
                </strong>
            </div>
            <div style="max-height:500px; overflow-y:auto;">
                @forelse($mesAides as $ben)
                <div style="padding:14px 20px; border-bottom:1px solid #f5f7fa;
                    display:flex; align-items:center; gap:12px;"
                    onmouseover="this.style.background='#f8faff'"
                    onmouseout="this.style.background='white'">
                    <div style="font-size:24px; flex-shrink:0;">
                        @switch($ben->aide->type)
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
                    <div style="flex:1;">
                        <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                            {{ $ben->aide->titre }}
                        </div>
                        <div style="font-size:11px; color:#aaa;">
                            {{ $ben->date_traitement?->format('d/m/Y') ?? '—' }}
                            @if($ben->mode_paiement === 'cheque')
                                • 🏦 Chèque {{ $ben->numero_cheque ?? '' }}
                            @else
                                • 💵 Espèces
                            @endif
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-weight:800; color:#27ae60; font-size:14px;">
                            +{{ number_format($ben->montant_accorde, 2) }} DH
                        </div>
                        <div style="font-size:11px; color:#aaa;">
                            {{ $ben->nb_cheques }} chèque(s)
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#aaa;">
                    <i class="fas fa-gift fa-2x" style="display:block; margin-bottom:10px;"></i>
                    Aucune aide reçue
                </div>
                @endforelse
            </div>
        </div>

        {{-- Mes Prêts --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#f39c12,#e67e22);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-hand-holding-usd" style="color:#f39c12;"></i>
                    Mes Prêts ({{ $mesPrets->count() }})
                </strong>
            </div>
            <div style="max-height:500px; overflow-y:auto;">
                @forelse($mesPrets as $pret)
                <div style="padding:15px 20px; border-bottom:1px solid #f5f7fa;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                        <div>
                            <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                Prêt du {{ $pret->date_debut->format('d/m/Y') }}
                            </div>
                            <div style="font-size:11px; color:#aaa;">
                                {{ $pret->nb_echeances }} échéances de
                                {{ number_format($pret->montant_echeance, 0) }} DH
                            </div>
                        </div>
                        <span class="badge badge-{{ $pret->statut_badge }}">
                            {{ ucfirst($pret->statut) }}
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between;
                        font-size:12px; margin-bottom:6px;">
                        <span style="color:#888;">Total: <strong>{{ number_format($pret->montant_total, 0) }} DH</strong></span>
                        <span style="color:#27ae60;">Remboursé: <strong>{{ number_format($pret->montant_rembourse, 0) }} DH</strong></span>
                        <span style="color:#e74c3c;">Restant: <strong>{{ number_format($pret->montant_restant, 0) }} DH</strong></span>
                    </div>
                    <div style="height:6px; background:#f0f4f8; border-radius:10px; overflow:hidden;">
                        <div style="height:100%; width:{{ $pret->pourcentage_rembourse }}%;
                            background:linear-gradient(90deg,#27ae60,#2ecc71); border-radius:10px;"></div>
                    </div>
                    @if($pret->remboursements->count() > 0)
                    <div style="margin-top:8px;">
                        <div style="font-size:11px; color:#aaa; margin-bottom:4px;">Remboursements:</div>
                        @foreach($pret->remboursements as $remb)
                        <div style="font-size:12px; color:#555; padding:4px 0;
                            border-bottom:1px dashed #f0f4f8;">
                            {{ $remb->date_remboursement->format('d/m/Y') }} —
                            <strong style="color:#27ae60;">{{ number_format($remb->montant, 0) }} DH</strong>
                            ({{ $remb->mode_paiement }})
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#aaa;">
                    <i class="fas fa-hand-holding-usd fa-2x" style="display:block; margin-bottom:10px;"></i>
                    Aucun prêt
                </div>
                @endforelse
            </div>
        </div>

    </div>

</x-app-layout>
