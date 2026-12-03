@extends('master.layout')
@section('title', 'Exam Result')
@section('content')

    <style>
        .result-container {
            max-width: 1200px;
        }

        .result-card {
            border-radius: 14px;
            box-shadow: 0 12px 40px rgba(31, 38, 135, 0.15);
            background: #fff;
            overflow: hidden;
            margin-bottom: 30px;
            border: 2px solid rgba(251, 192, 91, 0.766);


        }

        .result-header {
            background:rgba(251, 192, 91, 0.766);
            color: #fff;
            padding: 20px 30px;
            text-align: center;
            position: relative;
        }


        .result-header h3 {
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 2rem;
            margin-bottom: 16px;
        }

        .result-header .exam-info {
            font-size: 1.2rem;
            opacity: 0.95;
        }

        .result-content {
            padding: 50px 32px 32px;

        }

        .result-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: start;
        }

        .chart-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            border-radius: 20px;
            padding: 30px 20px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.08);
        }

        .chart-container {
            position: relative;
            width: 280px;
            height: 280px;
            margin-bottom: 20px;
        }

        .percentage-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .result-percentage {
            font-size: 3rem;
            font-weight: 900;
            color: #667eea;
            margin-bottom:50px;
            line-height: 2;
            text-shadow: 0 2px 4px rgba(102, 126, 234, 0.2);
        }

        .percentage-label {
            font-size: 0.9rem;
            color: #666;
            font-weight: 600;
            margin-top: 5px;
        }

        .details-section {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
        }

        .details-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px 20px;
            background: #f0f5fa;
            border-radius: 8px;
            border-left: 2px solid #0228d1;
            border-right: 2px solid #0228d1;
        }

        .summary-row:nth-child(even) {
            background: #fff;
            border-left-color: #764ba2;
        }

        .summary-label {
            color: #585858;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .summary-value {
            color: #222;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .text-success {
            color: #28a745 !important;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .result-actions {
            text-align: center;
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .result-actions .btn {
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 180px;
            justify-content: center;
        }

        .btn-outline-primary {
            color: #667eea;
            border: 2px solid #667eea;
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: #667eea;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
            color: #fff;
            border: none;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67, 206, 162, 0.4);
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 15px;
        }

        .badge-excellent {
            background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
            color: #fff;
        }

        .badge-good {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
        }

        .badge-average {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #333;
        }

        .badge-poor {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            color: #333;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .result-container {
            }

            .result-layout {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .result-content {
                padding: 30px 20px 20px;
            }

            .result-header {
                padding: 10px 5px;
            }

            .result-header h3 {
                font-size: 1.5rem;
            }

            .result-header .exam-info {
                font-size: 1rem;
            }

            .chart-container {
                width: 240px;
                height: 240px;
            }

            .result-percentage {
                font-size: 2.5rem;
            }

            .details-section,
            .chart-section {
                padding: 25px 20px;
            }

            .summary-row {
                padding: 12px 15px;
                margin-bottom: 15px;
            }

            .summary-label,
            .summary-value {
                font-size: 1rem;
            }

            .result-actions {
                padding: 0 10px 15px;
                flex-direction: column;
                gap: 15px;
            }

            .result-actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .result-header h3 {
                font-size: 1.6rem;
            }

            .chart-container {
                width: 200px;
                height: 200px;
            }

            .result-percentage {
                font-size: 2.2rem;
            }

            .details-section,
            .chart-section {
                padding: 20px 15px;
            }
        }
    </style>

    <div class="result-container mt-4 mb-4">
        <div class="result-card">
            <div class="result-header">
                <h3 class="mb-1" style="color: rgb(255, 255, 255); text-shadow: 3px 2px 1px #faa825; font-size:3rem;">🎉 Exam Result</h3>

                <div class="exam-info row">
                </div>
            </div>
            <div class="py-2 bg-primary text-white text-center row px-4 fw-bold ">
                                    <div class="col-6" style="color: rgba(255, 253, 248, 0.888);"><strong>Subject:</strong> {{ $exam->subject->subject ?? 'N/A' }}</div>
                    <div class="col-6" style="color: rgba(255, 253, 248, 0.888);"><strong>Class:</strong> {{ $exam->class->class ?? 'N/A' }}</div>

            </div>

            <div class="result-content">
                <div class="result-layout">
                    <!-- Chart Section -->
                    <div class="chart-section">
                        <div class="chart-container">
                            <canvas id="resultChart"></canvas>
                            <div class="percentage-overlay">
                                <div class="result-percentage mb-sm-4" id="percentageText">
                                    {{-- JS will fill this --}}
                                </div>
                            </div>
                        </div>
                        <div id="statusBadge" class="status-badge">
                            {{-- JS will fill this --}}
                        </div>
                    </div>

                    <!-- Details Section -->
                    <div class="details-section">
                        <h5 class="details-title">📊 Detailed Results</h5>

                        <div class="summary-row">
                            <span class="summary-label">📝 Total Questions</span>
                            <span class="summary-value">{{ $result->total_questions }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">✍️ Attempted</span>
                            <span class="summary-value">{{ $result->attempted }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">✅ Correct</span>
                            <span class="summary-value text-success">{{ $result->correct }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">❌ Wrong</span>
                            <span class="summary-value text-danger">{{ $result->wrong }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">🏆 Marks Obtained</span>
                            <span class="summary-value">{{ $result->marks_obtained }} / {{ $exam->total_marks }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="result-actions py-4">
                {{--  <a href="{{ route('exam.online.paper', $exam->id) }}" class="btn btn-outline-primary">
                    <i class="fas fa-redo"></i> Retake Exam
                </a>  --}}
               <a href="{{ route('exam.result.view-paper', [$exam->id, $result->id]) }}" class="btn btn-success">
                    <i class="fas fa-list"></i> View Questions
                </a>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let correct = {{ $result->correct }};
            let total = {{ $result->total_questions }};
            let wrong = {{ $result->wrong }};
            let attempted = {{ $result->attempted }};
            let unattempted = total - attempted;
            let percent = total > 0 ? Math.round((correct / total) * 100) : 0;

            // Display percentage
            document.getElementById('percentageText').innerText = percent + '%';

            // Set status badge based on percentage
            const statusBadge = document.getElementById('statusBadge');
            if (percent >= 80) {
                statusBadge.textContent = '🌟 Excellent';
                statusBadge.className = 'status-badge badge-excellent';
            } else if (percent >= 60) {
                statusBadge.textContent = '👍 Good';
                statusBadge.className = 'status-badge badge-good';
            } else if (percent >= 40) {
                statusBadge.textContent = '📈 Average';
                statusBadge.className = 'status-badge badge-average';
            } else {
                statusBadge.textContent = '💪 Keep Trying';
                statusBadge.className = 'status-badge badge-poor';
            }

            // Create chart
            const ctx = document.getElementById('resultChart')?.getContext('2d');
            if (!ctx) {
                console.error('Canvas element not found');
                return;
            }

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Correct', 'Wrong', 'Unattempted'],
                    datasets: [{
                        data: [correct, wrong, unattempted],
                        backgroundColor: [
                            '#43cea2',
                            '#ff6b6b',
                            '#e0e0e0'
                        ],
                        borderWidth: 3,
                        borderColor: '#fff',
                        hoverBorderWidth: 5,
                        hoverOffset: 8
                    }]
                },
                options: {
                    cutout: '75%',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 14,
                                    weight: '600'
                                },
                                padding: 8,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                color: '#555'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: '#667eea',
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const percentage = total > 0 ? Math.round((context.parsed / total) * 100) : 0;
                                    return `${context.label}: ${context.parsed} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        duration: 2000
                    }
                }
            });
        });
    </script>
@endsection
