<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-user-tie" style="color:#7ab8f5;"></i> {{ $agent->prenom }} {{ $agent->nom }}
    </x-slot>
    <x-slot name="subtitle">Fiche Agent</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('agents.index') }}" class="btn btn-sm"
            style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        <a href="{{ route('agents.edit', $agent) }}" class="btn btn-sm"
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
            <div style="width:70px; height:70px; background:rgba(255,255,255,0.15);
                border:2px solid rgba(255,255,255,0.2); border-radius:50%;
                display:flex; align-items:center; justify-content:center;
                font-size:28px; font-weight:800; color:white; flex-shrink:0;">
                {{ strtoupper(substr($agent->prenom ?? $agent->nom,0,1)) }}
            </div>
            <div style="flex:1;">
                <h2 style="color:white; font-size:24px; font-weight:800; margin-bottom:6px;">
                    {{ $agent->prenom }} {{ $agent->nom }}
                </h2>
                <div style="display:flex; gap:15px; flex-wrap:wrap; font-size:13px; color:rgba(255,255,255,0.7);">
                    <span><i class="fas fa-hashtag" style="color:#7ab8f5;"></i> {{ $agent->matricule }}</span>
                    @if($agent->email)
                    <span><i class="fas fa-envelope" style="color:#7ab8f5;"></i> {{ $agent->email }}</span>
                    @endif
                    @if($agent->telephone)
                    <span><i class="fas fa-phone" style="color:#7ab8f5;"></i> {{ $agent->telephone }}</span>
                    @endif
                </div>
            </div>
            <div style="text-align:right; flex-shrink:0;">
                <div style="font-size:11px; color:rgba(255,255,255,0.5);">Montant</div>
                <div style="font-size:30px; font-weight:800; color:white;">
                    {{ number_format($agent->montant, 2) }} DH
                </div>
                <span style="background:rgba(142,68,173,0.3); color:#ce9eff; padding:4px 12px;
                    border-radius:20px; font-size:12px; font-weight:600;">
                    {{ $agent->type_operation ?? 'Opération' }}
                </span>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

        {{-- Infos personnelles --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-user" style="color:#2e75b6;"></i> Informations Personnelles
                </strong>
            </div>
            <div style="padding:20px;">
                @foreach([
                    ['icon'=>'fas fa-hashtag',      'color'=>'#2e75b6', 'label'=>'Matricule',  'value'=>$agent->matricule],
                    ['icon'=>'fas fa-envelope',      'color'=>'#27ae60', 'label'=>'Email',       'value'=>$agent->email ?? '—'],
                    ['icon'=>'fas fa-phone',         'color'=>'#f39c12', 'label'=>'Téléphone',   'value'=>$agent->telephone ?? '—'],
                    ['icon'=>'fas fa-map-marker-alt','color'=>'#e74c3c', 'label'=>'Adresse',     'value'=>$agent->adresse ?? '—'],
                ] as $info)
                <div style="display:flex; align-items:center; gap:12px; padding:12px 0; border-bottom:1px solid #f5f7fa;">
                    <div style="width:36px; height:36px; border-radius:10px; flex-shrink:0;
                        background:{{ $info['color'] }}20;
                        display:flex; align-items:center; justify-content:center;
                        color:{{ $info['color'] }}; font-size:14px;">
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

        {{-- Opération --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-file-invoice-dollar" style="color:#8e44ad;"></i> Opération
                </strong>
            </div>
            <div style="padding:20px;">
                <div style="padding:20px; background:linear-gradient(135deg,#0a1628,#1a3a5c);
                    border-radius:14px; text-align:center; margin-bottom:15px;">
                    <div style="font-size:11px; color:rgba(255,255,255,0.5); margin-bottom:5px;">MONTANT</div>
                    <div style="font-size:36px; font-weight:800; color:#ce9eff;">
                        {{ number_format($agent->montant, 2) }} DH
                    </div>
                    <div style="font-size:13px; color:rgba(255,255,255,0.6); margin-top:5px;">
                        {{ $agent->type_operation ?? '—' }}
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:12px; padding:12px 0; border-bottom:1px solid #f5f7fa;">
                    <div style="width:36px; height:36px; border-radius:10px; background:#f5eef8;
                        display:flex; align-items:center; justify-content:center; color:#8e44ad;">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div>
                        <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">Date</div>
                        <div style="font-size:14px; font-weight:600; color:#1a3a5c;">
                            {{ $agent->date_operation->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
                @if($agent->note)
                <div style="margin-top:15px; padding:12px; background:#f8faff;
                    border-radius:10px; font-size:13px; color:#555; line-height:1.6;">
                    <strong style="color:#1a3a5c;">Note:</strong> {{ $agent->note }}
                </div>
                @endif

                <div style="margin-top:15px; padding:10px; background:#fef9ee;
                    border-radius:10px; font-size:12px; color:#f39c12; border-left:3px solid #f39c12;">
                    <i class="fas fa-info-circle"></i>
                    Ces données sont pour traçabilité uniquement — N'affecte pas le budget
                </div>
            </div>
        </div>

    </div>

</x-app-layout>
