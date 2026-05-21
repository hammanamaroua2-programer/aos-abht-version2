<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-hand-holding-heart" style="color:#7ab8f5;"></i> Mes Aides
    </x-slot>
    <x-slot name="subtitle">Historique de mes demandes d'aides</x-slot>

    @if(session('success'))
        <div class="alert alert-success animate">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Aides disponibles --}}
    @if($aidesDisponibles->count() > 0)
    <div class="card animate" style="margin-bottom:25px;">
        <div class="card-header-blue">
            <h3><i class="fas fa-bell"></i> Aides Disponibles — Demandez maintenant !</h3>
            <span style="background:rgba(255,255,255,0.2); color:white;
                padding:3px 10px; border-radius:20px; font-size:12px;">
                {{ $aidesDisponibles->count() }} disponible(s)
            </span>
        </div>
        <div style="padding:20px; display:grid; grid-template-columns:repeat(3,1fr); gap:15px;">
            @foreach($aidesDisponibles as $aide)
            <div style="border:2px solid #e8edf2; border-radius:14px; padding:20px;
                transition:all 0.3s; cursor:pointer;"
                onmouseover="this.style.borderColor='#2e75b6'; this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(46,117,182,0.15)'"
                onmouseout="this.style.borderColor='#e8edf2'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="font-size:30px; margin-bottom:10px; text-align:center;">
                    @switch($aide->type)
                        @case('entree_scolaire') 🎒 @break
                        @case('hajj') 🕌 @break
                        @case('naissance') 👶 @break
                        @case('mariage') 💍 @break
                        @case('deces') 🖤 @break
                        @case('panier_ramadan') 🌙 @break
                        @case('pret') 💰 @break
                        @default 📋
                    @endswitch
                </div>
                <div style="font-weight:700; color:#1a3a5c; font-size:14px;
                    margin-bottom:5px; text-align:center;">
                    {{ $aide->titre }}
                </div>
                <div style="text-align:center; margin-bottom:10px;">
                    <span style="font-size:22px; font-weight:800; color:#27ae60;">
                        {{ number_format($aide->montant_fixe, 0) }} DH
                    </span>
                </div>
                @if($aide->date_limite)
                <div style="font-size:11px; color:#aaa; text-align:center; margin-bottom:10px;">
                    <i class="fas fa-calendar"></i>
                    Limite : {{ $aide->date_limite->format('d/m/Y') }}
                </div>
                @endif
                <form action="{{ route('aides.demander', $aide) }}" method="POST">
                    @csrf
                    <button type="submit" style="width:100%; padding:10px;
                        background:linear-gradient(135deg,#1a3a5c,#2e75b6);
                        border:none; border-radius:10px; color:white;
                        font-size:13px; font-weight:700; cursor:pointer; transition:all 0.3s;">
                        <i class="fas fa-hand-holding-heart"></i> Demander
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Mes demandes --}}
    <div class="card animate">
        <div class="card-header-blue">
            <h3><i class="fas fa-history"></i> Historique de mes demandes</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Aide</th>
                        <th>Type</th>
                        <th>Montant accordé</th>
                        <th>Chèques</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Note</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mesAides as $ben)
                    <tr>
                        <td style="color:#aaa; font-size:12px;">{{ $ben->id }}</td>
                        <td>
                            <strong style="color:#1a3a5c;">{{ $ben->aide->titre }}</strong>
                        </td>
                        <td>{{ $ben->aide->type_label }}</td>
                        <td>
                            @if($ben->statut === 'approuve')
                                <strong style="color:#27ae60;">{{ number_format($ben->montant_accorde, 0) }} DH</strong>
                            @else
                                <span style="color:#aaa;">—</span>
                            @endif
                        </td>
                        <td style="text-align:center;">{{ $ben->nb_cheques }}</td>
                        <td>{{ $ben->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($ben->statut === 'approuve')
                                <span class="badge badge-success">✅ Approuvée</span>
                            @elseif($ben->statut === 'en_attente')
                                <span class="badge badge-warning">⏳ En attente</span>
                            @else
                                <span class="badge badge-danger">❌ Refusée</span>
                            @endif
                        </td>
                        <td>
                            <small style="color:#888;">{{ $ben->note ?? '—' }}</small>
                        </td>
                        <td>
                            <a href="{{ route('aides.show', $ben->aide) }}"
                                class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>

                    {{-- Choix Estivage --}}
                    @if($ben->statut === 'approuve' && $ben->aide->type === 'estivage' && !$ben->choix_fait)
                    <tr>
                        <td colspan="9" style="padding:0;">
                            <div style="margin:0 20px 12px; padding:18px; background:linear-gradient(135deg,#eafaf1,#f0fdf6);
                                border-radius:12px; border:1.5px solid #a8e6c0;">
                                <div style="font-size:14px; font-weight:800; color:#16a085; margin-bottom:12px;
                                    display:flex; align-items:center; gap:8px;">
                                    🏖️ Aide Estivage Acceptée — Faites votre choix
                                </div>
                                <form action="{{ route('aides.estivageChoix', $ben) }}" method="POST">
                                    @csrf
                                    <div style="margin-bottom:10px;">
                                        <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                                            letter-spacing:1px; display:block; margin-bottom:6px;">Type d'aide</label>
                                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                            <label id="label_cheque_{{ $ben->id }}"
                                                style="border:2px solid #27ae60; background:linear-gradient(135deg,#edfaf1,#f8fffb);
                                                border-radius:10px; padding:12px; cursor:pointer; text-align:center;
                                                font-size:13px; font-weight:700; transition:all 0.3s;"
                                                onclick="toggleEstivage({{ $ben->id }}, 'cheque')">
                                                <input type="radio" name="estivage_type" value="cheque" checked style="display:none;">
                                                🏦 Chèque
                                            </label>
                                            <label id="label_appartement_{{ $ben->id }}"
                                                style="border:2px solid #e8edf2; border-radius:10px; padding:12px;
                                                cursor:pointer; text-align:center; font-size:13px; font-weight:700;
                                                transition:all 0.3s;"
                                                onclick="toggleEstivage({{ $ben->id }}, 'appartement')">
                                                <input type="radio" name="estivage_type" value="appartement" style="display:none;">
                                                🏠 Appartement
                                            </label>
                                        </div>
                                    </div>
                                    <div id="appart_{{ $ben->id }}" style="display:none; margin-bottom:10px;">
                                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                            <div>
                                                <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                                                    letter-spacing:1px; display:block; margin-bottom:4px;">Ville</label>
                                                <select name="estivage_ville" class="form-control"
                                                    style="width:100%; padding:8px 12px; border:1.5px solid #e8edf2;
                                                    border-radius:8px; font-size:13px; outline:none;">
                                                    <option value="">-- Choisir une ville --</option>
                                                    @foreach($villesEstivage as $v)
                                                    <option value="{{ $v['nom'] }}">{{ $v['nom'] }} — {{ number_format($v['montant'], 0) }} DH</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase;
                                                    letter-spacing:1px; display:block; margin-bottom:4px;">Mois</label>
                                                <select name="estivage_mois" class="form-control"
                                                    style="width:100%; padding:8px 12px; border:1.5px solid #e8edf2;
                                                    border-radius:8px; font-size:13px; outline:none;">
                                                    <option value="">-- Choisir un mois --</option>
                                                    @foreach($moisEstivage as $m)
                                                    <option value="{{ $m }}">{{ $m }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" style="width:100%; padding:10px; border:none;
                                        border-radius:10px; background:linear-gradient(135deg,#1a5c2a,#27ae60);
                                        color:white; font-size:13px; font-weight:700; cursor:pointer; transition:all 0.3s;"
                                        onmouseover="this.style.transform='translateY(-2px)'"
                                        onmouseout="this.style.transform='translateY(0)'">
                                        <i class="fas fa-check"></i> Confirmer le choix
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @elseif($ben->statut === 'approuve' && $ben->aide->type === 'estivage' && $ben->choix_fait)
                    <tr>
                        <td colspan="9" style="padding:0;">
                            <div style="margin:0 20px 8px; padding:10px 14px; background:#edfaf1;
                                border-radius:8px; font-size:12px; color:#16a085; font-weight:600;
                                display:flex; align-items:center; gap:8px;">
                                ✅ Choix confirmé :
                                {{ $ben->estivage_type === 'appartement'
                                    ? '🏠 Appartement — '.$ben->estivage_ville.' — '.$ben->estivage_mois
                                    : '🏦 Chèque' }}
                            </div>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:40px; color:#aaa;">
                            <i class="fas fa-hand-holding-heart fa-2x"
                                style="margin-bottom:10px; display:block;"></i>
                            Aucune demande d'aide
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:15px 20px; border-top:1px solid #f0f4f8;">
            {{ $mesAides->links() }}
        </div>
    </div>

    <x-slot name="scripts">
        <script>
        function toggleEstivage(benId, type) {
            const appart = document.getElementById('appart_' + benId);
            const labelCheque = document.getElementById('label_cheque_' + benId);
            const labelAppart = document.getElementById('label_appartement_' + benId);

            if (type === 'appartement') {
                appart.style.display = 'block';
                labelAppart.style.borderColor = '#27ae60';
                labelAppart.style.background = 'linear-gradient(135deg,#edfaf1,#f8fffb)';
                labelCheque.style.borderColor = '#e8edf2';
                labelCheque.style.background = 'white';
            } else {
                appart.style.display = 'none';
                labelCheque.style.borderColor = '#27ae60';
                labelCheque.style.background = 'linear-gradient(135deg,#edfaf1,#f8fffb)';
                labelAppart.style.borderColor = '#e8edf2';
                labelAppart.style.background = 'white';
            }

            labelCheque.querySelector('input').checked = (type === 'cheque');
            labelAppart.querySelector('input').checked = (type === 'appartement');
        }
        </script>
    </x-slot>

</x-app-layout>
