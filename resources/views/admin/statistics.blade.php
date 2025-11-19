@extends('layouts.admin')

@section('title', 'Statistics')
@section('page-title', 'Statistics & Reports')

@section('extra-css')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Monthly Revenue ({{ date('Y') }})</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Orders by Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Revenue Breakdown</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Revenue</th>
                                    <th>Orders</th>
                                    <th>Average Order</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthly_revenue as $data)
                                <tr>
                                    <td>{{ date('F', mktime(0, 0, 0, $data->month, 1)) }}</td>
                                    <td>Rp {{ number_format($data->revenue, 0, ',', '.') }}</td>
                                    <td>{{ $data->count ?? 0 }}</td>
                                    <td>Rp {{ number_format($data->count ? $data->revenue / $data->count : 0, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueData = @json($monthly_revenue);
const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const revenues = new Array(12).fill(0);

revenueData.forEach(item => {
    revenues[item.month - 1] = item.revenue;
});

new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue (Rp)',
            data: revenues,
            borderColor: '#111',
            backgroundColor: 'rgba(17, 17, 17, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusData = @json($order_status_stats);
const statusLabels = statusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1));
const statusCounts = statusData.map(item => item.count);

new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: statusLabels,
        datasets: [{
            data: statusCounts,
            backgroundColor: [
                '#ffc107',
                '#0dcaf0',
                '#0d6efd',
                '#198754',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endsection
