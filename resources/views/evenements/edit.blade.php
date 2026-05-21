<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-edit" style="color:#7ab8f5;"></i> Modifier Événement
    </x-slot>
    <x-slot name="subtitle">{{ $evenement->titre }}</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('evenements.show', $evenement) }}" class="btn btn-sm"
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

    <form action="{{ route('evenements.update', $evenement) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            <div style="display:flex; flex-direction:column; gap:25px;">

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
                            <div style="font-size:11px; color:#aaa;">Modifier les détails</div>
                        </div>
                    </div>
                    <div style="padding:25px;">
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Titre <span style="color:#e74c3c;">*</span></label>
                            <input type="text" name="titre" class="form-control"
                                value="{{ old('titre', $evenement->titre) }}" required>
                        </div>
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Lieu</label>
                            <input type="text" name="lieu" class="form-control"
                                value="{{ old('lieu', $evenement->lieu) }}">
                        </div>
                        <div>
                            <label class="field-label">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $evenement->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-clock" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Date & Horaire</div>
                        </div>
                    </div>
                    <div style="padding:25px;">
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Date <span style="color:#e74c3c;">*</span></label>
                            <input type="date" name="date_evenement" class="form-control"
                                value="{{ old('date_evenement', $evenement->date_evenement->format('Y-m-d')) }}" required>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                            <div>
                                <label class="field-label">Heure début</label>
                                <input type="time" name="heure_debut" class="form-control"
                                    value="{{ old('heure_debut', $evenement->heure_debut) }}">
                            </div>
                            <div>
                                <label class="field-label">Heure fin</label>
                                <input type="time" name="heure_fin" class="form-control"
                                    value="{{ old('heure_fin', $evenement->heure_fin) }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div style="display:flex; flex-direction:column; gap:25px;">

                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-users" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Capacité & Statut</div>
                        </div>
                    </div>
                    <div style="padding:25px;">
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Places totales <span style="color:#e74c3c;">*</span></label>
                            <input type="number" name="places_total" class="form-control"
                                value="{{ old('places_total', $evenement->places_total) }}"
                                min="1" required
                                style="font-size:22px; font-weight:800; text-align:center; color:#1a3a5c;">
                        </div>
                        <div>
                            <label class="field-label">Statut</label>
                            <select name="statut" class="form-control">
                                <option value="ouvert" {{ $evenement->statut=='ouvert'?'selected':'' }}>🟢 Ouvert</option>
                                <option value="ferme" {{ $evenement->statut=='ferme'?'selected':'' }}>🔒 Fermé</option>
                                <option value="annule" {{ $evenement->statut=='annule'?'selected':'' }}>❌ Annulé</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Current stats --}}
                <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c);
                    border-radius:16px; padding:22px; color:white;
                    box-shadow:0 8px 25px rgba(10,22,40,0.3);">
                    <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:2px;
                        text-transform:uppercase; margin-bottom:15px;">Statistiques actuelles</div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                        <div style="text-align:center; padding:12px; background:rgba(255,255,255,0.05); border-radius:10px;">
                            <div style="font-size:28px; font-weight:800; color:#2ecc71;">
                                {{ $evenement->places_restantes }}
                            </div>
                            <div style="font-size:11px; color:rgba(255,255,255,0.5);">Places restantes</div>
                        </div>
                        <div style="text-align:center; padding:12px; background:rgba(255,255,255,0.05); border-radius:10px;">
                            <div style="font-size:28px; font-weight:800; color:#7ab8f5;">
                                {{ $evenement->inscriptions->where('statut','inscrit')->count() }}
                            </div>
                            <div style="font-size:11px; color:rgba(255,255,255,0.5);">Inscrits</div>
                        </div>
                    </div>
                </div>

                <button type="submit"
                    style="padding:18px; width:100%;
                    background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
                    border:none; border-radius:16px; color:white; font-size:16px;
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

</x-app-layout>
