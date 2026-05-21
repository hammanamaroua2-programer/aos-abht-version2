<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-cog" style="color:#7ab8f5;"></i> Paramètres
    </x-slot>
    <x-slot name="subtitle">Configuration générale du système</x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Tabs --}}
    <div style="display:flex; gap:5px; margin-bottom:25px; background:white;
        padding:6px; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,0.06); flex-wrap:wrap;">
        @foreach([
            'montants' => ['icon'=>'fas fa-money-bill-wave','label'=>'Montants Aides'],
            'estivage' => ['icon'=>'fas fa-umbrella-beach', 'label'=>'Estivage'],
            'roles'    => ['icon'=>'fas fa-shield-alt',     'label'=>'Rôles'],
            'bureau'   => ['icon'=>'fas fa-users-cog',      'label'=>'Membre Bureau'],
        ] as $tab => $info)
        <button onclick="showTab('{{ $tab }}')" id="tab_{{ $tab }}"
            style="flex:1; padding:10px; border:none; border-radius:10px; cursor:pointer;
            font-size:13px; font-weight:600; transition:all 0.3s; min-width:120px;
            background:{{ $tab==='montants' ? 'linear-gradient(135deg,#1a3a5c,#2e75b6)' : 'transparent' }};
            color:{{ $tab==='montants' ? 'white' : '#888' }};">
            <i class="{{ $info['icon'] }}"></i> {{ $info['label'] }}
        </button>
        @endforeach
    </div>

    {{-- TAB: Montants --}}
    <div id="content_montants">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                        border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-money-bill-wave" style="color:white;"></i>
                    </div>
                    <strong style="color:#1a3a5c;">Montants par type d'aide</strong>
                </div>
                <div style="padding:25px;">
                    <form action="{{ route('parametres.montants') }}" method="POST">
                        @csrf
                        @foreach([
                            'montant_entree_scolaire' => ['emoji'=>'🎒','label'=>'Entrée Scolaire','key'=>'entree_scolaire'],
                            'montant_naissance'       => ['emoji'=>'👶','label'=>'Naissance','key'=>'naissance'],
                            'montant_mariage'         => ['emoji'=>'💍','label'=>'Mariage','key'=>'mariage'],
                            'montant_deces'           => ['emoji'=>'🖤','label'=>'Décès','key'=>'deces'],
                            'montant_panier_ramadan'  => ['emoji'=>'🌙','label'=>'Panier Ramadan','key'=>'panier_ramadan'],
                            'montant_pret_max'        => ['emoji'=>'💰','label'=>'Prêt (Max)','key'=>'pret_max'],
                            'montant_estivage'        => ['emoji'=>'🏖️','label'=>'Estivage','key'=>'estivage'],
                        ] as $fieldKey => $info)
                        <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
                            <div style="width:36px; height:36px; background:#f8faff; border-radius:10px;
                                display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0;">
                                {{ $info['emoji'] }}
                            </div>
                            <label style="flex:1; font-size:13px; font-weight:600; color:#1a3a5c;">
                                {{ $info['label'] }}
                            </label>
                            <div style="position:relative; width:130px;">
                                <input type="number" name="{{ $fieldKey }}" class="form-control"
                                    value="{{ $montantsAides[$info['key']] ?? 0 }}"
                                    min="0" style="padding-right:40px; text-align:right; font-weight:700;">
                                <span style="position:absolute; right:10px; top:50%;
                                    transform:translateY(-50%); color:#27ae60; font-size:11px; font-weight:700;">DH</span>
                            </div>
                        </div>
                        @endforeach

                        <button type="submit" style="width:100%; padding:12px; margin-top:10px;
                            background:linear-gradient(135deg,#1a5c2a,#27ae60);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </form>
                </div>
            </div>

            {{-- Hajj spécial --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                        border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:18px;">🕌</span>
                    </div>
                    <strong style="color:#1a3a5c;">Hajj — Règle spéciale</strong>
                </div>
                <div style="padding:25px;">
                    <div style="padding:15px; background:#f5eef8; border-radius:12px;
                        border-left:3px solid #8e44ad; margin-bottom:20px; font-size:13px; color:#555;">
                        <i class="fas fa-info-circle" style="color:#8e44ad;"></i>
                        <strong>Règle:</strong><br>
                        • 1 personne = Montant Hajj 1<br>
                        • Plus d'1 = Montant Hajj + ÷ nombre
                    </div>
                    <form action="{{ route('parametres.montants') }}" method="POST">
                        @csrf
                        @foreach(['entree_scolaire','naissance','mariage','deces','panier_ramadan','pret_max','estivage'] as $k)
                        <input type="hidden" name="montant_{{ $k }}" value="{{ $montantsAides[$k] ?? 0 }}">
                        @endforeach

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Montant Hajj — 1 personne (DH)</label>
                            <div style="position:relative;">
                                <input type="number" name="montant_hajj_1" class="form-control"
                                    value="{{ $montantsAides['hajj_1'] ?? 10000 }}"
                                    min="0" style="font-size:20px; font-weight:800; color:#8e44ad; padding-right:45px;">
                                <span style="position:absolute; right:12px; top:50%;
                                    transform:translateY(-50%); color:#8e44ad; font-weight:700;">DH</span>
                            </div>
                        </div>
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Montant Hajj — Groupe (DH total)</label>
                            <div style="position:relative;">
                                <input type="number" name="montant_hajj_plus" class="form-control"
                                    value="{{ $montantsAides['hajj_plus'] ?? 20000 }}"
                                    min="0" style="font-size:20px; font-weight:800; color:#8e44ad; padding-right:45px;">
                                <span style="position:absolute; right:12px; top:50%;
                                    transform:translateY(-50%); color:#8e44ad; font-weight:700;">DH</span>
                            </div>
                        </div>

                        <button type="submit" style="width:100%; padding:12px;
                            background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-save"></i> Enregistrer Hajj
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB: Estivage --}}
    <div id="content_estivage" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c3a,#16a085);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a5c3a,#16a085);
                        border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:18px;">🏖️</span>
                    </div>
                    <strong style="color:#1a3a5c;">Villes & Montants Estivage</strong>
                </div>
                <div style="padding:25px;">
                    <form action="{{ route('parametres.estivage') }}" method="POST">
                        @csrf
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Montant général estivage (DH)</label>
                            <input type="number" name="montant_estivage" class="form-control"
                                value="{{ $montantEstivage }}" min="0"
                                style="font-size:18px; font-weight:700; color:#16a085;">
                        </div>
                        <label class="field-label" style="margin-bottom:10px; display:block;">Villes disponibles</label>
                        <div id="villesContainer">
                            @foreach($villesEstivage as $i => $ville)
                            <div class="ville-row" style="display:grid; grid-template-columns:1fr 120px 30px;
                                gap:8px; margin-bottom:8px; align-items:center;">
                                <input type="text" name="villes[{{ $i }}][nom]" class="form-control"
                                    value="{{ $ville['nom'] }}" placeholder="Nom ville" style="font-size:13px;">
                                <div style="position:relative;">
                                    <input type="number" name="villes[{{ $i }}][montant]" class="form-control"
                                        value="{{ $ville['montant'] }}" min="0"
                                        style="font-size:13px; padding-right:35px;">
                                    <span style="position:absolute; right:8px; top:50%;
                                        transform:translateY(-50%); font-size:10px; color:#16a085; font-weight:700;">DH</span>
                                </div>
                                <button type="button" onclick="removeVille(this)"
                                    style="width:30px; height:38px; background:#fdf0ee;
                                    border:1px solid #f5c0b8; border-radius:8px;
                                    color:#e74c3c; cursor:pointer; font-size:14px;">×</button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addVille()"
                            style="width:100%; padding:10px; background:#edfaf1;
                            border:2px dashed #27ae60; border-radius:10px;
                            color:#27ae60; font-size:13px; font-weight:600;
                            cursor:pointer; margin-bottom:18px;">
                            <i class="fas fa-plus"></i> Ajouter une ville
                        </button>
                        <label class="field-label" style="margin-bottom:10px; display:block;">Mois disponibles</label>
                        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:18px;">
                            @foreach(['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'] as $mois)
                            <label style="display:flex; align-items:center; gap:5px; padding:6px 12px;
                                border:1.5px solid {{ in_array($mois, $moisEstivage) ? '#16a085' : '#e8edf2' }};
                                border-radius:20px; cursor:pointer; font-size:12px; font-weight:600;
                                background:{{ in_array($mois, $moisEstivage) ? '#eafaf1' : 'white' }};
                                color:{{ in_array($mois, $moisEstivage) ? '#16a085' : '#888' }};
                                transition:all 0.2s;"
                                onmouseover="this.style.borderColor='#16a085'">
                                <input type="checkbox" name="mois[]" value="{{ $mois }}"
                                    {{ in_array($mois, $moisEstivage) ? 'checked' : '' }}
                                    style="accent-color:#16a085;"
                                    onchange="this.parentElement.style.background=this.checked?'#eafaf1':'white';
                                             this.parentElement.style.color=this.checked?'#16a085':'#888';
                                             this.parentElement.style.borderColor=this.checked?'#16a085':'#e8edf2';">
                                {{ $mois }}
                            </label>
                            @endforeach
                        </div>
                        <button type="submit" style="width:100%; padding:12px;
                            background:linear-gradient(135deg,#1a5c3a,#16a085);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-save"></i> Enregistrer Estivage
                        </button>
                    </form>
                </div>
            </div>
            {{-- Preview --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a5c3a,#16a085);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">🏖️ Aperçu Estivage</strong>
                </div>
                <div style="padding:20px;">
                    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c);
                        border-radius:14px; padding:20px; color:white; margin-bottom:15px;">
                        <div style="font-size:11px; color:rgba(255,255,255,0.5); margin-bottom:10px;">VILLES DISPONIBLES</div>
                        @foreach($villesEstivage as $ville)
                        <div style="display:flex; justify-content:space-between; padding:8px 0;
                            border-bottom:1px solid rgba(255,255,255,0.08);">
                            <span style="color:rgba(255,255,255,0.8);">🏙️ {{ $ville['nom'] }}</span>
                            <strong style="color:#2ecc71;">{{ number_format($ville['montant'],0) }} DH</strong>
                        </div>
                        @endforeach
                    </div>
                    <div style="padding:12px; background:#eafaf1; border-radius:10px; text-align:center;">
                        <div style="font-size:11px; color:#aaa;">Montant général</div>
                        <div style="font-size:24px; font-weight:800; color:#16a085;">
                            {{ number_format($montantEstivage,0) }} DH
                        </div>
                    </div>
                    <div style="margin-top:12px; padding:12px; background:#f8faff; border-radius:10px;">
                        <div style="font-size:11px; color:#aaa; margin-bottom:6px;">Mois disponibles</div>
                        <div style="display:flex; flex-wrap:wrap; gap:5px;">
                            @foreach($moisEstivage as $m)
                            <span style="background:#eafaf1; color:#16a085; padding:3px 10px;
                                border-radius:20px; font-size:12px; font-weight:600;">{{ $m }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB: Rôles --}}
    <div id="content_roles" style="display:none;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#c0392b,#e74c3c);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; gap:10px;">
                <div style="width:36px; height:36px; background:linear-gradient(135deg,#c0392b,#e74c3c);
                    border-radius:10px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-shield-alt" style="color:white;"></i>
                </div>
                <strong style="color:#1a3a5c;">Gestion des Rôles</strong>
                <span style="margin-left:auto; font-size:12px; color:#e74c3c; font-weight:600;">
                    ⚠️ Modification sensible
                </span>
            </div>
            <div style="padding:25px;">
                <form action="{{ route('parametres.roles') }}" method="POST">
                    @csrf
                    <div style="margin-bottom:20px; padding:12px; background:#fdf0ee;
                        border-radius:10px; font-size:13px; color:#e74c3c; border-left:3px solid #e74c3c;">
                        <i class="fas fa-exclamation-triangle"></i>
                        Attention: modifier les rôles affecte les accès immédiatement.
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Adhérent</th>
                                <th>Matricule</th>
                                <th>Rôle actuel</th>
                                <th>Nouveau rôle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($adherents as $adherent)
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <div style="width:32px; height:32px; border-radius:50%;
                                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                            display:flex; align-items:center; justify-content:center;
                                            color:white; font-size:12px; font-weight:700;">
                                            {{ strtoupper(substr($adherent->prenom,0,1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                                {{ $adherent->prenom }} {{ $adherent->nom }}
                                            </div>
                                            <div style="font-size:11px; color:#aaa;">{{ $adherent->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-secondary">{{ $adherent->matricule }}</span></td>
                                <td>
                                    @if($adherent->role === 'admin')
                                        <span class="badge badge-danger">👑 Admin</span>
                                    @elseif($adherent->role === 'comptable')
                                        <span class="badge badge-warning">💼 Comptable</span>
                                    @else
                                        <span class="badge badge-info">👤 Membre</span>
                                    @endif
                                </td>
                                <td>
                                    <select name="roles[{{ $adherent->id }}]"
                                        class="form-control" style="padding:6px 10px; font-size:12px; width:130px;">
                                        <option value="admin" {{ $adherent->role==='admin'?'selected':'' }}>👑 Admin</option>
                                        <option value="comptable" {{ $adherent->role==='comptable'?'selected':'' }}>💼 Comptable</option>
                                        <option value="membre" {{ $adherent->role==='membre'?'selected':'' }}>👤 Membre</option>
                                    </select>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <button type="submit" style="margin-top:20px; padding:13px 30px;
                        background:linear-gradient(135deg,#c0392b,#e74c3c);
                        border:none; border-radius:10px; color:white;
                        font-size:14px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                        onmouseover="this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.transform='translateY(0)'">
                        <i class="fas fa-save"></i> Mettre à jour les rôles
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- TAB: Bureau --}}
    <div id="content_bureau" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-users-cog" style="color:white;"></i>
                    </div>
                    <strong style="color:#1a3a5c;">Membres du Bureau</strong>
                </div>
                <div style="padding:25px;">
                    <div style="padding:12px; background:#eef4fd; border-radius:10px;
                        font-size:13px; color:#2e75b6; margin-bottom:20px; border-left:3px solid #2e75b6;">
                        <i class="fas fa-info-circle"></i>
                        Les membres du bureau participent aux votes officiels de l'administration.
                    </div>
                    <form action="{{ route('parametres.bureau') }}" method="POST">
                        @csrf
                        <div style="border:1.5px solid #e8edf2; border-radius:12px;
                            overflow:hidden; max-height:400px; overflow-y:auto;">
                            @foreach($adherents as $adherent)
                            <label style="display:flex; align-items:center; gap:12px; padding:12px 20px;
                                cursor:pointer; border-bottom:1px solid #f5f7fa; transition:all 0.2s;"
                                onmouseover="this.style.background='#f8faff'"
                                onmouseout="this.style.background='white'">
                                <input type="checkbox" name="bureau[]" value="{{ $adherent->id }}"
                                    {{ in_array($adherent->id, $membresBureau) ? 'checked' : '' }}
                                    style="width:18px; height:18px; accent-color:#2e75b6;">
                                <div style="width:36px; height:36px; border-radius:50%;
                                    background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                    display:flex; align-items:center; justify-content:center;
                                    color:white; font-size:13px; font-weight:700; flex-shrink:0;">
                                    {{ strtoupper(substr($adherent->prenom,0,1)) }}
                                </div>
                                <div style="flex:1;">
                                    <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                        {{ $adherent->prenom }} {{ $adherent->nom }}
                                    </div>
                                    <div style="font-size:11px; color:#aaa;">
                                        {{ $adherent->matricule }} — {{ ucfirst($adherent->role) }}
                                    </div>
                                </div>
                                @if(in_array($adherent->id, $membresBureau))
                                <span class="badge badge-info">Bureau</span>
                                @endif
                            </label>
                            @endforeach
                        </div>
                        <button type="submit" style="margin-top:15px; width:100%; padding:12px;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-save"></i> Enregistrer Bureau
                        </button>
                    </form>
                </div>
            </div>

            {{-- Preview Bureau --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">👥 Membres actuels du Bureau</strong>
                </div>
                <div style="padding:20px;">
                    @php $bureau = $adherents->where('is_bureau', true); @endphp
                    @forelse($bureau as $membre)
                    <div style="display:flex; align-items:center; gap:12px; padding:12px 0;
                        border-bottom:1px solid #f5f7fa;">
                        <div style="width:40px; height:40px; border-radius:50%;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            display:flex; align-items:center; justify-content:center;
                            color:white; font-size:16px; font-weight:700; flex-shrink:0;">
                            {{ strtoupper(substr($membre->prenom,0,1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600; color:#1a3a5c;">
                                {{ $membre->prenom }} {{ $membre->nom }}
                            </div>
                            <div style="font-size:12px; color:#aaa;">{{ $membre->grade }}</div>
                        </div>
                        <span class="badge badge-info" style="margin-left:auto;">Bureau</span>
                    </div>
                    @empty
                    <div style="text-align:center; padding:30px; color:#aaa;">
                        <i class="fas fa-users fa-2x" style="display:block; margin-bottom:10px;"></i>
                        Aucun membre du bureau sélectionné
                    </div>
                    @endforelse
                </div>
            </div>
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
            color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 7px;
        }
    </x-slot>

    <x-slot name="scripts">
        <script>
        function showTab(tab) {
            ['montants','estivage','roles','bureau'].forEach(t => {
                document.getElementById('content_' + t).style.display = 'none';
                const btn = document.getElementById('tab_' + t);
                btn.style.background = 'transparent';
                btn.style.color = '#888';
            });
            document.getElementById('content_' + tab).style.display = 'block';
            const btn = document.getElementById('tab_' + tab);
            btn.style.background = 'linear-gradient(135deg,#1a3a5c,#2e75b6)';
            btn.style.color = 'white';
        }

        let villeIndex = {{ count($villesEstivage) }};
        function addVille() {
            const container = document.getElementById('villesContainer');
            const div = document.createElement('div');
            div.className = 'ville-row';
            div.style.cssText = 'display:grid; grid-template-columns:1fr 120px 30px; gap:8px; margin-bottom:8px; align-items:center;';
            div.innerHTML = `
                <input type="text" name="villes[${villeIndex}][nom]"
                    class="form-control" placeholder="Nom ville" style="font-size:13px;">
                <div style="position:relative;">
                    <input type="number" name="villes[${villeIndex}][montant]"
                        class="form-control" placeholder="Montant" min="0"
                        style="font-size:13px; padding-right:35px;">
                    <span style="position:absolute; right:8px; top:50%;
                        transform:translateY(-50%); font-size:10px; color:#16a085; font-weight:700;">DH</span>
                </div>
                <button type="button" onclick="removeVille(this)"
                    style="width:30px; height:38px; background:#fdf0ee;
                    border:1px solid #f5c0b8; border-radius:8px;
                    color:#e74c3c; cursor:pointer; font-size:14px;">×</button>
            `;
            container.appendChild(div);
            villeIndex++;
        }
        function removeVille(btn) { btn.closest('.ville-row').remove(); }
        </script>
    </x-slot>

</x-app-layout>
