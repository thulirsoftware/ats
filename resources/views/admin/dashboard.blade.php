@extends('layouts.admin')
@section('content')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        .admDash-dashboard {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }

        .admDash-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .admDash-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .admDash-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .admDash-card-header h4 {
            margin: 0;
            font-size: 1rem;
            color: #777;
        }

        .admDash-icon {
            background: #000;
            color: #fff;
            border-radius: 50%;
            padding: 10px 14px;
            font-size: 1.2rem;
        }

        .admDash-card-value {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .admDash-card-change {
            font-size: 0.9rem;
            color: green;
        }

        .admDash-card-change.negative {
            color: red;
        }

        .admDash-charts {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            margin-top: 20px;
        }

        .admDash-chart-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .admDash-chart-card h5 {
            margin-top: 0;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .admDash-chart-footer {
            font-size: 0.8rem;
            color: #777;
            margin-top: 10px;
        }
    </style>
    <!-- <div class="container">
                <div class="d-flex justify-content-end mb-3">
                    <select id="periodSelect" class="form-select w-auto">
                        <option value="month">This Month</option>
                        <option value="week">This Week</option>
                        <option value="year">This Year</option>
                    </select>
                </div>

                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5>Total Candidates</h5>
                                <h2 id="totalCandidates">0</h2>
                                <canvas id="totalChart" height="80"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5>Total Applied</h5>
                                <h2 id="totalApplied">0</h2>
                                <canvas id="appliedChart" height="80"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5>Total Disqualified</h5>
                                <h2 id="totalDisqualified">0</h2>
                                <canvas id="disqualifiedChart" height="80"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const totalCtx = document.getElementById('totalChart').getContext('2d');
                    const appliedCtx = document.getElementById('appliedChart').getContext('2d');
                    const disqualifiedCtx = document.getElementById('disqualifiedChart').getContext('2d');

                    let totalChart = new Chart(totalCtx, { type: 'line', data: {}, options: { responsive: true, plugins: { legend: { display: false } }, elements: { point: { radius: 0 } }, scales: { x: { display: false }, y: { display: false } } } });
                    let appliedChart = new Chart(appliedCtx, { type: 'line', data: {}, options: { responsive: true, plugins: { legend: { display: false } }, elements: { point: { radius: 0 } }, scales: { x: { display: false }, y: { display: false } } } });
                    let disqualifiedChart = new Chart(disqualifiedCtx, { type: 'line', data: {}, options: { responsive: true, plugins: { legend: { display: false } }, elements: { point: { radius: 0 } }, scales: { x: { display: false }, y: { display: false } } } });

                    function fetchData() {
                        const period = document.getElementById('periodSelect').value;
                        fetch(`{{ route('admin.dashboard.data') }}?period=${period}`)
                            .then(response => response.json())
                            .then(data => {
                                document.getElementById('totalCandidates').textContent = data.totalCandidates;
                                document.getElementById('totalApplied').textContent = data.totalApplied;
                                document.getElementById('totalDisqualified').textContent = data.totalDisqualified;

                                totalChart.data = {
                                    labels: data.labels,
                                    datasets: [{
                                        data: data.totalData,
                                        borderColor: '#007bff',
                                        fill: false
                                    }]
                                };
                                appliedChart.data = {
                                    labels: data.labels,
                                    datasets: [{
                                        data: data.appliedData,
                                        borderColor: '#28a745',
                                        fill: false
                                    }]
                                };
                                disqualifiedChart.data = {
                                    labels: data.labels,
                                    datasets: [{
                                        data: data.disqualifiedData,
                                        borderColor: '#ffc107',
                                        fill: false
                                    }]
                                };

                                totalChart.update();
                                appliedChart.update();
                                disqualifiedChart.update();
                            });
                    }

                    document.getElementById('periodSelect').addEventListener('change', fetchData);

                    fetchData(); // initial load
                });
            </script> -->
    <div class="admDash-dashboard">
        <div class="admDash-card">
            <div class="admDash-card-header">
                <h4>Total Candidates</h4>
                <div class="admDash-icon"><i class="fas fa-money-bill"></i></div>
            </div>
            <div class="admDash-card-value">10</div>
            
        </div>
        <div class="admDash-card">
            <div class="admDash-card-header">
                <h4>Shortlisted</h4>
                <div class="admDash-icon"><i class="fas fa-user"></i></div>
            </div>
            <div class="admDash-card-value">2</div>
            
        </div>
        <div class="admDash-card">
            <div class="admDash-card-header">
                <h4>Rejected</h4>
                <div class="admDash-icon"><i class="fas fa-chart-bar"></i></div>
            </div>
            <div class="admDash-card-value">1</div>
           
        </div>
        <div class="admDash-card">
            <div class="admDash-card-header">
                <h4>Total</h4>
                <div class="admDash-icon"><i class="fas fa-shopping-cart"></i></div>
            </div>
            <div class="admDash-card-value">1232</div>
           
        </div>
    </div>

    <div class="admDash-charts">
        <div class="admDash-chart-card">
            <h5>Candidates</h5>
            <canvas id="admDash-viewsChart"></canvas>
            <div class="admDash-chart-footer"><i class="fas fa-clock"></i> campaign sent 2 days ago</div>
        </div>
        <div class="admDash-chart-card">
            <h5>Daily Sales</h5>
            <canvas id="admDash-salesChart"></canvas>
            <div class="admDash-chart-footer"><i class="fas fa-clock"></i> updated 4 min ago</div>
        </div>
        <div class="admDash-chart-card d-none">
            <h5>Completed Tasks</h5>
            <canvas id="admDash-tasksChart"></canvas>
            <div class="admDash-chart-footer"><i class="fas fa-clock"></i> just updated</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const viewsCtx = document.getElementById('admDash-viewsChart').getContext('2d');
        const salesCtx = document.getElementById('admDash-salesChart').getContext('2d');
        const tasksCtx = document.getElementById('admDash-tasksChart').getContext('2d');

        new Chart(viewsCtx, {
            type: 'bar',
            data: {
                labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
                datasets: [{
                    label: 'Views',
                    data: [50, 45, 20, 25, 50, 60, 75],
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                },
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
                datasets: [{
                    label: 'Sales',
                    data: [120, 230, 130, 450, 250, 350, 270, 200, 100, 300, 310, 210],
                    fill: false,
                    borderColor: 'rgba(54, 162, 235, 0.8)',
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: 'rgba(54, 162, 235, 0.8)',
                }]
            },
            options: {
                responsive: true,
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                },
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 600
                    }
                }
            }
        });

        new Chart(tasksCtx, {
            type: 'line',
            data: {
                labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Tasks',
                    data: [40, 35, 300, 220, 500, 250, 400, 220, 500],
                    fill: false,
                    borderColor: 'rgba(255, 99, 132, 0.8)',
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: 'rgba(255, 99, 132, 0.8)',
                }]
            },
            options: {
                responsive: true,
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                },
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 600
                    }
                }
            }
        });
    </script>

@endsection