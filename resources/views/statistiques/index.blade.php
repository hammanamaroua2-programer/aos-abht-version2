<x-app-layout>
    <x-slot name="title">
        <i class="fas fa-chart-bar" style="color:#7ab8f5;"></i> Statistiques
    </x-slot>
    <x-slot name="subtitle">Analyses et rapports par période</x-slot>

    {{-- Filter Bar --}}
    <div style="background:linear-gradient(135deg,#0a1628,#1a3a5c,#2e75b6);
        padding:18px 25px; border-radius:14px; margin-bottom:25px;
        display:flex; align-items:center; gap:15px;
        box-shadow:0 8px 25px rgba(46,117,182,0.3); position:relative; overflow:hidden;">
        <div style="position:absolute; top:-30px; right:-30px; width:150px; height:150px;
            background:rgba(255,255,255,0.03); border-radius:50%;"></div>
        <div style="z-index:1; display:flex; align-items:center; gap:8px;">
            <div style="width:36px; height:36px; background:rgba(255,255,255,0.1);
                border-radius:10px; display:flex; align-items:center; justify-content:center;">
                <i class="fas fa-filter" style="color:#7ab8f5;"></i>
            </div>
            <span style="color:white; font-weight:700; font-size:13px;">FILTRES</span>
        </div>
        <select id="filterAnnee" onchange="loadStats()"
            style="background:white; border:none; border-radius:8px; color:#1a3a5c;
            padding:9px 16px; font-size:13px; font-weight:600; cursor:pointer; outline:none;
            box-shadow:0 2px 8px rgba(0,0,0,0.1); z-index:1;">
            @for($y = date('Y'); $y >= date('Y')-5; $y--)
            <option value="{{ $y }}" {{ date('Y')==$y?'selected':'' }}>{{ $y }}</option>
            @endfor
        </select>
        <select id="filterMois" onchange="loadStats()"
            style="background:white; border:none; border-radius:8px; color:#1a3a5c;
            padding:9px 16px; font-size:13px; font-weight:600; cursor:pointer; outline:none;
            box-shadow:0 2px 8px rgba(0,0,0,0.1); z-index:1;">
            <option value="">Tous les mois</option>
            @foreach(['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'] as $i => $m)
            <option value="{{ $i+1 }}">{{ $m }}</option>
            @endforeach
        </select>
        <div style="margin-left:auto; z-index:1;">
            <button onclick="exportPDF()"
                style="padding:9px 18px; background:rgba(255,255,255,0.15);
                border:1px solid rgba(255,255,255,0.3); border-radius:8px;
                color:white; font-size:13px; cursor:pointer; font-weight:600; margin-right:8px;"
                onmouseover="this.style.background='rgba(255,255,255,0.25)'"
                onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fas fa-file-pdf"></i> PDF
            </button>
            <button onclick="window.print()"
                style="padding:9px 18px; background:rgba(255,255,255,0.15);
                border:1px solid rgba(255,255,255,0.3); border-radius:8px;
                color:white; font-size:13px; cursor:pointer; font-weight:600;"
                onmouseover="this.style.background='rgba(255,255,255,0.25)'"
                onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fas fa-print"></i> Imprimer
            </button>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:25px;"
        id="statsCards">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#eef4fd;
                    color:#2e75b6; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-users"></i>
                </div>
                <div style="font-size:32px; font-weight:800; color:#1a3a5c;" id="statAdherents">
                    {{ \App\Models\Adherent::count() }}
                </div>
                <div style="font-size:12px; color:#888;">Total Adhérents</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#edfaf1;
                    color:#27ae60; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-gift"></i>
                </div>
                <div style="font-size:32px; font-weight:800; color:#1a3a5c;" id="statAides">
                    @php try { echo \App\Models\AideBeneficiaire::where('statut','approuve')->count(); } catch(\Exception $e) { echo 0; } @endphp
                </div>
                <div style="font-size:12px; color:#888;">Aides Approuvées</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#e74c3c,#c0392b);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#fdf0ee;
                    color:#e74c3c; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-money-bill"></i>
                </div>
                <div style="font-size:32px; font-weight:800; color:#1a3a5c;" id="statDepenses">
                    @php try { echo number_format(\App\Models\Depense::whereYear('date_depense', date('Y'))->sum('montant'), 0); } catch(\Exception $e) { echo 0; } @endphp
                </div>
                <div style="font-size:12px; color:#888;">Dépenses (DH)</div>
            </div>
        </div>
        <div class="card animate" style="overflow:hidden;">
            <div style="height:5px; background:linear-gradient(90deg,#4a1a5c,#8e44ad);"></div>
            <div style="padding:20px;">
                <div style="width:46px; height:46px; border-radius:12px; background:#f5eef8;
                    color:#8e44ad; font-size:19px; display:flex; align-items:center;
                    justify-content:center; margin-bottom:12px;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div style="font-size:32px; font-weight:800; color:#1a3a5c;" id="statEvenements">
                    {{ \App\Models\Evenement::count() }}
                </div>
                <div style="font-size:12px; color:#888;">Événements</div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:25px;">
        <div class="card animate" style="padding:22px;">
            <div style="font-weight:700; color:#1a3a5c; font-size:15px; margin-bottom:5px;">
                📈 Évolution des Adhésions
            </div>
            <div style="font-size:12px; color:#aaa; margin-bottom:20px;">Par mois</div>
            <canvas id="adhesionsChart" height="100"></canvas>
        </div>
        <div class="card animate" style="padding:22px;">
            <div style="font-weight:700; color:#1a3a5c; font-size:15px; margin-bottom:5px;">
                🥧 Types d'Adhérents
            </div>
            <div style="font-size:12px; color:#aaa; margin-bottom:20px;">Répartition</div>
            <canvas id="typesChart" height="200"></canvas>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:25px;">
        <div class="card animate" style="padding:22px;">
            <div style="font-weight:700; color:#1a3a5c; font-size:15px; margin-bottom:5px;">
                💰 Dépenses par Catégorie
            </div>
            <div style="font-size:12px; color:#aaa; margin-bottom:20px;">Répartition budgétaire</div>
            <canvas id="depensesChart" height="150"></canvas>
        </div>
        <div class="card animate" style="padding:22px;">
            <div style="font-weight:700; color:#1a3a5c; font-size:15px; margin-bottom:5px;">
                🎁 Aides par Type
            </div>
            <div style="font-size:12px; color:#aaa; margin-bottom:20px;">Distribution des aides</div>
            <canvas id="aidesChart" height="150"></canvas>
        </div>
    </div>

    {{-- Tables Récapitulatives --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a3a5c,#2e75b6);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                <strong style="color:#1a3a5c;">📊 Résumé Adhérents</strong>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Nombre</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = \App\Models\Adherent::count();
                        $types = ['statutaire'=>'Statutaires','detache'=>'Détachés','retraite'=>'Retraités'];
                    @endphp
                    @foreach($types as $key => $label)
                    @php $count = \App\Models\Adherent::where('type',$key)->count(); @endphp
                    <tr>
                        <td>{{ $label }}</td>
                        <td><strong style="color:#1a3a5c;">{{ $count }}</strong></td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <div style="flex:1; height:6px; background:#f0f4f8; border-radius:10px;">
                                    <div style="height:100%; width:{{ $total > 0 ? round($count/$total*100) : 0 }}%;
                                        background:#2e75b6; border-radius:10px;"></div>
                                </div>
                                <span style="font-size:12px; color:#888; width:30px;">
                                    {{ $total > 0 ? round($count/$total*100) : 0 }}%
                                </span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card animate" style="overflow:hidden;">
            <div style="height:4px; background:linear-gradient(90deg,#1a5c2a,#27ae60);"></div>
            <div style="padding:18px 22px; border-bottom:1px solid #f0f4f8;">
                <strong style="color:#1a3a5c;">💰 Résumé Financier {{ date('Y') }}</strong>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Indicateur</th>
                        <th>Valeur</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        try {
                            $budget = \App\Models\Budget::anneeEnCours();
                            $budgetTotal = $budget->montant_total;
                            $budgetRestant = $budget->montant_restant;
                            $totalDepenses = \App\Models\Depense::whereYear('date_depense', date('Y'))->sum('montant');
                            $totalAides = \App\Models\Depense::whereYear('date_depense', date('Y'))->where('categorie','aide')->sum('montant');
                            $totalPrets = \App\Models\Pret::where('statut','en_cours')->sum('montant_restant');
                        } catch(\Exception $e) {
                            $budgetTotal = $budgetRestant = $totalDepenses = $totalAides = $totalPrets = 0;
                        }
                    @endphp
                    <tr>
                        <td>Budget Total</td>
                        <td><strong style="color:#2e75b6;">{{ number_format($budgetTotal, 2) }} DH</strong></td>
                    </tr>
                    <tr>
                        <td>Budget Restant</td>
                        <td><strong style="color:#27ae60;">{{ number_format($budgetRestant, 2) }} DH</strong></td>
                    </tr>
                    <tr>
                        <td>Total Dépenses</td>
                        <td><strong style="color:#e74c3c;">{{ number_format($totalDepenses, 2) }} DH</strong></td>
                    </tr>
                    <tr>
                        <td>Dépenses Aides</td>
                        <td><strong style="color:#8e44ad;">{{ number_format($totalAides, 2) }} DH</strong></td>
                    </tr>
                    <tr>
                        <td>Prêts en cours</td>
                        <td><strong style="color:#f39c12;">{{ number_format($totalPrets, 2) }} DH</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <x-slot name="scripts">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
        <script>
        // Chart 1 - Adhésions
        const adhesionsChart = new Chart(document.getElementById('adhesionsChart'), {
            type: 'line',
            data: {
                labels: ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'],
                datasets: [{
                    label: 'Adhérents',
                    data: [
                        @for($i=1; $i<=12; $i++)
                        {{ \App\Models\Adherent::whereYear('created_at', date('Y'))->whereMonth('created_at', $i)->count() }},
                        @endfor
                    ],
                    borderColor: '#2e75b6',
                    backgroundColor: 'rgba(46,117,182,0.1)',
                    tension: 0.4, fill: true,
                    pointBackgroundColor: '#7ab8f5', pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#1a3a5c' }
                },
                scales: {
                    x: { grid: { color: '#f0f4f8' }, ticks: { color: '#aaa', font: { size: 11 } } },
                    y: { grid: { color: '#f0f4f8' }, ticks: { color: '#aaa', stepSize: 1 } }
                }
            }
        });

        // Chart 2 - Types
        const typesChart = new Chart(document.getElementById('typesChart'), {
            type: 'doughnut',
            data: {
                labels: ['Statutaires', 'Détachés', 'Retraités'],
                datasets: [{
                    data: [
                        {{ \App\Models\Adherent::where('type','statutaire')->count() }},
                        {{ \App\Models\Adherent::where('type','detache')->count() }},
                        {{ \App\Models\Adherent::where('type','retraite')->count() }},
                    ],
                    backgroundColor: ['#2e75b6','#f39c12','#27ae60'],
                    borderColor: 'white', borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color:'#555', padding:12, font:{size:11}, usePointStyle:true }
                    }
                },
                cutout: '60%',
            }
        });

        // Chart 3 - Dépenses
        const depensesChart = new Chart(document.getElementById('depensesChart'), {
            type: 'bar',
            data: {
                labels: ['Aides','Événements','Achats','Salaires','Loyer','Autre'],
                datasets: [{
                    data: [
                        @php
                            $cats = ['aide','evenement','achat','salaire','loyer','autre'];
                            foreach($cats as $cat) {
                                try {
                                    echo \App\Models\Depense::whereYear('date_depense', date('Y'))->where('categorie',$cat)->sum('montant') . ',';
                                } catch(\Exception $e) { echo '0,'; }
                            }
                        @endphp
                    ],
                    backgroundColor: [
                        'rgba(46,117,182,0.8)','rgba(142,68,173,0.8)',
                        'rgba(39,174,96,0.8)','rgba(243,156,18,0.8)',
                        'rgba(231,76,60,0.8)','rgba(136,136,136,0.8)',
                    ],
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#888', font: { size: 10 } } },
                    y: { grid: { color: '#f0f4f8' }, ticks: { color: '#aaa' } }
                }
            }
        });

        // Chart 4 - Aides
        const aidesChart = new Chart(document.getElementById('aidesChart'), {
            type: 'pie',
            data: {
                labels: ['Scolaire','Hajj','Naissance','Mariage','Décès','Ramadan','Prêt','Autre'],
                datasets: [{
                    data: [
                        @php
                            $types = ['entree_scolaire','hajj','naissance','mariage','deces','panier_ramadan','pret','autre'];
                            foreach($types as $type) {
                                try {
                                    echo \App\Models\Aide::where('type',$type)->count() . ',';
                                } catch(\Exception $e) { echo '0,'; }
                            }
                        @endphp
                    ],
                    backgroundColor: [
                        '#2e75b6','#f39c12','#27ae60','#8e44ad',
                        '#e74c3c','#1abc9c','#3498db','#888'
                    ],
                    borderColor: 'white', borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color:'#555', padding:8, font:{size:10}, usePointStyle:true }
                    }
                }
            }
        });

        function loadStats() {
            const annee = document.getElementById('filterAnnee').value;
            const mois = document.getElementById('filterMois').value;
            fetch(`/api/dashboard-stats?annee=${annee}&mois=${mois}`)
                .then(r => r.json())
                .then(data => {
                    document.getElementById('statAdherents').textContent = data.totalAdherents;
                    adhesionsChart.data.datasets[0].data = data.adhesionsParMois;
                    adhesionsChart.update();
                }).catch(() => {});
        }

        function exportPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            const annee = document.getElementById('filterAnnee').value;
            const moisSelect = document.getElementById('filterMois');
            const moisText = moisSelect.options[moisSelect.selectedIndex].text;

            // Header - Design Modern
            doc.setFillColor(26, 58, 92);
            doc.rect(0, 0, 210, 40, 'F');
            
            doc.setFontSize(22);
            doc.setTextColor(255, 255, 255);
            doc.text("RAPPORT STATISTIQUE", 105, 20, { align: 'center' });
            
            doc.setFontSize(11);
            doc.text(`Période: ${moisText} ${annee} | Généré le: ${new Date().toLocaleDateString()}`, 105, 30, { align: 'center' });

            // 1. Résumé Global
            doc.setFontSize(16);
            doc.setTextColor(26, 58, 92);
            doc.text("1. Résumé Global", 14, 55);
            
            const globalData = [
                ["Indicateur", "Valeur"],
                ["Total Adhérents", document.getElementById('statAdherents').innerText.trim()],
                ["Aides Approuvées", document.getElementById('statAides').innerText.trim()],
                ["Dépenses Totales", document.getElementById('statDepenses').innerText.trim() + " DH"],
                ["Événements Organisés", document.getElementById('statEvenements').innerText.trim()]
            ];

            doc.autoTable({
                startY: 60,
                head: [globalData[0]],
                body: globalData.slice(1),
                theme: 'striped',
                headStyles: { fillColor: [26, 58, 92], fontStyle: 'bold' },
                styles: { fontSize: 11, cellPadding: 5 }
            });

            // 2. Répartition des Adhérents
            doc.text("2. Répartition des Adhérents", 14, doc.lastAutoTable.finalY + 15);
            
            const typesData = [];
            typesChart.data.labels.forEach((label, i) => {
                typesData.push([label, typesChart.data.datasets[0].data[i]]);
            });

            doc.autoTable({
                startY: doc.lastAutoTable.finalY + 20,
                head: [["Catégorie d'Adhérent", "Nombre"]],
                body: typesData,
                theme: 'grid',
                headStyles: { fillColor: [46, 117, 182] }
            });

            // 3. Évolution des Adhésions
            doc.addPage();
            doc.text("3. Évolution des Adhésions", 14, 20);
            
            const adData = [];
            adhesionsChart.data.labels.forEach((label, i) => {
                adData.push([label, adhesionsChart.data.datasets[0].data[i]]);
            });

            doc.autoTable({
                startY: 25,
                head: [["Mois", "Nouveaux Adhérents"]],
                body: adData,
                theme: 'striped',
                headStyles: { fillColor: [46, 117, 182] }
            });

            // 4. Dépenses par Catégorie
            doc.text("4. Dépenses par Catégorie", 14, doc.lastAutoTable.finalY + 15);
            
            const depData = [];
            depensesChart.data.labels.forEach((label, i) => {
                const val = depensesChart.data.datasets[0].data[i];
                depData.push([label, new Intl.NumberFormat('fr-FR').format(val) + " DH"]);
            });

            doc.autoTable({
                startY: doc.lastAutoTable.finalY + 20,
                head: [["Catégorie", "Montant Total"]],
                body: depData,
                theme: 'grid',
                headStyles: { fillColor: [231, 76, 60] }
            });

            // 5. Aides par Type
            doc.addPage();
            doc.text("5. Répartition des Aides", 14, 20);
            
            const aidesDataArr = [];
            aidesChart.data.labels.forEach((label, i) => {
                aidesDataArr.push([label, aidesChart.data.datasets[0].data[i]]);
            });

            doc.autoTable({
                startY: 25,
                head: [["Type d'Aide", "Nombre d'Attributions"]],
                body: aidesDataArr,
                theme: 'striped',
                headStyles: { fillColor: [142, 68, 173] }
            });

            // 6. Résumé Financier
            doc.text("6. Résumé Financier", 14, doc.lastAutoTable.finalY + 15);
            
            const finData = [];
            const tables = document.querySelectorAll('table');
            const finTable = tables[1]; // The second table is the financial summary
            if (finTable) {
                const rows = finTable.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const cells = row.querySelectorAll('td');
                    if (cells.length >= 2) {
                        finData.push([cells[0].innerText.trim(), cells[1].innerText.trim()]);
                    }
                });
            }

            doc.autoTable({
                startY: doc.lastAutoTable.finalY + 20,
                head: [["Indicateur", "Valeur"]],
                body: finData,
                theme: 'grid',
                headStyles: { fillColor: [39, 174, 96] }
            });

            // Footer
            const pageCount = doc.internal.getNumberOfPages();
            for(let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(10);
                doc.setTextColor(150);
                doc.text(`Page ${i} / ${pageCount}`, 190, 285, { align: 'right' });
                doc.text("Association des Oeuvres Sociales - ABHT", 14, 285);
            }

            doc.save(`Rapport_Statistiques_${annee}.pdf`);
        }
        </script>
    </x-slot>

</x-app-layout>
