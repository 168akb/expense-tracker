@extends('layouts.header')

@section('title', 'Dashboard')

@section('content')
                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Expenses</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp{{ number_format($data['totalExpense'], 0, ',', '.') }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Earnings</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp{{ number_format($data['totalIncome'], 0, ',', '.') }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tasks
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">50%</div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: 50%" aria-valuenow="50" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Saving Rate</div>

        <div class="h5 mb-0 font-weight-bold text-gray-800">
        @if($data['totalExpense'] && $data['totalIncome'] > 0 )
        {{number_format(($data['totalExpense'] / $data['totalIncome']), 2, ',', '.')  }}
        @else
        0
        @endif
        </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <select id="dashboardFilter" class="form-control mb-3" style="max-width:220px">
                            <option value="expense_overview">Expense Overview</option>
                            <option value="income_overview">Income Overview</option>
                        </select>

                        <!-- Container Chart -->
                        <div id="chartContainer" style="width:600px; height:600px;">
                            <canvas id="donutChart"></canvas>
                        </div>

                        <!-- Container Calendar -->
                        <div id="calendarContainer" class="mt-4 d-none">
                        </div>
                    </div>
@push('scripts')
<script>
    const expenseData = @json($expense);
    const incomeData  = @json($income);
    const labels      = @json($categories);

let chart = null;
let chr = document.getElementById('donutChart').getContext('2d');

function renderDonut(dataType) {
    const data = dataType === "expense" ? expenseData : incomeData;

    const chartLabels = Object.keys(data).map(id => labels[id]);
    const values = Object.values(data);

    if (chart) chart.destroy();

    chart = new Chart(chr, {
        type: 'doughnut',
        data: {
            labels: chartLabels,
            datasets: [{
                data: values
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right' },

            }
        }
    });
}

$('#dashboardFilter').on('change', function () {
    let val = $(this).val();

    if (val === "expense_overview") {
        $("#chartContainer").removeClass("d-none");
        $("#calendarContainer").addClass("d-none");
        renderDonut("expense");
    }
    else if (val === "income_overview") {
        $("#chartContainer").removeClass("d-none");
        $("#calendarContainer").addClass("d-none");
        renderDonut("income");
    }
});

// default load
renderDonut("expense");
</script>

@endpush


@endsection