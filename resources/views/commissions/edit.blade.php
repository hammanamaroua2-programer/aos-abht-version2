<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-edit" style="color:#7ab8f5;"></i> Modifier Commission
    </x-slot>
    <x-slot name="subtitle">{{ $commission->nom }}</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('commissions.show', $commission) }}" class="btn btn-sm"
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

    <form action="{{ route('commissions.update', $commission) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Colonne gauche --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6,#7ab8f5);"></div>
                    <div style="padding:20px 22px; background:linear-gradient(135deg,#f8faff,white);
                        border-bottom:1px solid #f0f4f8; display:flex; align-items:center; gap:12px;">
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
                            <label class="field-label">Nom <span style="color:#e74c3c;">*</span></label>
                            <input type="text" name="nom" class="form-control"
                                value="{{ old('nom', $commission->nom) }}" required>
                        </div>

                        {{-- Type (non modifiable) --}}
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Type</label>
                            <div style="padding:12px; background:#f8faff; border-radius:10px;
                                display:flex; align-items:center; gap:10px; border:1.5px solid #e8edf2;">
                                @php
                                $emojis = ['sociale'=>'🤝','culturelle'=>'🎭','financiere'=>'💰','sportive'=>'⚽','autre'=>'📋'];
                                @endphp
                                <span style="font-size:22px;">{{ $emojis[$commission->type] ?? '📋' }}</span>
                                <span style="font-weight:600; color:#1a3a5c;">{{ $commission->type_label }}</span>
                                <span style="margin-left:auto; font-size:11px; color:#aaa;">Non modifiable</span>
                            </div>
                        </div>

                        @if($commission->type === 'autre')
                        <div style="margin-bottom:18px;">
                            <label class="field-label">Précision type</label>
                            <input type="text" name="autre_type" class="form-control"
                                value="{{ old('autre_type', $commission->autre_type) }}">
                        </div>
                        @endif

                        <div>
                            <label class="field-label">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $commission->description) }}</textarea>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Colonne droite --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Stats actuelles --}}
                <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c);
                    border-radius:16px; padding:22px;
                    box-shadow:0 8px 25px rgba(10,22,40,0.3);">
                    <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:2px;
                        text-transform:uppercase; margin-bottom:15px;">Statistiques actuelles</div>
                    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px;">
                        <div style="text-align:center; padding:12px; background:rgba(255,255,255,0.05); border-radius:10px;">
                            <div style="font-size:24px; font-weight:800; color:#7ab8f5;">
                                {{ $commission->membresAcceptes->count() }}
                            </div>
                            <div style="font-size:10px; color:rgba(255,255,255,0.4); margin-top:3px;">Membres</div>
                        </div>
                        <div style="text-align:center; padding:12px; background:rgba(255,255,255,0.05); border-radius:10px;">
                            <div style="font-size:24px; font-weight:800; color:#2ecc71;">
                                {{ $commission->annonces->count() }}
                            </div>
                            <div style="font-size:10px; color:rgba(255,255,255,0.4); margin-top:3px;">Annonces</div>
                        </div>
                        <div style="text-align:center; padding:12px; background:rgba(255,255,255,0.05); border-radius:10px;">
                            <div style="font-size:24px; font-weight:800; color:#f39c12;">
                                {{ $commission->reunions->count() }}
                            </div>
                            <div style="font-size:10px; color:rgba(255,255,255,0.4); margin-top:3px;">Réunions</div>
                        </div>
                    </div>
                </div>

                {{-- Statut --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
                    <div style="padding:20px 22px; border-bottom:1px solid #f0f4f8;
                        display:flex; align-items:center; gap:12px;">
                        <div style="width:38px; height:38px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                            border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-toggle-on" style="color:white;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700; color:#1a3a5c;">Statut</div>
                        </div>
                    </div>
                    <div style="padding:25px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                            <label id="cardActive" onclick="selectStatut('active')"
                                style="border:2px solid {{ $commission->statut==='active' ? '#27ae60' : '#e8edf2' }};
                                background:{{ $commission->statut==='active' ? 'linear-gradient(135deg,#edfaf1,#f8fffb)' : 'white' }};
                                border-radius:12px; padding:16px; cursor:pointer; transition:all 0.3s; text-align:center;">
                                <input type="radio" name="statut" value="active"
                                    {{ $commission->statut==='active'?'checked':'' }} style="display:none;">
                                <div style="font-size:24px; margin-bottom:5px;">✅</div>
                                <div style="font-weight:700; color:#1a3a5c; font-size:13px;">Active</div>
                            </label>
                            <label id="cardInactive" onclick="selectStatut('inactive')"
                                style="border:2px solid {{ $commission->statut==='inactive' ? '#e74c3c' : '#e8edf2' }};
                                background:{{ $commission->statut==='inactive' ? 'linear-gradient(135deg,#fdf0ee,#fff8f7)' : 'white' }};
                                border-radius:12px; padding:16px; cursor:pointer; transition:all 0.3s; text-align:center;">
                                <input type="radio" name="statut" value="inactive"
                                    {{ $commission->statut==='inactive'?'checked':'' }} style="display:none;">
                                <div style="font-size:24px; margin-bottom:5px;">⏸️</div>
                                <div style="font-weight:700; color:#1a3a5c; font-size:13px;">Inactive</div>
                            </label>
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
        .field-label {
            display: block; font-size: 11px; font-weight: 700;
            color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 7px;
        }
    </x-slot>

    <x-slot name="scripts">
        <script>
        function selectStatut(statut) {
            document.querySelector(`input[name="statut"][value="${statut}"]`).checked = true;
            const isActive = statut === 'active';
            document.getElementById('cardActive').style.borderColor = isActive ? '#27ae60' : '#e8edf2';
            document.getElementById('cardActive').style.background = isActive ? 'linear-gradient(135deg,#edfaf1,#f8fffb)' : 'white';
            document.getElementById('cardInactive').style.borderColor = !isActive ? '#e74c3c' : '#e8edf2';
            document.getElementById('cardInactive').style.background = !isActive ? 'linear-gradient(135deg,#fdf0ee,#fff8f7)' : 'white';
        }
        </script>
    </x-slot>

</x-app-layout>
