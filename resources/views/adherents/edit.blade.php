<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-edit" style="color:#7ab8f5;"></i> Modifier Adhérent
    </x-slot>
    <x-slot name="subtitle">{{ $adherent->prenom }} {{ $adherent->nom }}</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('adherents.index') }}" class="btn btn-sm"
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

    <form action="{{ route('adherents.update', $adherent) }}" method="POST">
        @csrf @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Infos Personnelles --}}
            <div style="display:flex; flex-direction:column; gap:25px;">
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                    <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:10px;">
                        <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-user" style="color:white;"></i>
                        </div>
                        <strong style="color:#1a3a5c;">Informations Personnelles</strong>
                    </div>
                    <div style="padding:25px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label class="field-label">Nom *</label>
                                <input type="text" name="nom" class="form-control"
                                    value="{{ old('nom', $adherent->nom) }}" required>
                            </div>
                            <div>
                                <label class="field-label">Prénom *</label>
                                <input type="text" name="prenom" class="form-control"
                                    value="{{ old('prenom', $adherent->prenom) }}" required>
                            </div>
                        </div>
                        <div style="margin-bottom:15px;">
    <label class="field-label">Téléphone</label>
    <input type="text" name="telephone" class="form-control"
        value="{{ old('telephone', $adherent->telephone) }}" maxlength="10">
</div>

{{-- Personal email --}}
<div style="margin-bottom:15px;">
    <label class="field-label">Email personnel</label>
    <input type="email" name="email_personnelle" class="form-control"
        value="{{ old('email_personnelle', $adherent->email_personnelle) }}"
        placeholder="exemple@gmail.com">
</div>

<div>
    <label class="field-label">Adresse</label>
    <input type="text" name="adresse" class="form-control"
        value="{{ old('adresse', $adherent->adresse) }}">
</div>
                    </div>
                </div>
            </div>

            {{-- Infos Pro + Statut --}}
            <div style="display:flex; flex-direction:column; gap:25px;">
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                    <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:10px;">
                        <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-briefcase" style="color:white;"></i>
                        </div>
                        <strong style="color:#1a3a5c;">Informations Professionnelles</strong>
                    </div>
                    <div style="padding:25px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label class="field-label">Grade *</label>
                                <input type="text" name="grade" class="form-control"
                                    value="{{ old('grade', $adherent->grade) }}" required>
                            </div>
                            <div>
                                <label class="field-label">Échelle *</label>
                                <input type="number" name="echelle" class="form-control"
                                    value="{{ old('echelle', $adherent->echelle) }}"
                                    min="1" required id="echelle" oninput="updateCotisation()">
                            </div>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label class="field-label">Type *</label>
                                <select name="type" class="form-control" required>
                                    <option value="statutaire" {{ $adherent->type=='statutaire'?'selected':'' }}>Statutaire</option>
                                    <option value="detache" {{ $adherent->type=='detache'?'selected':'' }}>Détaché</option>
                                    <option value="retraite" {{ $adherent->type=='retraite'?'selected':'' }}>Retraité</option>
                                </select>
                            </div>
                            <div>
                                <label class="field-label">Rôle *</label>
                                <select name="role" class="form-control" required>
                                    <option value="admin" {{ $adherent->role=='admin'?'selected':'' }}>Administrateur</option>
                                    <option value="comptable" {{ $adherent->role=='comptable'?'selected':'' }}>Comptable</option>
                                    <option value="membre" {{ $adherent->role=='membre'?'selected':'' }}>Membre</option>
                                </select>
                            </div>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label class="field-label">Statut</label>
                                <select name="statut" class="form-control">
                                    <option value="actif" {{ $adherent->statut=='actif'?'selected':'' }}>✅ Actif</option>
                                    <option value="en_attente" {{ $adherent->statut=='en_attente'?'selected':'' }}>⏳ En attente</option>
                                    <option value="inactif" {{ $adherent->statut=='inactif'?'selected':'' }}>❌ Inactif</option>
                                </select>
                            </div>
                            <div>
                                <label class="field-label">Paiement</label>
                                <select name="paiement_confirme" class="form-control">
                                    <option value="1" {{ $adherent->paiement_confirme?'selected':'' }}>✅ Confirmé</option>
                                    <option value="0" {{ !$adherent->paiement_confirme?'selected':'' }}>⏳ En attente</option>
                                </select>
                            </div>
                        </div>

                        {{-- Cotisation --}}
                        <div style="padding:14px; background:linear-gradient(135deg,#edfaf1,#f8fffb);
                            border-radius:12px; border:1px solid #a8e6c0; text-align:center;">
                            <div style="font-size:11px; color:#888; margin-bottom:4px;">Cotisation calculée</div>
                            <div style="font-size:24px; font-weight:800; color:#27ae60;" id="cotisation-display">
                                {{ $adherent->montant_cotisation }} DH
                            </div>
                            <div style="font-size:11px; color:#aaa; margin-top:3px;">
                                Échelle ≤ 10 → 50 DH | Échelle ≥ 11 → 100 DH
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" style="padding:16px; width:100%;
                    background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
                    border:none; border-radius:14px; color:white; font-size:16px;
                    font-weight:700; cursor:pointer; transition:all 0.3s;
                    box-shadow:0 6px 20px rgba(46,117,182,0.4);"
                    onmouseover="this.style.transform='translateY(-3px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-save"></i> &nbsp; Enregistrer les modifications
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
        function updateCotisation() {
            const echelle = parseInt(document.getElementById('echelle').value);
            const montant = isNaN(echelle) ? '—' : (echelle <= 10 ? '50' : '100');
            document.getElementById('cotisation-display').textContent = montant + ' DH';
        }
        </script>
    </x-slot>

</x-app-layout>
