<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-users" style="color:#7ab8f5;"></i> Gestion des Adhérents
    </x-slot>
    <x-slot name="subtitle">Liste complète des adhérents</x-slot>

    <x-slot name="topbarActions">
        <a href="{{ route('adherents.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nouvel Adhérent
        </a>
    </x-slot>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;">
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a3a5c,#2e75b6);">
                <i class="fas fa-users"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Total</div>
                <div class="info-box-number">{{ $adherents->total() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#1a5c2a,#27ae60);">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Actifs</div>
                <div class="info-box-number">{{ $adherents->where('statut','actif')->count() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#c0392b,#f39c12);">
                <i class="fas fa-clock"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">En attente</div>
                <div class="info-box-number">{{ $adherents->where('statut','en_attente')->count() }}</div>
            </div>
        </div>
        <div class="info-box animate">
            <div class="info-box-icon" style="background:linear-gradient(135deg,#4a1a5c,#8e44ad);">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="info-box-content">
                <div class="info-box-text">Retraités</div>
                <div class="info-box-number">{{ $adherents->where('type','retraite')->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card animate">
        <div class="card-header-blue">
            <h3><i class="fas fa-list"></i> Liste des Adhérents</h3>
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="search" class="search-input"
                    placeholder="Rechercher..." style="background:rgba(255,255,255,0.1);
                    border-color:rgba(255,255,255,0.2); color:white;">
            </div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom & Prénom</th>
                        <th>CIN</th>
                        <th>Email Personnel</th> {{-- تمت إضافة العمود هنا --}}
                        <th>Matricule</th>
                        <th>Grade / Échelle</th>
                        <th>Type</th>
                        <th>Cotisation</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($adherents as $adherent)
                    <tr>
                        <td style="color:#aaa; font-size:12px;">{{ $adherent->id }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:36px; height:36px; border-radius:50%;
                                    background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                                    display:flex; align-items:center; justify-content:center;
                                    color:white; font-size:14px; flex-shrink:0;">
                                    {{ strtoupper(substr($adherent->prenom,0,1)) }}
                                </div>
                                <div>
                                    <strong style="color:#1a3a5c;">{{ $adherent->nom }} {{ $adherent->prenom }}</strong>
                                    <div style="font-size:11px; color:#aaa;">
                                        Site: {{ $adherent->email }} {{-- إيميل الموقع الأصلي --}}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $adherent->cin }}</td>
                        {{-- عرض الإيميل الشخصي في عمود منفصل بلون مميز هادئ --}}
                        <td style="color:#27ae60; font-size: 0.9em;">
                            {{ $adherent->email_personnelle ?? '---' }}
                        </td>
                        <td>{{ $adherent->matricule }}</td>
                        <td>
                            {{ $adherent->grade }}
                            <span class="badge badge-secondary">Éch. {{ $adherent->echelle }}</span>
                        </td>
                        <td>
                            @if($adherent->type === 'statutaire')
                                <span class="badge badge-info">Statutaire</span>
                            @elseif($adherent->type === 'detache')
                                <span class="badge badge-warning">Détaché</span>
                            @else
                                <span class="badge badge-success">Retraité</span>
                            @endif
                        </td>
                        <td><strong style="color:#27ae60;">{{ $adherent->montant_cotisation }} DH</strong></td>
                        <td>
                            @if($adherent->statut === 'actif')
                                <span class="badge badge-success">✅ Actif</span>
                            @elseif($adherent->statut === 'en_attente')
                                <span class="badge badge-warning">⏳ En attente</span>
                                <form action="{{ route('adherents.confirmerPaiement', $adherent) }}"
                                    method="POST" style="display:inline; margin-top:4px;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" style="margin-top:4px;">
                                        <i class="fas fa-check"></i> Confirmer
                                    </button>
                                </form>
                            @else
                                <span class="badge badge-danger">❌ Inactif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:5px;">
                                <a href="{{ route('adherents.show', $adherent) }}"
                                    class="btn btn-info btn-sm" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('adherents.edit', $adherent) }}"
                                    class="btn btn-warning btn-sm" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('adherents.destroy', $adherent) }}"
                                    method="POST" style="display:inline;"
                                    onsubmit="return confirm('Supprimer?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" style="text-align:center; padding:40px; color:#aaa;">
                            <i class="fas fa-users fa-2x" style="margin-bottom:10px; display:block;"></i>
                            Aucun adhérent trouvé
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:15px 20px; border-top:1px solid #f0f4f8;">
            {{ $adherents->links() }}
        </div>
    </div>

    <x-slot name="scripts">
        <script>
        document.getElementById('search').addEventListener('keyup', function() {
            let val = this.value.toLowerCase();
            document.querySelectorAll('#tableBody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
            });
        });
        </script>
    </x-slot>

</x-app-layout>
