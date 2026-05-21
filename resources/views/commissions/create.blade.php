<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-plus-circle" style="color:#7ab8f5;"></i> Nouvelle Commission
    </x-slot>
    <x-slot name="subtitle">Créer une nouvelle commission</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('commissions.index') }}" class="btn btn-sm"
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

    <form action="{{ route('commissions.store') }}" method="POST">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Colonne gauche --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Infos --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6,#7ab8f5);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-info-circle" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Informations</div>
                            <div style="font-size:11px; color:#aaa;">Détails de la commission</div>
                        </div>
                    </div>
                    <div style="padding:25px;">

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Nom <span style="color:#e74c3c;">*</span></label>
                            <input type="text" name="nom" class="form-control"
                                value="{{ old('nom') }}" required
                                placeholder="Ex: Commission Sociale 2025">
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:18px;">
                            <div>
                                <label class="field-label">Type <span style="color:#e74c3c;">*</span></label>
                                <select name="type" id="type" class="form-control" required onchange="checkAutreType()">
                                    <option value="">-- Choisir --</option>
                                    <option value="sociale" {{ old('type')=='sociale'?'selected':'' }}>🤝 Sociale</option>
                                    <option value="culturelle" {{ old('type')=='culturelle'?'selected':'' }}>🎭 Culturelle</option>
                                    <option value="financiere" {{ old('type')=='financiere'?'selected':'' }}>💰 Financière</option>
                                    <option value="sportive" {{ old('type')=='sportive'?'selected':'' }}>⚽ Sportive</option>
                                    <option value="autre" {{ old('type')=='autre'?'selected':'' }}>📋 Autre</option>
                                </select>
                            </div>
                            <div id="autreTypeDiv" style="display:none;">
                                <label class="field-label">Préciser</label>
                                <input type="text" name="autre_type" class="form-control"
                                    value="{{ old('autre_type') }}"
                                    placeholder="Ex: Commission RH...">
                            </div>
                        </div>

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                placeholder="Rôle et objectifs de la commission...">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="field-label">Statut</label>
                            <select name="statut" class="form-control">
                                <option value="active">✅ Active</option>
                                <option value="inactive">❌ Inactive</option>
                            </select>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Colonne droite --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Président --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#c0392b,#e67e22,#f39c12);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#c0392b,#f39c12);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <span style="font-size:18px;">👑</span>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Président</div>
                            <div style="font-size:11px; color:#aaa;">Responsable de la commission</div>
                        </div>
                    </div>
                    <div style="padding:25px;">
                        <label class="field-label">Choisir le président <span style="color:#e74c3c;">*</span></label>
                        <select name="president_id" id="presidentSelect" class="form-control" required
                            onchange="updatePresidentPreview()">
                            <option value="">-- Sélectionner --</option>
                            @foreach($adherents as $adherent)
                            <option value="{{ $adherent->id }}"
                                data-nom="{{ $adherent->nom }} {{ $adherent->prenom }}"
                                data-matricule="{{ $adherent->matricule }}"
                                {{ old('president_id') == $adherent->id ? 'selected' : '' }}>
                                {{ $adherent->nom }} {{ $adherent->prenom }} — {{ $adherent->matricule }}
                            </option>
                            @endforeach
                        </select>

                        {{-- Preview --}}
                        <div id="presidentPreview" style="display:none; margin-top:15px;
                            padding:14px; background:linear-gradient(135deg,#fffbf5,#fef9ee);
                            border:1px solid #fde8a0; border-radius:12px;
                            display:flex; align-items:center; gap:12px;">
                            <div style="width:44px; height:44px; border-radius:50%;
                                background:linear-gradient(135deg,#c0392b,#f39c12);
                                display:flex; align-items:center; justify-content:center;
                                font-size:18px; flex-shrink:0;">
                                👑
                            </div>
                            <div>
                                <div style="font-size:10px; color:#888; text-transform:uppercase; letter-spacing:1px;">Président sélectionné</div>
                                <div style="font-weight:700; color:#1a3a5c; font-size:14px;" id="presidentNom">—</div>
                                <div style="font-size:11px; color:#aaa;" id="presidentMatricule">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Membres --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-users" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Membres initiaux</div>
                            <div style="font-size:11px; color:#aaa;">Optionnel — vous pouvez ajouter plus tard</div>
                        </div>
                    </div>
                    <div style="padding:25px;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                            <label class="field-label" style="margin:0;">Sélectionner des membres</label>
                            <span style="font-size:11px; color:#8e44ad; font-weight:600;"
                                id="membresCount">0 sélectionné(s)</span>
                        </div>
                        <div style="border:1.5px solid #e8edf2; border-radius:12px; overflow:hidden;
                            max-height:250px; overflow-y:auto;">
                            @foreach($adherents as $adherent)
                            <label style="display:flex; align-items:center; gap:12px; padding:10px 15px;
                                cursor:pointer; transition:all 0.2s; background:white; border-bottom:1px solid #f5f7fa;"
                                onmouseover="this.style.background='#f8faff'"
                                onmouseout="this.style.background='white'">
                                <input type="checkbox" name="membres[]" value="{{ $adherent->id }}"
                                    style="width:16px; height:16px; accent-color:#8e44ad; cursor:pointer;"
                                    onchange="updateMembresCount()">
                                <div style="width:32px; height:32px; border-radius:50%;
                                    background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                                    display:flex; align-items:center; justify-content:center;
                                    color:white; font-size:13px; flex-shrink:0;">
                                    {{ strtoupper(substr($adherent->prenom,0,1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                        {{ $adherent->nom }} {{ $adherent->prenom }}
                                    </div>
                                    <div style="font-size:11px; color:#aaa;">{{ $adherent->matricule }}</div>
                                </div>
                            </label>
                            @endforeach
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
                    <i class="fas fa-save"></i> &nbsp; Créer la Commission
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
        function checkAutreType() {
            document.getElementById('autreTypeDiv').style.display =
                document.getElementById('type').value === 'autre' ? 'block' : 'none';
        }

        function updatePresidentPreview() {
            const select = document.getElementById('presidentSelect');
            const option = select.options[select.selectedIndex];
            const preview = document.getElementById('presidentPreview');

            if(select.value) {
                preview.style.display = 'flex';
                document.getElementById('presidentNom').textContent = option.dataset.nom;
                document.getElementById('presidentMatricule').textContent = option.dataset.matricule;
            } else {
                preview.style.display = 'none';
            }
        }

        function updateMembresCount() {
            const count = document.querySelectorAll('input[name="membres[]"]:checked').length;
            document.getElementById('membresCount').textContent = count + ' sélectionné(s)';
        }
        </script>
    </x-slot>

</x-app-layout>
