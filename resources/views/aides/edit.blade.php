<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-edit" style="color:#7ab8f5;"></i> Modifier Aide
    </x-slot>
    <x-slot name="subtitle">{{ $aide->titre }}</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('aides.show', $aide) }}" class="btn btn-sm"
            style="background:rgba(255,255,255,0.1); color:white; border:1px solid rgba(255,255,255,0.2);">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </x-slot>

    @if($errors->any())
        <div class="alert alert-danger animate">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('aides.update', $aide) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Colonne gauche --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                <div class="card animate">
                    <div class="card-header-blue">
                        <h3><i class="fas fa-info-circle"></i> Informations</h3>
                    </div>
                    <div style="padding:25px;">

                        <div style="margin-bottom:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Titre <span style="color:#e74c3c;">*</span>
                            </label>
                            <input type="text" name="titre" class="form-control"
                                value="{{ old('titre', $aide->titre) }}" required>
                        </div>

                        <div style="margin-bottom:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Type
                            </label>
                            <input type="text" class="form-control"
                                value="{{ $aide->type_label }}" disabled
                                style="background:#f5f7fa; color:#aaa;">
                        </div>

                        @if($aide->type === 'autre')
                        <div style="margin-bottom:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Précision type
                            </label>
                            <input type="text" name="autre_description" class="form-control"
                                value="{{ old('autre_description', $aide->autre_description) }}">
                        </div>
                        @endif

                        <div style="margin-bottom:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Description
                            </label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $aide->description) }}</textarea>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Colonne droite --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                <div class="card animate">
                    <div class="card-header-blue">
                        <h3><i class="fas fa-money-bill-wave"></i> Montant & Paramètres</h3>
                    </div>
                    <div style="padding:25px;">

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Montant (DH) <span style="color:#e74c3c;">*</span>
                                </label>
                                <input type="number" name="montant_fixe" class="form-control"
                                    value="{{ old('montant_fixe', $aide->montant_fixe) }}"
                                    required min="0" step="0.01">
                            </div>
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Nb Chèques <span style="color:#e74c3c;">*</span>
                                </label>
                                <input type="number" name="nb_cheques" class="form-control"
                                    value="{{ old('nb_cheques', $aide->nb_cheques) }}"
                                    required min="1">
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Statut
                                </label>
                                <select name="statut" class="form-control">
                                    <option value="ouvert" {{ $aide->statut=='ouvert'?'selected':'' }}>✅ Ouvert</option>
                                    <option value="ferme" {{ $aide->statut=='ferme'?'selected':'' }}>🔒 Fermé</option>
                                </select>
                            </div>
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Max Bénéficiaires
                                </label>
                                <input type="number" name="max_beneficiaires" class="form-control"
                                    value="{{ old('max_beneficiaires', $aide->max_beneficiaires) }}"
                                    min="1" placeholder="Illimité">
                            </div>
                        </div>

                        <div style="margin-bottom:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Date limite
                            </label>
                            <input type="date" name="date_limite" class="form-control"
                                value="{{ old('date_limite', $aide->date_limite?->format('Y-m-d')) }}">
                        </div>

                    </div>
                </div>

                <button type="submit" style="padding:16px; width:100%;
                    background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                    border:none; border-radius:14px; color:white; font-size:16px;
                    font-weight:700; cursor:pointer; transition:all 0.3s;
                    box-shadow:0 4px 15px rgba(46,117,182,0.3);"
                    onmouseover="this.style.transform='translateY(-3px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-save"></i> &nbsp; Enregistrer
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
    </x-slot>

</x-app-layout>
