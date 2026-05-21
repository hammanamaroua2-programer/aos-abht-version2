<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-user-cog" style="color:#7ab8f5;"></i> Mon Profil
    </x-slot>
    <x-slot name="subtitle">Gérez vos informations personnelles</x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Profile Header --}}
    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
        border-radius:20px; padding:30px; margin-bottom:25px;
        box-shadow:0 8px 30px rgba(46,117,182,0.3); position:relative; overflow:hidden;">
        <div style="position:absolute; top:-50px; right:-50px; width:200px; height:200px;
            background:rgba(255,255,255,0.03); border-radius:50%;"></div>
        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            <div style="width:80px; height:80px; border-radius:50%; overflow:hidden; flex-shrink:0;
                border:3px solid rgba(255,255,255,0.3);
                box-shadow:0 0 20px rgba(46,117,182,0.4);">
                @if(Auth::guard('adherent')->user()->photo)
                    <img src="{{ asset('photos/' . Auth::guard('adherent')->user()->photo) }}"
                        style="width:100%; height:100%; object-fit:cover;">
                @else
                    <div style="width:100%; height:100%; background:rgba(255,255,255,0.15);
                        display:flex; align-items:center; justify-content:center;
                        font-size:32px; font-weight:800; color:white;">
                        {{ strtoupper(substr(Auth::guard('adherent')->user()->prenom,0,1)) }}
                    </div>
                @endif
            </div>
            <div style="flex:1;">
                <h2 style="color:white; font-size:24px; font-weight:800; margin-bottom:6px;">
                    {{ Auth::guard('adherent')->user()->prenom }}
                    {{ Auth::guard('adherent')->user()->nom }}
                </h2>
                <div style="display:flex; gap:15px; flex-wrap:wrap; font-size:13px; color:rgba(255,255,255,0.7);">
                    <span><i class="fas fa-envelope" style="color:#7ab8f5;"></i> {{ Auth::guard('adherent')->user()->email }}</span>
                    <span><i class="fas fa-id-card" style="color:#7ab8f5;"></i> {{ Auth::guard('adherent')->user()->cin }}</span>
                </div>
                <div style="display:flex; gap:8px; margin-top:10px; flex-wrap:wrap;">
                    <span style="background:rgba(255,255,255,0.12); color:white; padding:4px 12px;
                        border-radius:20px; font-size:12px; border:1px solid rgba(255,255,255,0.2);">
                        {{ ucfirst(Auth::guard('adherent')->user()->role) }}
                    </span>
                    <span style="background:rgba(255,255,255,0.12); color:white; padding:4px 12px;
                        border-radius:20px; font-size:12px; border:1px solid rgba(255,255,255,0.2);">
                        {{ ucfirst(Auth::guard('adherent')->user()->type) }}
                    </span>
                    <span style="background:rgba(255,255,255,0.12); color:white; padding:4px 12px;
                        border-radius:20px; font-size:12px; border:1px solid rgba(255,255,255,0.2);">
                        Échelle {{ Auth::guard('adherent')->user()->echelle }}
                    </span>
                    @if(Auth::guard('adherent')->user()->statut === 'actif')
                    <span style="background:rgba(39,174,96,0.25); color:#2ecc71; padding:4px 12px;
                        border-radius:20px; font-size:12px; border:1px solid rgba(39,174,96,0.3);">
                        ✅ Actif
                    </span>
                    @endif
                </div>
            </div>
            <div style="text-align:right; flex-shrink:0;">
                <div style="font-size:12px; color:rgba(255,255,255,0.5);">Cotisation</div>
                <div style="font-size:32px; font-weight:800; color:white;">
                    {{ Auth::guard('adherent')->user()->montant_cotisation }} DH
                </div>
            </div>
        </div>
    </div>

    {{-- Mini Stats --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:25px;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px; text-align:center;">
                <div style="font-size:32px; font-weight:800; color:#1a3a5c;">
                    @php try { echo \App\Models\AideBeneficiaire::where('adherent_id', Auth::guard('adherent')->id())->count(); } catch(\Exception $e) { echo 0; } @endphp
                </div>
                <div style="font-size:12px; color:#888;"><i class="fas fa-gift" style="color:#2e75b6;"></i> Aides</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:18px; text-align:center;">
                <div style="font-size:32px; font-weight:800; color:#1a3a5c;">
                    @php try { echo \App\Models\AideBeneficiaire::where('adherent_id', Auth::guard('adherent')->id())->where('statut','approuve')->count(); } catch(\Exception $e) { echo 0; } @endphp
                </div>
                <div style="font-size:12px; color:#888;"><i class="fas fa-check" style="color:#27ae60;"></i> Approuvées</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:18px; text-align:center;">
                <div style="font-size:32px; font-weight:800; color:#1a3a5c;">
                    {{ \App\Models\EvenementInscription::where('adherent_id', Auth::guard('adherent')->id())->count() }}
                </div>
                <div style="font-size:12px; color:#888;"><i class="fas fa-calendar" style="color:#8e44ad;"></i> Événements</div>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

        {{-- Modifier infos + Photo --}}
        <div style="display:flex; flex-direction:column; gap:25px;">

            {{-- Photo Upload --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#2e75b6,#7ab8f5);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-camera" style="color:white;"></i>
                    </div>
                    <strong style="color:#1a3a5c;">Photo de profil</strong>
                </div>
                <div style="padding:22px;">
                    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="nom" value="{{ Auth::guard('adherent')->user()->nom }}">
                        <input type="hidden" name="prenom" value="{{ Auth::guard('adherent')->user()->prenom }}">

                        <div style="display:flex; align-items:center; gap:20px; margin-bottom:15px;">
                            {{-- Current photo --}}
                            <div id="currentPhoto" style="width:80px; height:80px; border-radius:50%;
                                overflow:hidden; flex-shrink:0; border:3px solid #e8edf2;">
                                @if(Auth::guard('adherent')->user()->photo)
                                    <img src="{{ asset('photos/' . Auth::guard('adherent')->user()->photo) }}"
                                        style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div style="width:100%; height:100%;
                                        background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                        display:flex; align-items:center; justify-content:center;
                                        color:white; font-size:28px; font-weight:800;">
                                        {{ strtoupper(substr(Auth::guard('adherent')->user()->prenom,0,1)) }}
                                    </div>
                                @endif
                            </div>

                            {{-- Preview --}}
                            <div id="photoPreview" style="display:none; width:80px; height:80px;
                                border-radius:50%; overflow:hidden; flex-shrink:0;
                                border:3px solid #2e75b6;
                                box-shadow:0 4px 12px rgba(46,117,182,0.3);">
                                <img id="previewImg" style="width:100%; height:100%; object-fit:cover;">
                            </div>

                            <div style="flex:1;">
                                <input type="file" name="photo" id="photoInput"
                                    accept="image/jpeg,image/png,image/jpg"
                                    style="display:none;"
                                    onchange="previewPhoto(this)">
                                <label for="photoInput"
                                    style="display:inline-flex; align-items:center; gap:8px;
                                    padding:10px 18px; background:#eef4fd;
                                    border:2px dashed #2e75b6; border-radius:10px;
                                    cursor:pointer; color:#2e75b6; font-size:13px; font-weight:600;
                                    transition:all 0.3s; margin-bottom:8px;"
                                    onmouseover="this.style.background='#ddeeff'; this.style.borderStyle='solid'"
                                    onmouseout="this.style.background='#eef4fd'; this.style.borderStyle='dashed'">
                                    <i class="fas fa-camera"></i> Choisir une photo
                                </label>
                                <div style="font-size:11px; color:#aaa;">JPG, PNG — Max 2MB</div>
                                <div id="photoName" style="font-size:12px; color:#27ae60; margin-top:4px; display:none;">
                                    <i class="fas fa-check"></i> <span></span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" style="width:100%; padding:11px;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform='translateY(0)'">
                            <i class="fas fa-upload"></i> Mettre à jour la photo
                        </button>
                    </form>
                </div>
            </div>

            {{-- Modifier infos --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-edit" style="color:white;"></i>
                    </div>
                    <strong style="color:#1a3a5c;">Modifier mes informations</strong>
                </div>
                <div style="padding:22px;">
                    <form action="{{ route('profil.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="nom" value="{{ Auth::guard('adherent')->user()->nom }}">
                        <input type="hidden" name="prenom" value="{{ Auth::guard('adherent')->user()->prenom }}">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                            <div>
                                <label class="field-label">Nom *</label>
                                <input type="text" name="nom" class="form-control"
                                    value="{{ Auth::guard('adherent')->user()->nom }}" required>
                            </div>
                            <div>
                                <label class="field-label">Prénom *</label>
                                <input type="text" name="prenom" class="form-control"
                                    value="{{ Auth::guard('adherent')->user()->prenom }}" required>
                            </div>
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control"
                                value="{{ Auth::guard('adherent')->user()->telephone }}" maxlength="10">
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Adresse</label>
                            <input type="text" name="adresse" class="form-control"
                                value="{{ Auth::guard('adherent')->user()->adresse }}">
                        </div>
                        <button type="submit" style="width:100%; padding:12px;
                            background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform='translateY(0)'">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </form>
                </div>
            </div>

            {{-- Changer mot de passe --}}
            <div class="card animate" style="overflow:hidden;">
                <div style="height:4px; background:linear-gradient(90deg,#e74c3c,#c0392b);"></div>
                <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                    display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; background:linear-gradient(135deg,#c0392b,#e74c3c);
                        border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-lock" style="color:white;"></i>
                    </div>
                    <strong style="color:#1a3a5c;">Changer le mot de passe</strong>
                </div>
                <div style="padding:22px;">
                    <form action="{{ route('profil.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="nom" value="{{ Auth::guard('adherent')->user()->nom }}">
                        <input type="hidden" name="prenom" value="{{ Auth::guard('adherent')->user()->prenom }}">
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••">
                        </div>
                        <div style="margin-bottom:15px;">
                            <label class="field-label">Confirmer</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                        </div>
                        <button type="submit" style="width:100%; padding:12px;
                            background:linear-gradient(135deg,#c0392b,#e74c3c);
                            border:none; border-radius:10px; color:white;
                            font-size:14px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform='translateY(0)'">
                            <i class="fas fa-key"></i> Changer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Infos professionnelles --}}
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
            <div style="padding:20px;">
                @foreach([
                    ['icon'=>'fas fa-hashtag','color'=>'#2e75b6','label'=>'Matricule','value'=>Auth::guard('adherent')->user()->matricule],
                    ['icon'=>'fas fa-user-tie','color'=>'#27ae60','label'=>'Grade','value'=>Auth::guard('adherent')->user()->grade],
                    ['icon'=>'fas fa-layer-group','color'=>'#8e44ad','label'=>'Échelle','value'=>Auth::guard('adherent')->user()->echelle],
                    ['icon'=>'fas fa-users','color'=>'#f39c12','label'=>'Type','value'=>ucfirst(Auth::guard('adherent')->user()->type)],
                    ['icon'=>'fas fa-shield-alt','color'=>'#e74c3c','label'=>'Rôle','value'=>ucfirst(Auth::guard('adherent')->user()->role)],
                    ['icon'=>'fas fa-calendar','color'=>'#1abc9c','label'=>'Date adhésion','value'=>Auth::guard('adherent')->user()->date_adhesion ? Auth::guard('adherent')->user()->date_adhesion->format('d/m/Y') : '—'],
                ] as $info)
                <div style="display:flex; align-items:center; gap:12px; padding:12px 0;
                    border-bottom:1px solid #f5f7fa;">
                    <div style="width:36px; height:36px; border-radius:10px; flex-shrink:0;
                        background:{{ $info['color'] }}20;
                        display:flex; align-items:center; justify-content:center;
                        color:{{ $info['color'] }}; font-size:14px;">
                        <i class="{{ $info['icon'] }}"></i>
                    </div>
                    <div>
                        <div style="font-size:10px; color:#aaa; text-transform:uppercase; letter-spacing:1px;">
                            {{ $info['label'] }}
                        </div>
                        <div style="font-size:14px; font-weight:600; color:#1a3a5c;">
                            {{ $info['value'] }}
                        </div>
                    </div>
                </div>
                @endforeach

                <div style="margin-top:15px; padding:14px;
                    background:{{ Auth::guard('adherent')->user()->paiement_confirme ? 'linear-gradient(135deg,#edfaf1,#f8fffb)' : 'linear-gradient(135deg,#fef9ee,#fffbf5)' }};
                    border-radius:12px; text-align:center;
                    border:1px solid {{ Auth::guard('adherent')->user()->paiement_confirme ? '#a8e6c0' : '#fde8a0' }};">
                    @if(Auth::guard('adherent')->user()->paiement_confirme)
                        <div style="color:#27ae60; font-weight:700; font-size:14px;">✅ Cotisation payée</div>
                        <div style="color:#aaa; font-size:12px; margin-top:3px;">{{ Auth::guard('adherent')->user()->montant_cotisation }} DH</div>
                    @else
                        <div style="color:#f39c12; font-weight:700; font-size:14px;">⏳ Paiement en attente</div>
                        <div style="color:#aaa; font-size:12px; margin-top:3px;">{{ Auth::guard('adherent')->user()->montant_cotisation }} DH à régler</div>
                    @endif
                </div>
            </div>
        </div>

    </div>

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
        function previewPhoto(input) {
            if(input.files && input.files[0]) {
                const file = input.files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('photoPreview').style.display = 'block';
                    document.getElementById('photoName').style.display = 'block';
                    document.getElementById('photoName').querySelector('span').textContent = file.name;
                };
                reader.readAsDataURL(file);
            }
        }
        </script>
    </x-slot>

</x-app-layout>
