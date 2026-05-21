<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-user-tie" style="color:#7ab8f5;"></i> Agents
    </x-slot>
    <x-slot name="subtitle">Liste des agents — Traçabilité</x-slot>

    @if(session('success'))
    <div class="alert alert-success animate">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Stats --}}
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:25px;">
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a3a5c,#2e75b6);">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Total Agents</div>
                <div class="info-box-number">{{ $agents->total() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a5c3a,#16a085);">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Ce mois</div>
                <div class="info-box-number">
                    {{ \App\Models\AgentTracabilite::whereMonth('date_operation', date('m'))->count() }}
                </div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#4a1a5c,#8e44ad);">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Cette année</div>
                <div class="info-box-number">
                    {{ \App\Models\AgentTracabilite::whereYear('date_operation', date('Y'))->count() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Layout: Liste gauche + Form droite --}}
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:25px; align-items:start;">

        {{-- LISTE --}}
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; justify-content:space-between;">
                <strong style="color:#1a3a5c;">
                    <i class="fas fa-user-tie" style="color:#2e75b6;"></i>
                    Liste des Agents
                </strong>
                <span style="font-size:11px; color:#aaa; font-style:italic;">
                    ⚠️ Traçabilité uniquement
                </span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Agent</th>
                            <th>Matricule</th>
                            <th>Contact</th>
                            <th>Type Opération</th>
                            <th>Date</th>
                            <th>Note</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agents as $agent)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:36px; height:36px; border-radius:50%;
                                        background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                        display:flex; align-items:center; justify-content:center;
                                        color:white; font-size:13px; font-weight:700; flex-shrink:0;">
                                        {{ strtoupper(substr($agent->prenom ?? $agent->nom, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:600; color:#1a3a5c; font-size:13px;">
                                            {{ $agent->prenom }} {{ $agent->nom }}
                                        </div>
                                        @if($agent->email)
                                        <div style="font-size:11px; color:#aaa;">{{ $agent->email }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ $agent->matricule }}</span>
                            </td>
                            <td>
                                @if($agent->telephone)
                                <div style="font-size:12px; color:#555;">
                                    <i class="fas fa-phone" style="color:#2e75b6; font-size:10px;"></i>
                                    {{ $agent->telephone }}
                                </div>
                                @endif
                                @if($agent->adresse)
                                <div style="font-size:11px; color:#aaa;">
                                    {{ Str::limit($agent->adresse, 20) }}
                                </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $agent->type_operation ?? '—' }}
                                </span>
                            </td>
                            <td style="color:#555; font-size:13px;">
                                {{ $agent->date_operation->format('d/m/Y') }}
                            </td>
                            <td>
                                <small style="color:#888;">
                                    {{ Str::limit($agent->note ?? '—', 25) }}
                                </small>
                            </td>
                            <td>
                                <div style="display:flex; gap:5px;">
                                    <a href="{{ route('agents.show', $agent) }}"
                                        class="btn btn-info btn-sm" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('agents.edit', $agent) }}"
                                        class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('agents.destroy', $agent) }}"
                                        method="POST" onsubmit="return confirm('Supprimer?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:40px; color:#aaa;">
                                <i class="fas fa-user-tie fa-2x"
                                    style="display:block; margin-bottom:10px; color:#ddd;"></i>
                                Aucun agent enregistré
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="padding:0 20px 5px;">
                {{ $agents->links() }}
            </div>
        </div>

        {{-- FORMULAIRE DROITE --}}
        <div class="card animate" style="overflow:hidden; position:sticky; top:20px;">
            <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;
                display:flex; align-items:center; gap:10px;">
                <div style="width:32px; height:32px; background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                    border-radius:8px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-plus" style="color:white; font-size:13px;"></i>
                </div>
                <strong style="color:#1a3a5c;">Nouvel Agent</strong>
            </div>
            <div style="padding:22px;">
                <form action="{{ route('agents.store') }}" method="POST">
                    @csrf
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
                        <div>
                            <label class="field-label">Prénom</label>
                            <input type="text" name="prenom" class="form-control"
                                placeholder="Prénom">
                        </div>
                        <div>
                            <label class="field-label">Nom *</label>
                            <input type="text" name="nom" class="form-control"
                                placeholder="Nom" required>
                        </div>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label class="field-label">Matricule *</label>
                        <input type="text" name="matricule" class="form-control"
                            placeholder="MAT-001" required>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label class="field-label">Email</label>
                        <input type="email" name="email" class="form-control"
                            placeholder="email@example.com">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label class="field-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control"
                            placeholder="06XXXXXXXX">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label class="field-label">Adresse</label>
                        <input type="text" name="adresse" class="form-control"
                            placeholder="Adresse...">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label class="field-label">Type Opération</label>
                        <input type="text" name="type_operation" class="form-control"
                            placeholder="Ex: Paiement, Prime...">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label class="field-label">Date *</label>
                        <input type="date" name="date_operation" class="form-control"
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div style="margin-bottom:18px;">
                        <label class="field-label">Note</label>
                        <textarea name="note" class="form-control" rows="2"
                            placeholder="Remarques..."></textarea>
                    </div>
                    <button type="submit"
                        style="width:100%; padding:12px;
                        background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        border:none; border-radius:10px; color:white;
                        font-size:14px; font-weight:700; cursor:pointer;
                        box-shadow:0 4px 12px rgba(46,117,182,0.35);
                        transition:all 0.2s;"
                        onmouseover="this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.transform='none'">
                        <i class="fas fa-plus-circle"></i> Ajouter Agent
                    </button>
                </form>
            </div>
        </div>

    </div>

    <x-slot name="styles">
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #e8edf2; border-radius: 10px;
            font-size: 13px; color: #333; outline: none;
            transition: all 0.3s; background: #fafbfd;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #2e75b6;
            box-shadow: 0 0 0 3px rgba(46,117,182,0.1);
            background: white;
        }
        .field-label {
            display: block; font-size: 11px; font-weight: 700;
            color: #888; text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 6px;
        }
    </x-slot>

</x-app-layout>
