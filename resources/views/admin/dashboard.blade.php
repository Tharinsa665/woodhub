@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Admin Dashboard</h2>

<!-- Cards Row -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="me-3 text-primary"><i class='bx bxs-dollar-circle bx-lg'></i></div>
                <div>
                    <h5> Rs. 12,450</h5>
                    <small>Total Sales</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="me-3 text-success"><i class='bx bx-cart bx-lg'></i></div>
                <div>
                    <h5>1,245</h5>
                    <small>Total Orders</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="me-3 text-warning"><i class='bx bx-user bx-lg'></i></div>
                <div>
                    <h5>980</h5>
                    <small>Customers</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="me-3 text-danger"><i class='bx bx-line-chart bx-lg'></i></div>
                <div>
                    <h5>8%</h5>
                    <small>Growth</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sales Chart -->
<div class="sales-chart bg-white p-3 rounded shadow-sm">
    <h5 class="mb-3">Monthly Sales Overview</h5>
    <canvas id="salesChart" height="100"></canvas>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul'],
        datasets: [{
            label: 'Sales ($)',
            data: [1200,1900,3000,2500,3200,2800,4000],
            borderColor: '#007bff',
            backgroundColor: 'rgba(0,123,255,0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } }
    }
});
</script>
@endpush
