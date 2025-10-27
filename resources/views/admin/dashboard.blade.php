@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="text-center text-primary mb-4"><i class="bi bi-speedometer2"></i> Tableau de bord Admin</h2>

    {{-- Graphique des ventes --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-bar-chart-fill text-info"></i> Statistiques des ventes</h5>
        </div>
        <div class="card-body">
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>

    {{-- Bouton Export --}}
    <div class="text-end mb-4">
        <a href="{{ route('admin.export-report') }}" class="btn btn-outline-primary">
            <i class="bi bi-download"></i> Exporter le rapport
        </a>
    </div>

    {{-- Statistiques clients --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-people-fill text-success"></i> Statistiques des clients</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Client</th>
                            <th>Email</th>
                            <th>Points</th>
                            <th>Commandes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                            <tr>
                                <td><strong>{{ $customer->name }}</strong></td>
                                <td>{{ $customer->email }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $customer->points }} pts</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $customer->orders_count }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');

    const productNames = @json($sales->pluck('product.name')->map(function($name) {
        return wordwrap($name, 15, "\n");
    }));

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: productNames,
            datasets: [
                {
                    label: 'Ventes passées',
                    data: @json($sales->pluck('total_sales')),
                    backgroundColor: 'rgba(54, 162, 235, 0.7)'
                },
                {
                    label: 'Prédiction (prochaine période)',
                    data: @json($predictions->pluck('predicted_sales')),
                    backgroundColor: 'rgba(255, 99, 132, 0.7)'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        title: function(tooltipItems) {
                            // Retourner le label original sans coupure
                            const fullNames = @json($sales->pluck('product.name'));
                            return fullNames[tooltipItems[0].dataIndex];
                        }
                    }
                },
                legend: {
                    labels: {
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 13
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });
</script>

@endsection
