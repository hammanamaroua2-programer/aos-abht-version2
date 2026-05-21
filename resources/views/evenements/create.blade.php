<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-calendar-plus" style="color:#7ab8f5;"></i> Nouvel Événement
    </x-slot>
    <x-slot name="subtitle">Créer un nouvel événement</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('evenements.index') }}" class="btn btn-sm"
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

    <form action="{{ route('evenements.store') }}" method="POST">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Colonne gauche --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Infos principales --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6,#7ab8f5);"></div>
                    <div style="padding:20px 22px; background:linear-gradient(135deg,#f8faff,white);
                        border-bottom:1px solid #f0f4f8; display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-info-circle" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Informations Générales</div>
                            <div style="font-size:11px; color:#aaa;">Titre, description, lieu</div>
                        </div>
                    </div>
                    <div style="padding:25px;">

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Titre <span style="color:#e74c3c;">*</span></label>
                            <input type="text" name="titre" class="form-control"
                                value="{{ old('titre') }}" required
                                placeholder="Ex: Sortie annuelle 2025, Cérémonie...">
                        </div>

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Lieu</label>
                            <div style="position:relative;">
                                <input type="text" name="lieu" class="form-control"
                                    value="{{ old('lieu') }}"
                                    placeholder="Ex: Salle de réunion ABHT, Marrakech..."
                                    style="padding-left:38px;">
                                <i class="fas fa-map-marker-alt" style="position:absolute; left:13px;
                                    top:50%; transform:translateY(-50%); color:#e74c3c; font-size:14px;"></i>
                            </div>
                        </div>

                        <div>
                            <label class="field-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                placeholder="Décrivez l'événement, programme, informations importantes...">{{ old('description') }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Date & Heure --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad,#9b59b6);"></div>
                    <div style="padding:20px 22px; background:linear-gradient(135deg,#fdf8ff,white);
                        border-bottom:1px solid #f0f4f8; display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#4a1a5c,#8e44ad);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-clock" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Date & Horaire</div>
                            <div style="font-size:11px; color:#aaa;">Quand aura lieu l'événement?</div>
                        </div>
                    </div>
                    <div style="padding:25px;">

                        <div style="margin-bottom:18px;">
                            <label class="field-label">Date <span style="color:#e74c3c;">*</span></label>
                            <input type="date" name="date_evenement" class="form-control"
                                value="{{ old('date_evenement') }}" required
                                onchange="updateDatePreview()">
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:18px;">
                            <div>
                                <label class="field-label">Heure début</label>
                                <div style="position:relative;">
                                    <input type="time" name="heure_debut" class="form-control"
                                        value="{{ old('heure_debut') }}"
                                        style="padding-left:38px;"
                                        onchange="updateDatePreview()">
                                    <i class="fas fa-play" style="position:absolute; left:13px;
                                        top:50%; transform:translateY(-50%); color:#27ae60; font-size:12px;"></i>
                                </div>
                            </div>
                            <div>
                                <label class="field-label">Heure fin</label>
                                <div style="position:relative;">
                                    <input type="time" name="heure_fin" class="form-control"
                                        value="{{ old('heure_fin') }}"
                                        style="padding-left:38px;"
                                        onchange="updateDatePreview()">
                                    <i class="fas fa-stop" style="position:absolute; left:13px;
                                        top:50%; transform:translateY(-50%); color:#e74c3c; font-size:12px;"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Date Preview --}}
                        <div id="datePreview" style="display:none; padding:15px;
                            background:linear-gradient(135deg,#0a1628,#1a3a5c);
                            border-radius:12px; color:white; text-align:center;">
                            <i class="fas fa-calendar-alt" style="color:#7ab8f5; font-size:20px; margin-bottom:8px; display:block;"></i>
                            <div id="datePreviewText" style="font-size:16px; font-weight:700;"></div>
                            <div id="heurePreviewText" style="font-size:12px; color:rgba(255,255,255,0.6); margin-top:4px;"></div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Colonne droite --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Places --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60,#2ecc71);"></div>
                    <div style="padding:20px 22px; background:linear-gradient(135deg,#f8fff9,white);
                        border-bottom:1px solid #f0f4f8; display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-users" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Capacité</div>
                            <div style="font-size:11px; color:#aaa;">Nombre de places disponibles</div>
                        </div>
                    </div>
                    <div style="padding:25px;">

                        <div style="margin-bottom:20px;">
                            <label class="field-label">Nombre de places <span style="color:#e74c3c;">*</span></label>
                            <input type="number" name="places_total" id="placesTotal"
                                class="form-control" value="{{ old('places_total') }}"
                                min="1" required placeholder="Ex: 50"
                                style="font-size:24px; font-weight:800; color:#1a3a5c; text-align:center;"
                                oninput="updatePlacesPreview()">
                        </div>

                        {{-- Places visual --}}
                        <div id="placesPreview" style="display:none;">
                            <div style="padding:15px; background:#f8faff; border-radius:12px; text-align:center;">
                                <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:4px; margin-bottom:10px;" id="placesGrid"></div>
                                <div style="font-size:13px; color:#888;">
                                    <span id="placesCount" style="font-weight:800; color:#1a3a5c; font-size:18px;">0</span>
                                    places disponibles
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Statut & Options --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#c0392b,#e67e22,#f39c12);"></div>
                    <div style="padding:20px 22px; background:linear-gradient(135deg,#fffbf5,white);
                        border-bottom:1px solid #f0f4f8; display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#c0392b,#f39c12);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-cog" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Statut & Options</div>
                            <div style="font-size:11px; color:#aaa;">Configuration de l'événement</div>
                        </div>
                    </div>
                    <div style="padding:25px;">

                        <label class="field-label" style="margin-bottom:12px; display:block;">
                            Statut initial
                        </label>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                            <label id="cardOuvert" onclick="selectStatut('ouvert')"
                                style="border:2px solid #27ae60; background:linear-gradient(135deg,#edfaf1,#f8fffb);
                                border-radius:12px; padding:18px; cursor:pointer; transition:all 0.3s;
                                text-align:center; box-shadow:0 3px 10px rgba(39,174,96,0.1);">
                                <input type="radio" name="statut" value="ouvert" checked style="display:none;">
                                <div style="font-size:28px; margin-bottom:6px;">🟢</div>
                                <div style="font-weight:700; color:#1a3a5c; font-size:13px;">Ouvert</div>
                                <div style="font-size:10px; color:#888; margin-top:2px;">Inscriptions actives</div>
                            </label>

                            <label id="cardFerme" onclick="selectStatut('ferme')"
                                style="border:2px solid #e8edf2; border-radius:12px; padding:18px;
                                cursor:pointer; transition:all 0.3s; text-align:center;">
                                <input type="radio" name="statut" value="ferme" style="display:none;">
                                <div style="font-size:28px; margin-bottom:6px;">🔒</div>
                                <div style="font-weight:700; color:#1a3a5c; font-size:13px;">Fermé</div>
                                <div style="font-size:10px; color:#888; margin-top:2px;">Pas d'inscriptions</div>
                            </label>
                        </div>

                    </div>
                </div>

                {{-- Event Preview Card --}}
                <div id="eventPreviewCard" style="display:none;"
                    class="animate">
                    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
                        border-radius:16px; padding:22px; color:white;
                        box-shadow:0 8px 25px rgba(46,117,182,0.3); position:relative; overflow:hidden;">
                        <div style="position:absolute; top:-30px; right:-30px; width:120px; height:120px;
                            background:rgba(255,255,255,0.04); border-radius:50%;"></div>
                        <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:2px;
                            text-transform:uppercase; margin-bottom:8px;">Aperçu</div>
                        <div style="font-size:18px; font-weight:800; margin-bottom:10px;" id="previewTitre">
                            —
                        </div>
                        <div style="display:flex; gap:15px; font-size:12px; color:rgba(255,255,255,0.7);">
                            <span><i class="fas fa-map-marker-alt" style="color:#e74c3c;"></i> <span id="previewLieu">—</span></span>
                            <span><i class="fas fa-users" style="color:#2ecc71;"></i> <span id="previewPlaces">0</span> places</span>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    style="padding:18px; width:100%;
                    background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
                    border:none; border-radius:16px; color:white; font-size:16px;
                    font-weight:700; cursor:pointer; transition:all 0.3s;
                    box-shadow:0 6px 20px rgba(46,117,182,0.4); letter-spacing:1px;"
                    onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 30px rgba(46,117,182,0.5)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 20px rgba(46,117,182,0.4)'">
                    <i class="fas fa-calendar-plus"></i> &nbsp; Créer l'Événement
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
        const moisFr = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];

        function updateDatePreview() {
            const date = document.querySelector('[name="date_evenement"]').value;
            const debut = document.querySelector('[name="heure_debut"]').value;
            const fin = document.querySelector('[name="heure_fin"]').value;

            if(date) {
                const d = new Date(date);
                const dateStr = d.getDate() + ' ' + moisFr[d.getMonth()] + ' ' + d.getFullYear();
                document.getElementById('datePreviewText').textContent = dateStr;
                document.getElementById('heurePreviewText').textContent =
                    debut ? (debut + (fin ? ' → ' + fin : '')) : 'Heure non définie';
                document.getElementById('datePreview').style.display = 'block';
            }
            updatePreviewCard();
        }

        function updatePlacesPreview() {
            const places = parseInt(document.getElementById('placesTotal').value) || 0;
            document.getElementById('placesCount').textContent = places;

            if(places > 0) {
                document.getElementById('placesPreview').style.display = 'block';
                const grid = document.getElementById('placesGrid');
                grid.innerHTML = '';
                const show = Math.min(places, 40);
                for(let i = 0; i < show; i++) {
                    const seat = document.createElement('div');
                    seat.style.cssText = 'width:14px;height:14px;background:#2e75b6;border-radius:3px;opacity:0.7;';
                    grid.appendChild(seat);
                }
                if(places > 40) {
                    const more = document.createElement('div');
                    more.style.cssText = 'width:auto;padding:0 6px;height:14px;background:#888;border-radius:3px;color:white;font-size:9px;display:flex;align-items:center;';
                    more.textContent = '+' + (places - 40);
                    grid.appendChild(more);
                }
            } else {
                document.getElementById('placesPreview').style.display = 'none';
            }
            updatePreviewCard();
        }

        function updatePreviewCard() {
            const titre = document.querySelector('[name="titre"]').value;
            const lieu = document.querySelector('[name="lieu"]').value;
            const places = document.getElementById('placesTotal').value;

            if(titre || lieu || places) {
                document.getElementById('eventPreviewCard').style.display = 'block';
                document.getElementById('previewTitre').textContent = titre || '—';
                document.getElementById('previewLieu').textContent = lieu || '—';
                document.getElementById('previewPlaces').textContent = places || '0';
            }
        }

        function selectStatut(statut) {
            document.querySelector(`input[name="statut"][value="${statut}"]`).checked = true;
            const isOuvert = statut === 'ouvert';
            document.getElementById('cardOuvert').style.borderColor = isOuvert ? '#27ae60' : '#e8edf2';
            document.getElementById('cardOuvert').style.background = isOuvert ? 'linear-gradient(135deg,#edfaf1,#f8fffb)' : 'white';
            document.getElementById('cardOuvert').style.boxShadow = isOuvert ? '0 3px 10px rgba(39,174,96,0.15)' : 'none';
            document.getElementById('cardFerme').style.borderColor = !isOuvert ? '#e74c3c' : '#e8edf2';
            document.getElementById('cardFerme').style.background = !isOuvert ? 'linear-gradient(135deg,#fdf0ee,#fff8f7)' : 'white';
            document.getElementById('cardFerme').style.boxShadow = !isOuvert ? '0 3px 10px rgba(231,76,60,0.15)' : 'none';
        }

        // Live preview
        document.querySelector('[name="titre"]').addEventListener('input', updatePreviewCard);
        document.querySelector('[name="lieu"]').addEventListener('input', updatePreviewCard);
        </script>
    </x-slot>

</x-app-layout>
