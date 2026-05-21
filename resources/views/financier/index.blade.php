<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-money-bill-wave" style="color:#7ab8f5;"></i> Gestion Financière
    </x-slot>
    <x-slot name="subtitle">Budget, Dépenses, Prêts & Traçabilité</x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Alerte --}}
    @if($budget->is_alerte && $budget->montant_total > 0)
    <div style="background:linear-gradient(135deg,#922b21,#e74c3c);
        border-radius:14px; padding:16px 22px; margin-bottom:20px;
        display:flex; align-items:center; gap:15px;
        box-shadow:0 4px 15px rgba(231,76,60,0.3); animation:pulse 2s infinite;">
        <i class="fas fa-exclamation-triangle" style="color:white; font-size:24px;"></i>
        <div>
            <div style="color:white; font-weight:700; font-size:15px;">⚠️ Alerte Budget!</div>
            <div style="color:rgba(255,255,255,0.8); font-size:13px;">
                Il ne reste que <strong>{{ $budget->pourcentage_restant }}%</strong>
                du budget — {{ number_format($budget->montant_restant, 2) }} DH restants
            </div>
        </div>
    </div>
    @endif

    {{-- Stats --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#eef4fd;
                    display:flex; align-items:center; justify-content:center;
                    color:#2e75b6; font-size:19px; margin-bottom:12px;">
                    <i class="fas fa-wallet"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($budget->montant_total, 2) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Budget {{ $budget->annee }}</div>
                {{-- Avancement --}}
                <div style="margin-top:10px; height:6px; background:#f0f4f8; border-radius:10px;">
                    <div style="height:100%; width:{{ $budget->pourcentage_restant }}%;
                        background:{{ $budget->couleur }}; border-radius:10px; transition:width 1s;"></div>
                </div>
                <div style="font-size:11px; color:#aaa; margin-top:4px;">
                    {{ $budget->pourcentage_restant }}% restant
                </div>
            </div>
        </div>

        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#27ae60,#2ecc71);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#edfaf1;
                    display:flex; align-items:center; justify-content:center;
                    color:#27ae60; font-size:19px; margin-bottom:12px;">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($budget->montant_restant, 2) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Budget Restant</div>
            </div>
        </div>

        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#e74c3c,#c0392b);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#fdf0ee;
                    display:flex; align-items:center; justify-content:center;
                    color:#e74c3c; font-size:19px; margin-bottom:12px;">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div style="font-size:28px; font-weight:800; color:#1a3a5c;">
                    {{ number_format($totalDepenses, 2) }} DH
                </div>
                <div style="font-size:12px; color:#888;">Total Dépenses</div>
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
                <div style="font-size:12px; color:#888;">Prêts en cours</div>
            </div>
        </div>
    </div>

    {{-- Onglets --}}
    <div style="display:flex; gap:5px; margin-bottom:20px; background:white;
        padding:6px; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,0.06);">
        @foreach([
            'budget'   => ['icon'=>'fas fa-wallet',         'label'=>'Budget'],
            'depenses' => ['icon'=>'fas fa-receipt',         'label'=>'Dépenses'],
            'prets'    => ['icon'=>'fas fa-hand-holding-usd','label'=>'Prêts'],
            'agents'   => ['icon'=>'fas fa-user-tie',        'label'=>'Agents'],
        ] as $tab => $info)
        <button onclick="showTab('{{ $tab }}')" id="tab_{{ $tab }}"
            style="flex:1; padding:10px; border:none; border-radius:10px; cursor:pointer;
            font-size:13px; font-weight:600; transition:all 0.3s;
            background:{{ $tab==='budget' ? 'linear-gradient(135deg,#1a3a5c,#2e75b6)' : 'transparent' }};
            color:{{ $tab==='budget' ? 'white' : '#888' }};">
            <i class="{{ $info['icon'] }}"></i> {{ $info['label'] }}
        </button>
        @endforeach
    </div>

    {{-- Budget --}}
    <div id="content_budget">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Paramétrage --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <i class="fas fa-wallet" style="color:#2e75b6; font-size:18px;"></i>
                    <strong style="color:#1a3a5c;">Définir le Budget</strong>
                </div>
                <div style="padding:22px;">
                    <form action="{{ route('financier.budget') }}" method="POST">
                        @csrf
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Année</label>
                            <select name="annee" class="form-control">
                                @for($y = date('Y'); $y >= date('Y')-3; $y--)
                                <option value="{{ $y }}" {{ $budget->annee==$y?'selected':'' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Budget Total (DH) *</label>
                            <input type="number" name="montant_total" class="form-control"
                                value="{{ $budget->montant_total }}" required min="0" step="0.01"
                                style="font-size:20px; font-weight:800; color:#1a3a5c;">
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Seuil d'alerte (%)</label>
                            <input type="number" name="alerte_seuil" class="form-control"
                                value="{{ $budget->alerte_seuil }}" min="1" max="99">
                            <div style="font-size:11px; color:#aaa; margin-top:4px;">
                                Alerte quand il reste moins de X% du budget
                            </div>
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"
                                placeholder="Remarques...">{{ $budget->notes }}</textarea>
                        </div>
                        <button type="submit" style="width:100%; padding:12px;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-save"></i> Enregistrer le Budget
                        </button>
                    </form>
                </div>
            </div>

            {{-- Résumé --}}
            <div style="display:flex; flex-direction:column; gap:20px;">
                <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c);
                    border-radius:16px; padding:25px; color:white;
                    box-shadow:0 8px 25px rgba(10,22,40,0.3);">
                    <div style="font-size:11px; color:rgba(255,255,255,0.5);
                        text-transform:uppercase; letter-spacing:2px; margin-bottom:20px;">
                        Résumé {{ $budget->annee }}
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                        <div style="padding:15px; background:rgba(255,255,255,0.05); border-radius:12px; text-align:center;">
                            <div style="font-size:10px; color:rgba(255,255,255,0.4);">Budget Total</div>
                            <div style="font-size:22px; font-weight:800; color:#7ab8f5;">
                                {{ number_format($budget->montant_total, 0) }} DH
                            </div>
                        </div>
                        <div style="padding:15px; background:rgba(255,255,255,0.05); border-radius:12px; text-align:center;">
                            <div style="font-size:10px; color:rgba(255,255,255,0.4);">Dépensé</div>
                            <div style="font-size:22px; font-weight:800; color:#e74c3c;">
                                {{ number_format($budget->montant_depense, 0) }} DH
                            </div>
                        </div>
                        <div style="padding:15px; background:rgba(255,255,255,0.05); border-radius:12px; text-align:center;">
                            <div style="font-size:10px; color:rgba(255,255,255,0.4);">Restant</div>
                            <div style="font-size:22px; font-weight:800; color:#2ecc71;">
                                {{ number_format($budget->montant_restant, 0) }} DH
                            </div>
                        </div>
                        <div style="padding:15px; background:rgba(255,255,255,0.05); border-radius:12px; text-align:center;">
                            <div style="font-size:10px; color:rgba(255,255,255,0.4);">Aides</div>
                            <div style="font-size:22px; font-weight:800; color:#f39c12;">
                                {{ number_format($totalAides, 0) }} DH
                            </div>
                        </div>
                    </div>
                    {{-- Barre --}}
                    <div style="margin-top:20px;">
                        <div style="display:flex; justify-content:space-between;
                            font-size:12px; color:rgba(255,255,255,0.5); margin-bottom:6px;">
                            <span>Consommation</span>
                            <span>{{ 100 - $budget->pourcentage_restant }}%</span>
                        </div>
                        <div style="height:10px; background:rgba(255,255,255,0.1); border-radius:10px;">
                            <div style="height:100%; width:{{ 100 - $budget->pourcentage_restant }}%;
                                background:linear-gradient(90deg,#27ae60,#f39c12,#e74c3c);
                                border-radius:10px; transition:width 1s;"></div>
                        </div>
                    </div>
                </div>

                {{-- Graphique --}}
                <div class="card animate" style="padding:20px;">
                    <div style="font-weight:700; color:#1a3a5c; margin-bottom:15px;">
                        📊 Dépenses par catégorie
                    </div>
                    <canvas id="depensesChart" height="160"></canvas>
                </div>
            </div>
        </div>
    </div>


    {{-- Dépenses --}}
    <div id="content_depenses" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px; align-items: start;">
        
        {{-- Formulaire --}}
        <div class="card animate">
            <div style="height:4px; background:linear-gradient(90deg,#e74c3c,#c0392b);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                <strong><i class="fas fa-plus"></i> Ajouter Dépense</strong>
            </div>
            <div style="padding:22px;">
                <form action="{{ route('financier.depense') }}" method="POST">
                    @csrf

                    {{-- Bénéficiaire --}}
                    <div style="margin-bottom:15px; padding:15px; background:#f8f9fa; border-radius:12px; border:1px solid #eee;">
                        <label class="field-label">Bénéficiaire *</label>
                        <select name="beneficiaire_aide_id" id="adherentSelect" class="form-control" style="margin-bottom:10px;">
                            <option value="">-- Choisir un membre --</option>
                            @foreach($adherents as $adherent)
                            <option value="{{ $adherent->id }}">
                                {{ $adherent->nom }} {{ $adherent->prenom }} — {{ $adherent->matricule }}
                            </option>
                            @endforeach
                        </select>
                        <div>
                            <label class="field-label">Ou autre nom (si non membre)</label>
                            <input type="text" name="autre_nom" id="autreNomInput" class="form-control"
                                   placeholder="Nom complet...">
                        </div>
                    </div>

                    {{-- Catégorie --}}
                    <div style="margin-bottom:15px;">
                        <label class="field-label">Catégorie de dépense *</label>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                            <label id="catAide" onclick="selectCategorie('aide')"
                                   style="border:2px solid #e8edf2; border-radius:10px; padding:12px; cursor:pointer; text-align:center; transition:0.3s;">
                                <input type="radio" name="categorie" value="aide" style="display:none;">
                                <div style="font-size:22px;">🎁</div>
                                <div style="font-size:12px; font-weight:700;">Aide</div>
                            </label>
                            <label id="catAutre" onclick="selectCategorie('autre')"
                                   style="border:2px solid #2e75b6; background:#eef4fd; border-radius:10px; padding:12px; cursor:pointer; text-align:center; transition:0.3s;">
                                <input type="radio" name="categorie" value="autre" checked style="display:none;">
                                <div style="font-size:22px;">📋</div>
                                <div style="font-size:12px; font-weight:700;">Autre Dépense</div>
                            </label>
                        </div>
                    </div>

                    {{-- Aide --}}
                    <div id="aideSelector" style="display:none; margin-bottom:15px;">
                        <label class="field-label">Type d'aide / Aide concernée *</label>
                        <select name="type_aide" id="typeAideSelect" class="form-control" onchange="updateMontantFromType(this)">
                            <option value="">-- Choisir le type d'aide --</option>
                            @foreach($typesAide as $val => $label)
                                <option value="{{ $val }}" data-montant="{{ $montantsAides[$val] ?? 0 }}">
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        
                        {{-- On garde aide_id caché ou optionnel si une campagne active existe --}}
                        <div id="activeAideDiv" style="margin-top:10px; display:none;">
                            <label class="field-label" style="font-size:10px; color:#2e75b6;">Campagne active correspondante (Optionnel)</label>
                            <select name="aide_id" id="aideSelect" class="form-control">
                                <option value="">-- Utiliser une campagne spécifique --</option>
                                @foreach($aides as $aide)
                                    <option value="{{ $aide->id }}" data-type="{{ $aide->type }}" style="display:none;">
                                        {{ $aide->titre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Paiement --}}
                        <div style="margin-top:15px; display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                            <div>
                                <label class="field-label">Mode de paiement</label>
                                <select name="mode_paiement_fin" id="modePaiement" class="form-control" onchange="toggleChequeField()">
                                    <option value="especes">💵 Espèces</option>
                                    <option value="cheque">🏦 Chèque</option>
                                </select>
                            </div>
                            <div id="chequeField" style="display:none;">
                                <label class="field-label">N° chèque</label>
                                <input type="text" name="numero_cheque_fin" class="form-control" placeholder="CHQ-...">
                            </div>
                        </div>

                        {{-- Estivage --}}
                        <div id="estivageOptions" style="display:none; margin-top:15px; padding:15px; background:#eafaf1; border-radius:12px; border:1px solid #d1f2eb;">
                            <div style="font-weight:700; color:#16a085; margin-bottom:12px; font-size:12px;">🏖️ Détails Estivage</div>
                            <div style="margin-bottom:12px;">
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                    <label id="typeArgent" onclick="selectEstivageType('argent')"
                                           style="border:2px solid #27ae60; background:#edfaf1; border-radius:10px; padding:10px; cursor:pointer; text-align:center;">
                                        <input type="radio" name="estivage_type" value="argent" checked style="display:none;">
                                        <div style="font-size:12px; font-weight:700;">Espèces</div>
                                    </label>
                                    <label id="typeAppartement" onclick="selectEstivageType('appartement')"
                                           style="border:2px solid #e8edf2; border-radius:10px; padding:10px; cursor:pointer; text-align:center;">
                                        <input type="radio" name="estivage_type" value="appartement" style="display:none;">
                                        <div style="font-size:12px; font-weight:700;">Appartement</div>
                                    </label>
                                </div>
                            </div>
                            <div id="appartementOptions" style="display:none;">
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                    <div>
                                        <label class="field-label">Ville</label>
                                        <select name="estivage_ville" class="form-control">
                                            <option value="">-- Ville --</option>
                                            @php $villes = \App\Models\Parametre::getJson('villes_estivage', []); @endphp
                                            @foreach($villes as $ville)
                                            <option value="{{ $ville['nom'] }}">{{ $ville['nom'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="field-label">Mois</label>
                                        <select name="estivage_mois" class="form-control">
                                            <option value="">-- Mois --</option>
                                            @php $mois = \App\Models\Parametre::getJson('mois_estivage', []); @endphp
                                            @foreach($mois as $m)
                                            <option value="{{ $m }}">{{ $m }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Autre --}}
                    <div id="autreSubDiv" style="margin-bottom:15px;">
                        <label class="field-label">Sous-catégorie</label>
                        <select name="sous_categorie" class="form-control" onchange="toggleAutreChamp(this)">
                            <option value="evenement">📅 Événement</option>
                            <option value="achat">🛒 Achat</option>
                            <option value="salaire">👔 Salaire</option>
                            <option value="loyer">🏢 Loyer</option>
                            <option value="autre_libre">✏️ Autre (préciser)</option>
                        </select>
                        <div id="autreLibreDiv" style="display:none; margin-top:10px;">
                            <input type="text" name="autre_libre" class="form-control" placeholder="Préciser la nature...">
                        </div>
                    </div>

                    {{-- Titre --}}
                    <div style="display:grid; grid-template-columns:2fr 1fr; gap:15px; margin-bottom:15px;">
                        <div>
                            <label class="field-label">Titre de la dépense *</label>
                            <input type="text" name="titre" id="depenseTitre" class="form-control" required placeholder="Ex: Aide Mariage M. X">
                        </div>
                        <div>
                            <label class="field-label">Montant (DH) *</label>
                            <input type="number" name="montant" id="montantGlobal" class="form-control"
                                   step="0.01" required style="font-weight:700; color:#c0392b;" placeholder="0.00">
                            <div id="maxAmountMsg" style="font-size:10px; color:#e74c3c; margin-top:4px; display:none;">
                                <i class="fas fa-exclamation-triangle"></i> Max: <span id="maxValSpan">0</span> DH
                            </div>
                        </div>
                    </div>

                    {{-- Date --}}
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                        <div>
                            <label class="field-label">Date *</label>
                            <input type="date" name="date_depense" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div>
                            <label class="field-label">Description (Optionnel)</label>
                            <textarea name="description" class="form-control" rows="1" placeholder="Notes..."></textarea>
                        </div>
                    </div>

                    {{-- Soumission --}}
                    <button type="submit" style="width:100%; padding:14px; background:linear-gradient(135deg,#e74c3c,#c0392b); border:none; border-radius:12px; color:white; font-size:15px; font-weight:700; cursor:pointer; box-shadow:0 4px 15px rgba(231,76,60,0.2); transition:0.3s;">
                        <i class="fas fa-save"></i> Enregistrer la Dépense
                    </button>
                </form>
            </div>
        </div>

        {{-- Historique --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8; display:flex; justify-content:space-between; align-items:center;">
                <strong style="color:#1a3a5c;"><i class="fas fa-history"></i> Dernières Dépenses</strong>
                <span class="badge badge-info">{{ count($dernieresDepenses) }} récentes</span>
            </div>
            <div style="max-height:600px; overflow-y:auto;">
                @forelse($dernieresDepenses as $depense)
                <div style="padding:15px 20px; border-bottom:1px solid #f5f7fa; display:flex; align-items:center; gap:15px; transition:0.2s;" onmouseover="this.style.background='#fcfdfe'" onmouseout="this.style.background='white'">
                    <div style="width:40px; height:40px; border-radius:10px; background:{{ $depense->categorie === 'aide' ? '#fdf0ee' : '#eef4fd' }}; display:flex; align-items:center; justify-content:center; color:{{ $depense->categorie === 'aide' ? '#e74c3c' : '#2e75b6' }}; font-size:18px;">
                        <i class="fas {{ $depense->categorie === 'aide' ? 'fa-gift' : 'fa-receipt' }}"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:3px;">
                            <strong style="color:#1a3a5c; font-size:13px;">{{ $depense->titre }}</strong>
                            <strong style="color:#e74c3c; font-size:13px;">- {{ number_format($depense->montant, 2) }} DH</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:11px; color:#aaa;">
                            <span>{{ $depense->date_depense->format('d/m/Y') }} • {{ ucfirst($depense->categorie) }}</span>
                            <span>Par: {{ $depense->auteur->nom ?? 'Système' }}</span>
                        </div>
                    </div>
                    <form action="{{ route('financier.depense.delete', $depense) }}" method="POST" onsubmit="return confirm('Supprimer cette dépense ?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:none; border:none; color:#ddd; cursor:pointer;" onmouseover="this.style.color='#e74c3c'" onmouseout="this.style.color='#ddd'">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#aaa;">
                    <i class="fas fa-folder-open" style="font-size:30px; display:block; margin-bottom:10px;"></i>
                    Aucune dépense enregistrée
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

    {{-- Prêts --}}
    <div id="content_prets" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px; align-items: start;">

            {{-- Création --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#f39c12,#e67e22);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-plus" style="color:#f39c12;"></i>
                        Nouveau Prêt
                    </strong>
                </div>
                <div style="padding:22px;">
                    <form action="{{ route('financier.pret') }}" method="POST">
                        @csrf
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Adhérent *</label>
                            <select name="adherent_id" class="form-control" required>
                                <option value="">-- Choisir --</option>
                                @foreach($adherents as $adherent)
                                <option value="{{ $adherent->id }}">
                                    {{ $adherent->nom }} {{ $adherent->prenom }} — {{ $adherent->matricule }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label class="field-label">Montant Total (DH) *</label>
                                <input type="number" name="montant_total" class="form-control"
                                    required min="0" step="0.01" placeholder="0.00"
                                    oninput="calcEcheance()">
                            </div>
                            <div>
                                <label class="field-label">Nb Échéances *</label>
                                <input type="number" name="nb_echeances" id="nbEcheances"
                                    class="form-control" required min="1" value="1"
                                    oninput="calcEcheance()">
                            </div>
                        </div>
                        <div style="margin-bottom:15px; padding:12px; background:#f8faff;
                            border-radius:10px; text-align:center;">
                            <div style="font-size:11px; color:#888;">Montant par échéance</div>
                            <div style="font-size:20px; font-weight:800; color:#1a3a5c;" id="echeancePreview">0 DH</div>
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Date début *</label>
                            <input type="date" name="date_debut" class="form-control"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"
                                placeholder="Remarques..."></textarea>
                        </div>
                        <button type="submit" style="width:100%; padding:12px;
                            background:linear-gradient(135deg,#c0392b,#f39c12);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-plus"></i> Créer le Prêt
                        </button>
                    </form>
                </div>
            </div>

            {{-- Liste --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#f39c12,#e67e22);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-hand-holding-usd" style="color:#f39c12;"></i>
                        Prêts ({{ $prets->total() }})
                    </strong>
                </div>
                <div style="max-height:500px; overflow-y:auto;">
                    @forelse($prets as $pret)
                    <div style="padding:15px 20px; border-bottom:1px solid #f5f7fa;">
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                            <div style="width:36px; height:36px; border-radius:50%;
                                background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                display:flex; align-items:center; justify-content:center;
                                color:white; font-size:13px; font-weight:700; flex-shrink:0;">
                                {{ strtoupper(substr($pret->adherent->prenom ?? 'A',0,1)) }}
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                    {{ $pret->adherent->prenom ?? '—' }} {{ $pret->adherent->nom ?? '' }}
                                </div>
                                <div style="font-size:11px; color:#aaa;">
                                    {{ $pret->nb_echeances }} échéances de {{ number_format($pret->montant_echeance, 0) }} DH
                                </div>
                            </div>
                            <span class="badge badge-{{ $pret->statut_badge }}">{{ ucfirst($pret->statut) }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:5px;">
                            <span style="color:#888;">Remboursé: <strong>{{ number_format($pret->montant_rembourse, 0) }} DH</strong></span>
                            <span style="color:#e74c3c;">Restant: <strong>{{ number_format($pret->montant_restant, 0) }} DH</strong></span>
                        </div>
                        <div style="height:6px; background:#f0f4f8; border-radius:10px; overflow:hidden; margin-bottom:8px;">
                            <div style="height:100%; width:{{ $pret->pourcentage_rembourse }}%;
                                background:linear-gradient(90deg,#27ae60,#2ecc71); border-radius:10px;"></div>
                        </div>
                        @if($pret->statut === 'en_cours')
                        <button onclick="showRemboursement({{ $pret->id }})"
                            style="font-size:11px; color:#2e75b6; background:none;
                            border:none; cursor:pointer; font-weight:600;">
                            + Ajouter remboursement
                        </button>
                        <div id="remb_{{ $pret->id }}" style="display:none; margin-top:8px;">
                            <form action="{{ route('financier.remboursement', $pret) }}" method="POST">
                                @csrf
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px;">
                                    <input type="number" name="montant" class="form-control"
                                        placeholder="Montant" style="font-size:12px; padding:8px;">
                                    <input type="date" name="date_remboursement" class="form-control"
                                        value="{{ date('Y-m-d') }}" style="font-size:12px; padding:8px;">
                                </div>
                                <select name="mode_paiement" class="form-control"
                                    style="font-size:12px; padding:8px; margin-bottom:8px;">
                                    <option value="especes">💵 Espèces</option>
                                    <option value="cheque">🏦 Chèque</option>
                                </select>
                                <button type="submit" class="btn btn-success btn-sm" style="width:100%;">
                                    Enregistrer
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div style="text-align:center; padding:30px; color:#aaa;">Aucun prêt</div>
                    @endforelse
                </div>
                <div style="padding:12px 20px; border-top:1px solid #f0f4f8;">
                    {{ $prets->links() }}
                </div>
            </div>

        </div>
    </div>

    {{-- Agents --}}
    <div id="content_agents" style="display:none;">
        <div style="display:grid; grid-template-columns:1fr 2fr; gap:25px; align-items: start;">

            {{-- Ajout --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:32px; height:32px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                        border-radius:8px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-plus" style="color:white; font-size:13px;"></i>
                    </div>
                    <strong style="color:#1a3a5c;">Ajouter Agent</strong>
                </div>
                <div style="padding:22px;">
                    <form action="{{ route('financier.agent') }}" method="POST">
                        @csrf
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                            <div>
                                <label class="field-label">Prénom</label>
                                <input type="text" name="prenom" class="form-control" placeholder="Prénom">
                            </div>
                            <div>
                                <label class="field-label">Nom *</label>
                                <input type="text" name="nom" class="form-control" placeholder="Nom" required>
                            </div>
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Matricule *</label>
                            <input type="text" name="matricule" class="form-control"
                                placeholder="MAT-001" required>
                        </div>

                        {{-- Argent --}}
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Montant (DH) *</label>
                            <div style="position:relative;">
                                <input type="number" name="montant" class="form-control"
                                    required min="0" step="0.01" placeholder="0.00"
                                    style="padding-right:40px; font-weight:700; color:#8e44ad;">
                                <span style="position:absolute; right:12px; top:50%;
                                    transform:translateY(-50%); color:#8e44ad;
                                    font-size:12px; font-weight:700;">DH</span>
                            </div>
                            <div style="font-size:11px; color:#f39c12; margin-top:4px;">
                                ⚠️ Pour traçabilité uniquement
                            </div>
                        </div>

                        <div style="margin-bottom:12px;">
                            <label class="field-label">Type opération</label>
                            <input type="text" name="type_operation" class="form-control"
                                placeholder="Ex: Paiement, Prime...">
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="field-label">Date *</label>
                            <input type="date" name="date_operation" class="form-control"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Note</label>
                            <textarea name="note" class="form-control" rows="2"
                                placeholder="Remarques..."></textarea>
                        </div>
                        <button type="submit"
                            style="width:100%; padding:12px;
                            background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer;
                            box-shadow:0 4px 12px rgba(142,68,173,0.35);">
                            <i class="fas fa-plus-circle"></i> Ajouter Agent
                        </button>
                    </form>
                </div>
            </div>

            {{-- Suivi --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; justify-content:space-between;">
                    <strong style="color:#1a3a5c;">
                        <i class="fas fa-user-tie" style="color:#8e44ad;"></i>
                        Agents
                    </strong>
                    <span style="font-size:11px; color:#aaa; font-style:italic;">
                        ⚠️ N'affecte pas le budget
                    </span>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Agent</th>
                                <th>Montant</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($agents as $agent)
                            <tr>
                                <td>
                                    <div style="font-weight:700; color:#1a3a5c;">{{ $agent->nom }} {{ $agent->prenom }}</div>
                                    <div style="font-size:10px; color:#aaa;">{{ $agent->matricule }} • {{ $agent->type_operation }}</div>
                                </td>
                                <td><strong style="color:#8e44ad;">{{ number_format($agent->montant, 2) }} DH</strong></td>
                                <td>{{ $agent->date_operation->format('d/m/Y') }}</td>
                                <td>
                                    <form action="{{ route('financier.agent.delete', $agent) }}"
                                        method="POST" onsubmit="return confirm('Supprimer?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="background:none; border:none; color:#ddd; cursor:pointer;" onmouseover="this.style.color='#e74c3c'" onmouseout="this.style.color='#ddd'">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="text-align:center; padding:30px; color:#aaa;">Aucun agent</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div style="padding:12px 20px; border-top:1px solid #f0f4f8;">
                    {{ $agents->links() }}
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
            color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 4px 15px rgba(231,76,60,0.3); }
            50% { box-shadow: 0 4px 25px rgba(231,76,60,0.6); }
        }
    </x-slot>

    <x-slot name="scripts">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Initialisation
            document.addEventListener('DOMContentLoaded', function() {
                toggleChequeField();
                handleBeneficiaryState();
                initAideCampaigns();
            });

            // Bénéficiaire
            function handleBeneficiaryState() {
                const select = document.getElementById('adherentSelect');
                const autreInput = document.getElementById('autreNomInput');
                
                if (select) {
                    select.addEventListener('change', function() {
                        if (this.value) {
                            autreInput.value = '';
                            autreInput.disabled = true;
                            autreInput.style.opacity = '0.5';
                        } else {
                            autreInput.disabled = false;
                            autreInput.style.opacity = '1';
                        }
                        updateDepenseTitle();
                    });
                }
                
                if (autreInput) {
                    autreInput.addEventListener('input', updateDepenseTitle);
                }
            }

            // Catégorie
            function selectCategorie(cat) {
                const isAide = cat === 'aide';
                const radio = document.querySelector(`input[name="categorie"][value="${cat}"]`);
                if (radio) radio.checked = true;

                // UI Feedback
                document.getElementById('catAide').style.borderColor = isAide ? '#2e75b6' : '#e8edf2';
                document.getElementById('catAide').style.background = isAide ? '#eef4fd' : 'white';
                document.getElementById('catAutre').style.borderColor = !isAide ? '#2e75b6' : '#e8edf2';
                document.getElementById('catAutre').style.background = !isAide ? '#eef4fd' : 'white';

                // Visibility
                document.getElementById('aideSelector').style.display = isAide ? 'block' : 'none';
                document.getElementById('autreSubDiv').style.display = isAide ? 'none' : 'block';
                
                updateDepenseTitle();
            }

            function updateMontantFromType(select) {
                const option = select.options[select.selectedIndex];
                const maxMontant = parseFloat(option.getAttribute('data-montant')) || 0;
                const type = option.value;

                // Clear Montant Field by default
                const montantField = document.getElementById('montantGlobal');
                montantField.value = '';
                
                // Update Max Amount Warning
                const maxMsg = document.getElementById('maxAmountMsg');
                const maxSpan = document.getElementById('maxValSpan');
                if (maxMsg && type) {
                    maxMsg.style.display = 'block';
                    maxSpan.textContent = maxMontant.toLocaleString('fr-MA');
                    montantField.setAttribute('max', maxMontant);
                } else if (maxMsg) {
                    maxMsg.style.display = 'none';
                }

                // Show/Hide Estivage Options
                const estivageDiv = document.getElementById('estivageOptions');
                if (estivageDiv) {
                    estivageDiv.style.display = (type === 'estivage') ? 'block' : 'none';
                }

                // Filter Active Campaigns
                const campaignSelect = document.getElementById('aideSelect');
                const campaignDiv = document.getElementById('activeAideDiv');
                let foundCampaign = false;

                if (campaignSelect) {
                    Array.from(campaignSelect.options).forEach(opt => {
                        if (opt.value === "") return;
                        const optType = opt.getAttribute('data-type');
                        if (optType === type) {
                            opt.style.display = 'block';
                            foundCampaign = true;
                        } else {
                            opt.style.display = 'none';
                        }
                    });
                    campaignSelect.value = ""; // Reset
                    campaignDiv.style.display = foundCampaign ? 'block' : 'none';
                }

                updateDepenseTitle();
            }

            // Real-time amount validation
            document.getElementById('montantGlobal').addEventListener('input', function() {
                const max = parseFloat(this.getAttribute('max'));
                const val = parseFloat(this.value);
                if (max && val > max) {
                    this.style.borderColor = '#e74c3c';
                    this.style.backgroundColor = '#fdf0ee';
                    document.getElementById('maxAmountMsg').style.fontWeight = 'bold';
                    document.getElementById('maxAmountMsg').style.fontSize = '12px';
                } else {
                    this.style.borderColor = '#e8edf2';
                    this.style.backgroundColor = '#fafbfd';
                    document.getElementById('maxAmountMsg').style.fontWeight = 'normal';
                    document.getElementById('maxAmountMsg').style.fontSize = '10px';
                }
            });

            function toggleAutreChamp(select) {
                const div = document.getElementById('autreLibreDiv');
                if (div) div.style.display = (select.value === 'autre_libre') ? 'block' : 'none';
                updateDepenseTitle();
            }

            /**
             * AUTOMATIC TITLING
             */
            function updateDepenseTitle() {
                const titleInput = document.getElementById('depenseTitre');
                const cat = document.querySelector('input[name="categorie"]:checked').value;
                const adherentSelect = document.getElementById('adherentSelect');
                const autreNom = document.getElementById('autreNomInput').value;
                
                let beneficiaire = "";
                if (adherentSelect.value) {
                    beneficiaire = adherentSelect.options[adherentSelect.selectedIndex].text.split(' — ')[0];
                } else if (autreNom) {
                    beneficiaire = autreNom;
                }

                if (cat === 'aide') {
                    const typeSelect = document.getElementById('typeAideSelect');
                    const typeLabel = typeSelect.options[typeSelect.selectedIndex].text.split(' (')[0];
                    if (typeSelect.value) {
                        titleInput.value = `${typeLabel} - ${beneficiaire || '...'}`;
                    }
                } else {
                    const subCat = document.getElementsByName('sous_categorie')[0];
                    const subLabel = subCat.options[subCat.selectedIndex].text.split(' ')[1] || subCat.options[subCat.selectedIndex].text;
                    titleInput.value = `${subLabel} - ${beneficiaire || '...'}`;
                }
            }

            /**
             * PAYMENT LOGIC
             */
            function toggleChequeField() {
                const mode = document.getElementById('modePaiement').value;
                const div = document.getElementById('chequeField');
                if (div) div.style.display = (mode === 'cheque') ? 'block' : 'none';
            }

            function selectEstivageType(type) {
                const isAppart = type === 'appartement';
                const input = document.querySelector(`input[name="estivage_type"][value="${type}"]`);
                if (input) input.checked = true;

                document.getElementById('typeArgent').style.borderColor = !isAppart ? '#27ae60' : '#e8edf2';
                document.getElementById('typeArgent').style.background = !isAppart ? '#edfaf1' : 'white';
                document.getElementById('typeAppartement').style.borderColor = isAppart ? '#16a085' : '#e8edf2';
                document.getElementById('typeAppartement').style.background = isAppart ? '#eafaf1' : 'white';
                document.getElementById('appartementOptions').style.display = isAppart ? 'block' : 'none';
            }

            /**
             * TABS LOGIC
             */
            function showTab(tab) {
                const tabs = ['budget', 'depenses', 'prets', 'agents'];
                tabs.forEach(t => {
                    const content = document.getElementById('content_' + t);
                    const btn = document.getElementById('tab_' + t);
                    if (content) content.style.display = 'none';
                    if (btn) {
                        btn.style.background = 'transparent';
                        btn.style.color = '#888';
                    }
                });
                const activeContent = document.getElementById('content_' + tab);
                const activeBtn = document.getElementById('tab_' + tab);
                if (activeContent) activeContent.style.display = 'block';
                if (activeBtn) {
                    activeBtn.style.background = 'linear-gradient(135deg,#1a3a5c,#2e75b6)';
                    activeBtn.style.color = 'white';
                }
            }

            function showRemboursement(id) {
                const div = document.getElementById('remb_' + id);
                if (div) div.style.display = (div.style.display === 'none' ? 'block' : 'none');
            }

            function calcEcheance() {
                const montantField = document.querySelector('[name="montant_total"]');
                const nbField = document.getElementById('nbEcheances');
                const montant = parseFloat(montantField ? montantField.value : 0) || 0;
                const nb = parseInt(nbField ? nbField.value : 1) || 1;
                const preview = document.getElementById('echeancePreview');
                if (preview) {
                    preview.textContent = (montant / nb).toLocaleString('fr-MA', {minimumFractionDigits:2}) + ' DH';
                }
            }

            /**
             * CAMPAIGN FILTERING INITIALIZATION
             */
            function initAideCampaigns() {
                const typeSelect = document.getElementById('typeAideSelect');
                if (typeSelect && typeSelect.value) {
                    updateMontantFromType(typeSelect);
                }
            }

        // Chart dépenses par catégorie
        @php
            $cats = ['aide'=>'Aides','evenement'=>'Événements','achat'=>'Achats',
                     'salaire'=>'Salaires','loyer'=>'Loyer','autre'=>'Autre'];
        @endphp
        new Chart(document.getElementById('depensesChart'), {
            type: 'doughnut',
            data: {
                labels: [
                    @foreach($cats as $key => $label)
                    '{{ $label }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($cats as $key => $label)
                        {{ $depensesParCategorie[$key] ?? 0 }},
                        @endforeach
                    ],
                    backgroundColor: [
                        '#2e75b6','#8e44ad','#27ae60',
                        '#f39c12','#e74c3c','#888'
                    ],
                    borderColor: 'white',
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color:'#555', padding:12, font:{size:11}, usePointStyle:true }
                    },
                    tooltip: {
                        backgroundColor: '#1a3a5c',
                        callbacks: {
                            label: (c) => ` ${c.label}: ${c.parsed.toLocaleString('fr-MA')} DH`
                        }
                    }
                },
                cutout: '60%',
            }
        });
        </script>
    </x-slot>

</x-app-layout>
