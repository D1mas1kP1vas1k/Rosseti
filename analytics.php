<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Получение данных для аналитики
$total_employees = $conn->query("SELECT COUNT(*) FROM employees")->fetch_row()[0];
$avg_salary = $conn->query("SELECT AVG(salary) FROM employees WHERE salary IS NOT NULL")->fetch_row()[0] ?? 0;
$total_substations = $conn->query("SELECT COUNT(*) FROM substations")->fetch_row()[0];
$total_equipment = $conn->query("SELECT COUNT(*) FROM equipment")->fetch_row()[0];
$total_customers = $conn->query("SELECT COUNT(*) FROM customers")->fetch_row()[0];
$total_incidents = $conn->query("SELECT COUNT(*) FROM incidents")->fetch_row()[0];
$total_maintenance = $conn->query("SELECT COUNT(*) FROM maintenance")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аналитика - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
        }
        
        body {
            background-color: #f5f7fa;
        }
        
        .header {
            background: linear-gradient(to right, var(--rosseti-blue), var(--rosseti-light-blue));
            color: white;
            padding: 30px;
        }
        
        .analytics-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            margin-bottom: 20px;
        }
        
        .metric {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .metric-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .metric-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-chart-pie"></i> Аналитика</h1>
                    <p>Анализ и статистика деятельности системы</p>
                </div>
                <button class="btn btn-outline-light" onclick="window.close()">
                    <i class="fas fa-times"></i> Закрыть
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-6">
                <div class="analytics-card">
                    <h5 class="mb-4"><i class="fas fa-users"></i> Статистика персонала</h5>
                    <div class="metric">
                        <div class="metric-value"><?php echo $total_employees; ?></div>
                        <div class="metric-label">Всего сотрудников</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value"><?php echo number_format($avg_salary, 0, ',', ' '); ?></div>
                        <div class="metric-label">Средняя зарплата (₽)</div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="analytics-card">
                    <h5 class="mb-4"><i class="fas fa-industry"></i> Статистика инфраструктуры</h5>
                    <div class="metric">
                        <div class="metric-value"><?php echo $total_substations; ?></div>
                        <div class="metric-label">Подстанций</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value"><?php echo $total_equipment; ?></div>
                        <div class="metric-label">Единиц оборудования</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="analytics-card">
            <h5 class="mb-4"><i class="fas fa-building"></i> Статистика клиентов</h5>
            <div class="metric">
                <div class="metric-value"><?php echo $total_customers; ?></div>
                <div class="metric-label">Активных потребителей</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="analytics-card">
                    <h5 class="mb-4"><i class="fas fa-exclamation-triangle"></i> Инциденты</h5>
                    <div class="metric">
                        <div class="metric-value" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%)"><?php echo $total_incidents; ?></div>
                        <div class="metric-label">Зарегистрировано</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="analytics-card">
                    <h5 class="mb-4"><i class="fas fa-wrench"></i> Плановые работы</h5>
                    <div class="metric">
                        <div class="metric-value" style="background: linear-gradient(135deg, #ffa502 0%, #ffb71d 100%)"><?php echo $total_maintenance; ?></div>
                        <div class="metric-label">Запланировано</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="analytics-card">
            <h5 class="mb-4"><i class="fas fa-chart-bar"></i> Распределение ресурсов</h5>
            <div class="chart-container">
                <canvas id="resourceChart"></canvas>
            </div>
        </div>

        <div class="analytics-card mt-4">
            <h5 class="mb-4"><i class="fas fa-download"></i> Быстрый экспорт</h5>
            <div class="row">
                <div class="col-md-6">
                    <a href="export_report.php?type=employees&format=csv" class="btn btn-sm btn-outline-primary w-100 mb-2">
                        <i class="fas fa-file-csv"></i> Сотрудники (CSV)
                    </a>
                    <a href="export_report.php?type=substations&format=csv" class="btn btn-sm btn-outline-primary w-100 mb-2">
                        <i class="fas fa-file-csv"></i> Подстанции (CSV)
                    </a>
                    <a href="export_report.php?type=equipment&format=csv" class="btn btn-sm btn-outline-primary w-100 mb-2">
                        <i class="fas fa-file-csv"></i> Оборудование (CSV)
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="export_report.php?type=employees&format=html" class="btn btn-sm btn-outline-success w-100 mb-2">
                        <i class="fas fa-file-html5"></i> Сотрудники (HTML)
                    </a>
                    <a href="export_report.php?type=maintenance&format=html" class="btn btn-sm btn-outline-success w-100 mb-2">
                        <i class="fas fa-file-html5"></i> Работы (HTML)
                    </a>
                    <a href="export_report.php?type=customers&format=html" class="btn btn-sm btn-outline-success w-100 mb-2">
                        <i class="fas fa-file-html5"></i> Потребители (HTML)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // График распределения ресурсов
        const ctx = document.getElementById('resourceChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Сотрудники', 'Подстанции', 'Оборудование', 'Потребители', 'Инциденты', 'Работы'],
                datasets: [{
                    data: [<?php echo $total_employees; ?>, <?php echo $total_substations; ?>, <?php echo $total_equipment; ?>, <?php echo $total_customers; ?>, <?php echo $total_incidents; ?>, <?php echo $total_maintenance; ?>],
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(118, 75, 162, 0.8)',
                        'rgba(237, 100, 166, 0.8)',
                        'rgba(255, 154, 158, 0.8)',
                        'rgba(255, 107, 107, 0.8)',
                        'rgba(255, 165, 2, 0.8)'
                    ],
                    borderColor: [
                        'rgb(102, 126, 234)',
                        'rgb(118, 75, 162)',
                        'rgb(237, 100, 166)',
                        'rgb(255, 154, 158)',
                        'rgb(255, 107, 107)',
                        'rgb(255, 165, 2)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>
