<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-user-plus" style="color:#7ab8f5;"></i> Nouvel Agent
    </x-slot>
    <x-slot name="subtitle">Ajouter un agent — Traçabilité</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('agents.index') }}" class="btn btn-sm"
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

    <form action="{{ route('agents.store') }}" method="POST">
        @csrf
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Infos personnelles --}}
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
                                value="{{ old('nom') }}" required placeholder="Nom">
                        </div>
                        <div>
                            <label class="field-label">Prénom *</label>
                            <input type="text" name="prenom" class="form-control"
                                value="{{ old('prenom') }}" required placeholder="Prénom">
                        </div>
                    </div>
                    <div style="margin-bottom:15px;">
                        <label class="field-label">Matricule *</label>
                        <input type="text" name="matricule" class="form-control"
                            value="{{ old('matricule') }}" required placeholder="Ex: AGT001">
                    </div>
                    <div style="margin-bottom:15px;">
                        <label class="field-label">Email personnel</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email') }}" placeholder="email@exemple.com">
                    </div>
                    <div style="margin-bottom:15px;">
                        <label class="field-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control"
                            value="{{ old('telephone') }}" placeholder="0600000000" maxlength="15">
                    </div>
                    <div>
                        <label class="field-label">Adresse</label>
                        <input type="text" name="adresse" class="form-control"
                            value="{{ old('adresse') }}" placeholder="Adresse...">
                    </div>
                </div>
            </div>

            {{-- Opération --}}
            <div style="display:flex; flex-direction:column; gap:25px;">
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                    <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:10px;">
                        <div style="width:36px; height:36px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-file-invoice-dollar" style="color:white;"></i>
                        </div>
                        <strong style="color:#1a3a5c;">Opération financière</strong>
                    </div>
                    <div style="padding:25px;">
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Montant (DH) *</label>
                            <div style="position:relative;">
                                <input type="number" name="montant" class="form-control"
                                    value="{{ old('montant') }}" required min="0" step="0.01"
                                    placeholder="0.00"
                                    style="font-size:20px; font-weight:800; color:#8e44ad; padding-right:45px;">
                                <span style="position:absolute; right:12px; top:50%;
                                    transform:translateY(-50%); color:#8e44ad; font-weight:700;">DH</span>
                            </div>
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Type d'opération</label>
                            <input type="text" name="type_operation" class="form-control"
                                value="{{ old('type_operation') }}"
                                placeholder="Ex: Paiement, Prime, Remboursement...">
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Date opération *</label>
                            <input type="date" name="date_operation" class="form-control"
                                value="{{ old('date_operation', date('Y-m-d')) }}" required>
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Note</label>
                            <textarea name="note" class="form-control" rows="3"
                                placeholder="Remarques...">{{ old('note') }}</textarea>
                        </div>

                        <div style="padding:12px; background:#f5eef8; border-radius:10px;
                            border-left:3px solid #8e44ad; font-size:12px; color:#555; margin-bottom:15px;">
                            <i class="fas fa-info-circle" style="color:#8e44ad;"></i>
                            Ces données sont pour traçabilité uniquement et n'affectent pas le budget.
                        </div>

                        <button type="submit" style="width:100%; padding:14px;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border:none; border-radius:12px; color:white;
                            font-size:15px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform='translateY(0)'">
                            <i class="fas fa-save"></i> Enregistrer l'Agent
                        </button>
                    </div>
                </div>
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

</x-app-layout>
