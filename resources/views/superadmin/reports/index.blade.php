@extends('layouts.volt')

@section('title','Superadmin • Reports')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .reports-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .reports-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .reports-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 3rem 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .reports-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-left {
        flex: 1;
    }

    .header-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1.25rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .header-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .header-subtitle {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 0;
    }

    .header-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }

    .header-actions select {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .header-actions select:focus {
        outline: none;
        background: white;
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.3);
    }

    .header-actions .btn {
        background: rgba(255, 255, 255, 0.95);
        color: #2563eb;
        border: 2px solid rgba(255, 255, 255, 0.3);
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .header-actions .btn:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Stats Cards */
    .stats-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: #2563eb;
    }

    .stats-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transform: translateY(-4px);
    }

    .stats-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
    }

    .stats-value {
        font-size: 2rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .stats-change {
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .stats-change.positive {
        color: #10b981;
    }

    .stats-change.negative {
        color: #ef4444;
    }

    /* Chart Cards */
    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .chart-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .chart-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .chart-icon {
        width: 40px;
        height: 40px;
        background: #2563eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        margin-right: 1rem;
    }

    .chart-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .chart-placeholder {
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 4rem 2rem;
        background: #f8fafc;
        text-align: center;
        color: #94a3b8;
    }

    .chart-placeholder i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-top: 2rem;
    }

    .table-card-header {
        padding: 1.5rem 2rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
    }

    .table-card-icon {
        width: 40px;
        height: 40px;
        background: #2563eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        margin-right: 1rem;
    }

    .table-card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .custom-table {
        width: 100%;
        margin: 0;
    }

    .custom-table thead {
        background: #f8fafc;
    }

    .custom-table thead th {
        padding: 1rem 2rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .custom-table tbody td {
        padding: 1.25rem 2rem;
        color: #1e293b;
        border-top: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .custom-table tbody tr {
        transition: all 0.2s ease;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc;
    }

    .rating-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        background: #fef3c7;
        color: #92400e;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .reports-container {
            padding: 1.5rem 0.75rem;
        }

        .reports-header {
            padding: 2rem 1.5rem;
        }

        .header-title {
            font-size: 2rem;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-actions {
            width: 100%;
            flex-direction: column;
        }

        .header-actions select,
        .header-actions .btn {
            width: 100%;
        }

        .stats-value {
            font-size: 1.75rem;
        }

        .chart-card,
        .stats-card {
            padding: 1.5rem;
        }
    }

    /* Print Styling */
    @media print {
        /* Hide everything by default to exclude sidebar/nav */
        body {
            visibility: hidden;
            background: white !important;
        }

        /* Show only the reports container */
        .reports-container {
            visibility: visible;
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            background: white !important;
            min-height: auto !important;
        }

        .reports-container * {
            visibility: visible;
        }

        /* Hide specific elements inside reports */
        .header-actions, 
        .header-badge,
        .header-subtitle {
            display: none !important;
        }

        /* Adjust layout for print */
        .reports-wrapper {
            max-width: 100%;
            margin: 0;
        }

        .reports-header {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: none !important;
            border: 1px solid #eee;
            background: white !important; /* Save ink */
            color: black !important;
        }
        
        .header-title {
            color: black !important;
            font-size: 2rem;
        }

        .reports-header::before {
            display: none;
        }

        /* Ensure charts don't break */
        .chart-card, .stats-card, .table-card {
            break-inside: avoid;
            page-break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            margin-bottom: 1.5rem;
        }

        /* Adjust grid to fit paper better */
        .col-md-6, .col-lg-3 {
            width: 50% !important;
            float: left;
        }
        
        .col-lg-8, .col-lg-4 {
            width: 100% !important; 
            margin-bottom: 1rem;
        }

        /* Canvas size fix */
        canvas {
            max-height: 250px !important;
            width: 100% !important;
        }
    }
</style>

<div class="reports-container">
    <div class="reports-wrapper">

        {{-- Header --}}
        <div class="reports-header">
            <div class="header-content">
                <div class="header-left">
                    <div class="header-badge">
                        <i class="bi bi-graph-up-arrow me-1"></i>
                        Analytics Dashboard
                    </div>
                    <h1 class="header-title">📊 Platform Reports</h1>
                    <p class="header-subtitle">Comprehensive analytics and performance metrics</p>
                </div>
                <div class="header-actions">
                    <select>
                        <option selected>Last 30 days</option>
                        <option disabled>Last 90 days</option>
                        <option disabled>Year to date</option>
                    </select>
                    <button class="btn" onclick="window.print()">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                    </button>
                </div>
            </div>
        </div>

        {{-- Summary Stats --}}
        <div class="row g-3 mb-3">
            {{-- GMV --}}
            <div class="col-md-6 col-lg-3">
                <div class="stats-card">
                    <div class="stats-label">Gross Merchandise Value</div>
                    <div class="stats-value">Rp {{ number_format($gmv ?? 0, 0, ',', '.') }}</div>
                    <div class="stats-change positive">
                        <i class="bi bi-arrow-up-right"></i>
                        <span>+7.8% from last period</span>
                    </div>
                </div>
            </div>

            {{-- PAID ORDERS --}}
            <div class="col-md-6 col-lg-3">
                <div class="stats-card">
                    <div class="stats-label">Paid Orders</div>
                    <div class="stats-value">{{ number_format($paidOrders ?? 0, 0, ',', '.') }}</div>
                    <div class="stats-change positive">
                        <i class="bi bi-arrow-up-right"></i>
                        <span>+4.3% from last period</span>
                    </div>
                </div>
            </div>

            {{-- REFUND RATE --}}
            <div class="col-md-6 col-lg-3">
                <div class="stats-card">
                    <div class="stats-label">Refund Rate</div>
                    <div class="stats-value">{{ number_format($refundRate ?? 0, 2, ',', '.') }}%</div>
                    <div class="stats-change negative">
                        <i class="bi bi-arrow-down-right"></i>
                        <span>-0.2% from last period</span>
                    </div>
                </div>
            </div>

            {{-- NEW INSTRUCTORS --}}
            <div class="col-md-6 col-lg-3">
                <div class="stats-card">
                    <div class="stats-label">New Instructors</div>
                    <div class="stats-value">{{ number_format($newInstructors ?? 0, 0, ',', '.') }}</div>
                    <div class="stats-change positive">
                        <i class="bi bi-arrow-up-right"></i>
                        <span>+6 this period</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="row g-3">
            {{-- SALES TREND --}}
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h6 class="chart-title">Sales Trend</h6>
                    </div>
                    <div style="padding: 2rem;">
                        <canvas id="salesTrendChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            {{-- TOP CATEGORIES --}}
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-icon">
                            <i class="bi bi-pie-chart"></i>
                        </div>
                        <h6 class="chart-title">Top Categories</h6>
                    </div>
                    <div style="padding: 2rem;">
                        <canvas id="topCategoriesChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart.js Script --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            // Sales Trend Chart - Using real data from database
            const salesCtx = document.getElementById('salesTrendChart').getContext('2d');
            
            // Process sales trend data from controller
            const salesTrendData = @json($salesTrend);
            const salesLabels = salesTrendData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('id-ID', { month: 'short', day: 'numeric' });
            });
            const salesValues = salesTrendData.map(item => parseFloat(item.total));
            
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: salesLabels.length > 0 ? salesLabels : ['No Data'],
                    datasets: [{
                        label: 'Revenue (Rp)',
                        data: salesValues.length > 0 ? salesValues : [0],
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointBackgroundColor: '#2563eb',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: '#2563eb',
                            borderWidth: 1,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#e2e8f0',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#64748b',
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000) + 'M';
                                    } else if (value >= 1000) {
                                        return 'Rp ' + (value / 1000) + 'K';
                                    }
                                    return 'Rp ' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: '#64748b',
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    }
                }
            });

            // Top Categories Chart - Using real data from database
            const categoriesCtx = document.getElementById('topCategoriesChart').getContext('2d');
            
            // Process categories data from controller
            const categoriesData = @json($topCategories);
            const categoryLabels = categoriesData.map(item => item.category || 'Uncategorized');
            const categoryCounts = categoriesData.map(item => parseInt(item.count));
            
            // Calculate percentages
            const totalCourses = categoryCounts.reduce((a, b) => a + b, 0);
            const categoryPercentages = categoryCounts.map(count => 
                totalCourses > 0 ? ((count / totalCourses) * 100).toFixed(1) : 0
            );
            
            new Chart(categoriesCtx, {
                type: 'doughnut',
                data: {
                    labels: categoryLabels.length > 0 ? categoryLabels : ['No Data'],
                    datasets: [{
                        data: categoryPercentages.length > 0 ? categoryPercentages : [100],
                        backgroundColor: [
                            '#2563eb',
                            '#1d4ed8',
                            '#1e40af',
                            '#3b82f6',
                            '#60a5fa'
                        ],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                color: '#64748b',
                                font: {
                                    size: 12,
                                    weight: '600'
                                },
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: '#14b8a6',
                            borderWidth: 1,
                            displayColors: true,
                            callbacks: {
                                label: function(context) {
                                    const index = context.dataIndex;
                                    const count = categoryCounts[index] || 0;
                                    return context.label + ': ' + context.parsed + '% (' + count + ' courses)';
                                }
                            }
                        }
                    }
                }
            });
        </script>

        {{-- Top Courses Table --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-icon">
                    <i class="bi bi-trophy"></i>
                </div>
                <h6 class="table-card-title">Top Courses by Revenue</h6>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Instructor</th>
                            <th>Orders</th>
                            <th>Revenue</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topCourses as $course)
                            <tr>
                                <td style="font-weight: 600;">{{ $course->title }}</td>
                                <td>{{ $course->instructor->name ?? 'Unknown' }}</td>
                                <td>{{ number_format($course->orders_count ?? 0, 0, ',', '.') }}</td>
                                <td style="font-weight: 600; color: #2563eb;">Rp {{ number_format($course->revenue ?? 0, 0, ',', '.') }}</td>
                                <td>
                                    <span class="rating-badge">
                                        <i class="bi bi-star-fill"></i>
                                        {{ number_format($course->avg_rating ?? 0, 1, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 3rem;">
                                    <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                                    No course data available for this period
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection
