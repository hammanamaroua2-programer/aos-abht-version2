<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-user-plus" style="color:#7ab8f5;"></i> Nouvel Adhérent
    </x-slot>
    <x-slot name="subtitle">Ajouter un nouveau membre</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('adherents.index') }}" class="btn btn-sm"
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

    <form action="{{ route('adherents.store') }}" method="POST">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Left column --}}
            <div style="display:flex; flex-direction:column; gap:25px;">

                {{-- Personal Information --}}
                <div class="card animate">
                    <div class="card-header-blue">
                        <h3><i class="fas fa-user"></i> Informations Personnelles</h3>
                    </div>
                    <div style="padding:25px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                            {{-- Last Name --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Nom <span style="color:#e74c3c;">*</span>
                                </label>
                                <input type="text" name="nom" class="form-control"
                                       value="{{ old('nom') }}" required placeholder="Ex: mohamadi">
                            </div>
                            {{-- First Name --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Prénom <span style="color:#e74c3c;">*</span>
                                </label>
                                <input type="text" name="prenom" class="form-control"
                                       value="{{ old('prenom') }}" required placeholder="Ex: Mohamed">
                            </div>
                        </div>

                        {{-- CIN --}}
                        <div style="margin-top:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                   color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                CIN <span style="color:#e74c3c;">*</span>
                            </label>
                            <input type="text" name="cin" class="form-control"
                                   value="{{ old('cin') }}" required placeholder="Ex: AB123456">
                        </div>

                        {{-- Contact Info --}}
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-top:15px;">
                            {{-- Phone --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Téléphone
                                </label>
                                <input type="text" name="telephone" class="form-control"
                                       value="{{ old('telephone') }}" maxlength="10" placeholder="0612345678">
                            </div>
                            {{-- Personal Email --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Email Personnel
                                </label>
                                <input type="email"
                                       name="email_personnelle"
                                       id="email_personnelle"
                                       class="form-control"
                                       value="{{ old('email_personnelle') }}"
                                       placeholder="exemple@gmail.com"
                                       readonly
                                       onfocus="this.removeAttribute('readonly');"
                                       autocomplete="no-thanks">
                            </div>
                            {{-- Birth Date --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                    color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Date de naissance
                                </label>
                                <input type="date" name="date_naissance" class="form-control"
                                       value="{{ old('date_naissance') }}">
                            </div>
                        </div>

                        {{-- Address --}}
                        <div style="margin-top:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                   color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Adresse
                            </label>
                            <input type="text" name="adresse" class="form-control"
                                   value="{{ old('adresse') }}" placeholder="Ex: Marrakech">
                        </div>
                    </div>
                </div>

                {{-- Account Access --}}
                <div class="card animate">
                    <div class="card-header-blue">
                        <h3><i class="fas fa-lock"></i> Accès au Compte</h3>
                    </div>
                    <div style="padding:25px;">
                        {{-- Email --}}
                        <div>
                            <label style="display:block; font-size:11px; font-weight:700;
                                   color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Email <span style="color:#e74c3c;">*</span>
                            </label>
                            <div style="position:relative;">
                                <input type="text" name="email_prefix" id="email_prefix"
                                       class="form-control"
                                       value="{{ old('email_prefix') }}"
                                       required placeholder="Ex: youssef"
                                       oninput="updateEmail()"
                                       style="padding-right:160px;">
                                <span style="position:absolute; right:14px; top:50%;
                                    transform:translateY(-50%); color:#2e75b6;
                                    font-weight:700; font-size:13px; pointer-events:none;">
                                    @aos-abht.com
                                </span>
                                <input type="hidden" name="email" id="email_full">
                            </div>
                            <div style="margin-top:6px; font-size:12px; color:#aaa;">
                                Email complet: <strong id="email_preview" style="color:#2e75b6;">
                                    @aos-abht.com
                                </strong>
                            </div>
                        </div>

                        {{-- Password --}}
                        <div style="margin-top:15px;">
                            <label style="display:block; font-size:11px; font-weight:700; color:#888;
                                   text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Mot de passe <span style="color:#e74c3c;">*</span>
                            </label>
                            <div style="position:relative;">
                                <input type="password" name="password" id="my_password_field"
                                       class="form-control" required placeholder="••••••••"
                                       style="padding-right:45px;">
                                {{-- Toggle password visibility --}}
                                <button type="button" onclick="toggleMyPassword(event)"
                                        style="position:absolute; right:12px; top:50%;
                                        transform:translateY(-50%); background:none; border:none;
                                        color:#aaa; cursor:pointer; font-size:15px; z-index: 10;">
                                    <i class="fas fa-eye" id="my_eye_icon"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Role --}}
                        <div style="margin-top:15px;">
                            <label style="display:block; font-size:11px; font-weight:700;
                                   color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                Rôle <span style="color:#e74c3c;">*</span>
                            </label>
                            <select name="role" class="form-control" required>
                                <option value="membre" {{ old('role')=='membre'?'selected':'' }}>Membre</option>
                                <option value="comptable" {{ old('role')=='comptable'?'selected':'' }}>Comptable</option>
                                <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Administrateur</option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Right column --}}
            <div style="display:flex; flex-direction:column; gap:25px;">
                {{-- Professional Info --}}
                <div class="card animate">
                    <div class="card-header-blue">
                        <h3><i class="fas fa-briefcase"></i> Informations Professionnelles</h3>
                    </div>
                    <div style="padding:25px;">
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                            {{-- Matricule --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                       color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Matricule <span style="color:#e74c3c;">*</span>
                                </label>
                                <input type="text" name="matricule" class="form-control"
                                       value="{{ old('matricule') }}" required placeholder="Ex: MAT001">
                            </div>
                            {{-- Grade --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                       color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Grade <span style="color:#e74c3c;">*</span>
                                </label>
                                <input type="text" name="grade" class="form-control"
                                       value="{{ old('grade') }}" required placeholder="Ex: Ingénieur">
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-top:15px;">
                            {{-- Scale --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                       color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Échelle <span style="color:#e74c3c;">*</span>
                                </label>
                                <input type="number" name="echelle" id="echelle" class="form-control"
                                       value="{{ old('echelle') }}" required min="1" placeholder="Ex: 11"
                                       oninput="updateCotisation()">
                            </div>
                            {{-- Type --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                       color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Type <span style="color:#e74c3c;">*</span>
                                </label>
                                <select name="type" class="form-control" required>
                                    <option value="statutaire" {{ old('type')=='statutaire'?'selected':'' }}>Statutaire</option>
                                    <option value="detache" {{ old('type')=='detache'?'selected':'' }}>Détaché</option>
                                    <option value="retraite" {{ old('type')=='retraite'?'selected':'' }}>Retraité</option>
                                </select>
                            </div>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-top:15px;">
                            {{-- Joining Date --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                       color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Date d'adhésion
                                </label>
                                <input type="date" name="date_adhesion" class="form-control"
                                       value="{{ old('date_adhesion', date('Y-m-d')) }}">
                            </div>
                            {{-- Status --}}
                            <div>
                                <label style="display:block; font-size:11px; font-weight:700;
                                       color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                                    Statut
                                </label>
                                <select name="statut" class="form-control">
                                    <option value="actif">✅ Actif</option>
                                    <option value="en_attente">⏳ En attente</option>
                                    <option value="inactif">❌ Inactif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Contribution Card --}}
                <div class="card animate" style="overflow:hidden;">
                    <div style="height:5px; background:linear-gradient(90deg,#1a5c2a,#27ae60,#2ecc71);"></div>
                    <div style="padding:25px;">
                        <div style="display:flex; align-items:center; gap:15px;">
                            <div style="width:55px; height:55px; border-radius:14px;
                                background:#edfaf1; display:flex; align-items:center;
                                justify-content:center; font-size:22px; color:#27ae60; flex-shrink:0;">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div>
                                <div style="font-size:12px; color:#888; text-transform:uppercase;
                                    letter-spacing:1px; margin-bottom:4px;">Cotisation calculée</div>
                                <div style="font-size:36px; font-weight:800; color:#27ae60;"
                                     id="cotisation-display">— DH</div>
                            </div>
                        </div>
                        <div style="margin-top:15px; padding:12px; background:#f8faff;
                            border-radius:10px; font-size:13px; color:#666; border-left:3px solid #2e75b6;">
                            <i class="fas fa-info-circle" style="color:#2e75b6;"></i>
                            Échelle ≤ 10 → <strong>50 DH</strong> &nbsp;|&nbsp;
                            Échelle ≥ 11 → <strong>100 DH</strong>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <button type="submit" style="padding:16px; width:100%;
                    background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                    border:none; border-radius:14px; color:white; font-size:16px;
                    font-weight:700; cursor:pointer; transition:all 0.3s;
                    box-shadow:0 4px 15px rgba(46,117,182,0.3); letter-spacing:1px;"
                    onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 25px rgba(46,117,182,0.4)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(46,117,182,0.3)'">
                    <i class="fas fa-user-plus"></i> &nbsp; Créer l'Adhérent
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
        .form-control.is-invalid {
            border-color: #e74c3c !important;
            background-color: #fdf2f2 !important;
        }
    </x-slot>

           <x-slot name="scripts">
<script>
// ------------------------------
// Toggle password visibility
// ------------------------------
function toggleMyPassword(event) {
    event.preventDefault(); // Prevent default button behavior

    // Get password input and eye icon elements
    const pwdInput = document.getElementById('my_password_field');
    const icon = document.getElementById('my_eye_icon');

    // Toggle type and icon
    if (pwdInput.type === 'password') {
        pwdInput.type = 'text';                // Show password
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
        icon.style.color = '#2e75b6';          // Blue color when visible
    } else {
        pwdInput.type = 'password';            // Hide password
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
        icon.style.color = '#aaa';             // Gray color when hidden
    }
}

// ------------------------------
// Update professional email
// ------------------------------
function updateEmail() {
    const prefix = document.getElementById('email_prefix').value;
    const full = prefix ? prefix + '@aos-abht.com' : '@aos-abht.com';
    document.getElementById('email_full').value = full;
    document.getElementById('email_preview').textContent = full;
}

// ------------------------------
// Auto-fill email prefix from first and last name
// ------------------------------
function autoEmail() {
    const prenom = document.querySelector('[name="prenom"]').value.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/\s+/g,'.');
    const nom = document.querySelector('[name="nom"]').value.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/\s+/g,'.');

    if(prenom && nom) {
        document.getElementById('email_prefix').value = prenom + '.' + nom;
        updateEmail(); // Update full email
    }
}

// ------------------------------
// Update cotisation based on echelle
// ------------------------------
function updateCotisation() {
    const echelle = parseInt(document.getElementById('echelle').value);
    const montant = isNaN(echelle) ? '—' : (echelle <= 10 ? '50' : '100');
    document.getElementById('cotisation-display').textContent = montant + ' DH';
}

// ------------------------------
// DOM events
// ------------------------------
document.addEventListener('DOMContentLoaded', () => {
    // Initialize values
    updateEmail();
    updateCotisation();

    // Attach events
    document.querySelector('[name="prenom"]').addEventListener('input', autoEmail);
    document.querySelector('[name="nom"]').addEventListener('input', autoEmail);
});

        </script>
    </x-slot>
</x-app-layout>
