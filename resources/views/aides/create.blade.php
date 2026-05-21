<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-plus-circle" style="color:#7ab8f5;"></i> Nouvelle Aide
    </x-slot>
    <x-slot name="subtitle">Créer une nouvelle aide sociale</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('aides.index') }}" class="btn btn-sm"
            style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </x-slot>

    @if($errors->any())
        <div class="alert alert-danger animate">
            <i class="fas fa-exclamation-circle"></i>
            <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
    @endif

    <form action="{{ route('aides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Colonne gauche --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Informations --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6,#7ab8f5);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-info-circle" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Informations de l'Aide</div>
                            <div style="font-size:11px; color:#aaa;">Détails généraux</div>
                        </div>
                    </div>
                    <div style="padding:25px;">

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Titre <span style="color:#e74c3c;">*</span></label>
                            <input type="text" name="titre" class="form-control"
                                value="{{ old('titre') }}" required
                                placeholder="Ex: Aide Rentrée Scolaire 2025">
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:18px;">
                            <div>
                                <label class="field-label">Type <span style="color:#e74c3c;">*</span></label>
                                <select name="type_aide" id="type_aide" class="form-control" required onchange="checkAutre()">
                                    <option value="">-- Choisir --</option>
                                    <option value="entree_scolaire">🎒 Entrée Scolaire</option>
                                    <option value="hajj">🕌 Hajj</option>
                                    <option value="naissance">👶 Naissance</option>
                                    <option value="mariage">💍 Mariage</option>
                                    <option value="deces">🖤 Décès</option>
                                    <option value="panier_ramadan">🌙 Panier Ramadan</option>
                                    <option value="estivage">🏖️ Estivage</option>
                                    <option value="pret">💰 Prêt</option>
                                    <option value="autre">📋 Autre</option>
                                </select>
                            </div>
                            <div id="autreDiv" style="display:none;">
                                <label class="field-label">Préciser</label>
                                <input type="text" name="autre_description" class="form-control"
                                    placeholder="Ex: Aide transport...">
                            </div>
                        </div>

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Conditions et détails..."></textarea>
                        </div>

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Montant (DH) <span style="color:#e74c3c;">*</span></label>
                            <div style="position:relative;">
                                <input type="number" name="montant_fixe" class="form-control"
                                    value="{{ old('montant_fixe') }}" required min="0" step="0.01"
                                    placeholder="Ex: 1500"
                                    style="padding-right:50px; font-size:18px; font-weight:700; color:#1a3a5c;">
                                <span style="position:absolute; right:14px; top:50%; transform:translateY(-50%);
                                    font-weight:700; color:#27ae60;">DH</span>
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:18px;">
                            <div>
                                <label class="field-label">Statut</label>
                                <select name="statut" class="form-control">
                                    <option value="ouvert">✅ Ouvert</option>
                                    <option value="ferme">🔒 Fermé</option>
                                </select>
                            </div>
                            <div>
                                <label class="field-label">Date limite</label>
                                <input type="date" name="date_limite" class="form-control">
                            </div>
                        </div>

                        <div>
                            <label class="field-label">Max bénéficiaires</label>
                            <input type="number" name="max_beneficiaires" class="form-control"
                                placeholder="∞ Illimité" min="1">
                        </div>

                    </div>
                </div>

            </div>

            {{-- Colonne droite --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Photo --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-image" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Photo de l'Aide</div>
                            <div style="font-size:11px; color:#aaa;">Image illustrative</div>
                        </div>
                    </div>
                    <div style="padding:25px;">
                        <div id="photoPreviewDiv" style="display:none; margin-bottom:15px; text-align:center;">
                            <img id="photoPreviewImg" style="width:100%; max-height:200px;
                                object-fit:cover; border-radius:12px;
                                box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                        </div>
                        <div style="border:2px dashed #8e44ad; border-radius:12px; padding:25px;
                            text-align:center; cursor:pointer; transition:all 0.3s;"
                            onclick="document.getElementById('photoInput').click()"
                            onmouseover="this.style.background='#fdf8ff'; this.style.borderStyle='solid'"
                            onmouseout="this.style.background='white'; this.style.borderStyle='dashed'">
                            <i class="fas fa-cloud-upload-alt" style="font-size:30px; color:#8e44ad; margin-bottom:10px; display:block;"></i>
                            <div style="font-weight:600; color:#1a3a5c; margin-bottom:4px;">Cliquer pour uploader</div>
                            <div style="font-size:11px; color:#aaa;">JPG, PNG — Max 2MB</div>
                        </div>
                        <input type="file" name="photo" id="photoInput" accept="image/*"
                            style="display:none;" onchange="previewAidePhoto(this)">
                        <div id="photoName" style="display:none; margin-top:8px; font-size:12px;
                            color:#27ae60; text-align:center;">
                            <i class="fas fa-check"></i> <span></span>
                        </div>
                    </div>
                </div>

                {{-- Mode distribution --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-share-alt" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Mode de Distribution</div>
                            <div style="font-size:11px; color:#aaa;">Comment distribuer?</div>
                        </div>
                    </div>
                    <div style="padding:25px;">

                        {{-- Annonce uniquement --}}
                        <input type="hidden" name="modes[]" value="annonce">

                        <div style="border:2px solid #27ae60; background:linear-gradient(135deg,#edfaf1,#f8fffb);
                            border-radius:14px; padding:20px; text-align:center;">
                            <div style="font-size:32px; margin-bottom:8px;">📢</div>
                            <div style="font-weight:700; color:#1a3a5c; font-size:15px; margin-bottom:6px;">
                                Annonce publique
                            </div>
                            <div style="font-size:12px; color:#888; line-height:1.6;">
                                L'aide sera visible pour tous les membres.<br>
                                Ils peuvent soumettre une demande.
                            </div>
                            <div style="margin-top:10px; display:inline-flex; align-items:center; gap:6px;
                                background:#27ae60; color:white; padding:5px 15px;
                                border-radius:20px; font-size:12px; font-weight:700;">
                                <i class="fas fa-check"></i> Mode sélectionné
                            </div>
                        </div>

                        {{-- Mode paiement --}}
                        <div style="margin-top:18px;">
                            <label class="field-label">Mode de paiement</label>
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                <label id="cardEspeces" onclick="selectPaiement('especes')"
                                    style="border:2px solid #2e75b6; background:linear-gradient(135deg,#eef4fd,#f8faff);
                                    border-radius:10px; padding:14px; cursor:pointer; text-align:center; transition:all 0.3s;">
                                    <input type="radio" name="mode_paiement" value="especes" checked style="display:none;">
                                    <div style="font-size:22px; margin-bottom:4px;">💵</div>
                                    <div style="font-size:12px; font-weight:700; color:#1a3a5c;">Espèces</div>
                                </label>
                                <label id="cardCheque" onclick="selectPaiement('cheque')"
                                    style="border:2px solid #e8edf2; border-radius:10px; padding:14px;
                                    cursor:pointer; text-align:center; transition:all 0.3s;">
                                    <input type="radio" name="mode_paiement" value="cheque" style="display:none;">
                                    <div style="font-size:22px; margin-bottom:4px;">🏦</div>
                                    <div style="font-size:12px; font-weight:700; color:#1a3a5c;">Chèque</div>
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    style="padding:18px; width:100%;
                    background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
                    border:none; border-radius:16px; color:white; font-size:16px;
                    font-weight:700; cursor:pointer; transition:all 0.3s;
                    box-shadow:0 6px 20px rgba(46,117,182,0.4);"
                    onmouseover="this.style.transform='translateY(-3px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-save"></i> &nbsp; Créer l'Aide
                </button>

            </div>
        </div>
    </form>

    <x-slot name="styles">
        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid #e8edf2; border-radius: 10px;
            font-size: 14px; color: #333; outline: none;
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
        function checkAutre() {
            const val = document.getElementById('type_aide').value;
            document.getElementById('autreDiv').style.display = val === 'autre' ? 'block' : 'none';
        }

        function previewAidePhoto(input) {
            if(input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photoPreviewImg').src = e.target.result;
                    document.getElementById('photoPreviewDiv').style.display = 'block';
                    document.getElementById('photoName').style.display = 'block';
                    document.getElementById('photoName').querySelector('span').textContent = input.files[0].name;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function selectPaiement(mode) {
            document.querySelector(`input[name="mode_paiement"][value="${mode}"]`).checked = true;
            const isEspeces = mode === 'especes';
            document.getElementById('cardEspeces').style.borderColor = isEspeces ? '#2e75b6' : '#e8edf2';
            document.getElementById('cardEspeces').style.background = isEspeces ? 'linear-gradient(135deg,#eef4fd,#f8faff)' : 'white';
            document.getElementById('cardCheque').style.borderColor = !isEspeces ? '#2e75b6' : '#e8edf2';
            document.getElementById('cardCheque').style.background = !isEspeces ? 'linear-gradient(135deg,#eef4fd,#f8faff)' : 'white';
        }
        </script>
    </x-slot>

</x-app-layout>
