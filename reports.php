<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Обработка генерации отчёта
if (isset($_POST['generate_report'])) {
    $report_type = $_POST['report_type'];
    $export_format = $_POST['export_format'];
    
    // Получение данных для отчёта
    $report_data = [];
    $report_title = '';
    $report_columns = [];
    
    switch ($report_type) {
        case 'employees':
            $report_title = 'Отчёт по сотрудникам';
            $report_columns = ['ID', 'ФИО', 'Должность', 'Отдел', 'Email', 'Телефон', 'Дата приема', 'Зарплата (₽)'];
            $result = $conn->query("SELECT id, full_name, position, department, email, phone, hire_date, salary FROM employees ORDER BY full_name");
            while ($row = $result->fetch_assoc()) {
                $report_data[] = [
                    $row['id'],
                    $row['full_name'],
                    $row['position'],
                    $row['department'],
                    $row['email'],
                    $row['phone'],
                    $row['hire_date'] ? date('d.m.Y', strtotime($row['hire_date'])) : '-',
                    $row['salary'] ? number_format($row['salary'], 0, ',', ' ') : '-'
                ];
            }
            break;
            
        case 'substations':
            $report_title = 'Отчёт по подстанциям';
            $report_columns = ['ID', 'Название', 'Напряжение', 'Местоположение', 'Статус', 'Последняя проверка'];
            $result = $conn->query("SELECT id, name, voltage_level, location, status, last_inspection FROM substations ORDER BY name");
            while ($row = $result->fetch_assoc()) {
                $report_data[] = [
                    $row['id'],
                    $row['name'],
                    $row['voltage_level'],
                    $row['location'],
                    $row['status'],
                    $row['last_inspection'] ? date('d.m.Y', strtotime($row['last_inspection'])) : '-'
                ];
            }
            break;
            
        case 'equipment':
            $report_title = 'Отчёт по оборудованию';
            $report_columns = ['ID', 'Название', 'Тип', 'Подстанция', 'Состояние', 'Производитель', 'Мощность', 'Напряжение'];
            $result = $conn->query("SELECT e.id, e.name, e.type, s.name as substation_name, e.technical_state, e.manufacturer, e.power, e.voltage FROM equipment e LEFT JOIN substations s ON e.substation_id = s.id ORDER BY e.name");
            while ($row = $result->fetch_assoc()) {
                $report_data[] = [
                    $row['id'],
                    $row['name'],
                    $row['type'],
                    $row['substation_name'] ?? '-',
                    $row['technical_state'],
                    $row['manufacturer'],
                    $row['power'],
                    $row['voltage']
                ];
            }
            break;
            
        case 'customers':
            $report_title = 'Отчёт по потребителям';
            $report_columns = ['ID', 'Название', 'Адрес', 'Телефон', 'Email'];
            $result = $conn->query("SELECT id, name, address, phone, email FROM customers ORDER BY name");
            while ($row = $result->fetch_assoc()) {
                $report_data[] = [
                    $row['id'],
                    $row['name'],
                    $row['address'],
                    $row['phone'],
                    $row['email']
                ];
            }
            break;
    }
    
    // Генерация отчёта в зависимости от формата
    if ($export_format == 'csv') {
        generateCSV($report_title, $report_columns, $report_data);
    } elseif ($export_format == 'html') {
        generateHTML($report_title, $report_columns, $report_data);
    }
    
    logAction("Генерация отчёта", "Тип: $report_type, Формат: $export_format");
    exit();
}

// Функция генерации CSV
function generateCSV($title, $columns, $data) {
    $filename = 'report_' . date('Y-m-d_H-i-s') . '.csv';
    
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // BOM для правильного отображения кириллицы в Excel
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Заголовок
    fputcsv($output, [$title], ';');
    fputcsv($output, ['Дата создания: ' . date('d.m.Y H:i:s')], ';');
    fputcsv($output, [], ';');
    
    // Колонки
    fputcsv($output, $columns, ';');
    
    // Данные
    foreach ($data as $row) {
        fputcsv($output, $row, ';');
    }
    
    fclose($output);
}

// Функция генерации HTML
function generateHTML($title, $columns, $data) {
    $filename = 'report_' . date('Y-m-d_H-i-s') . '.html';
    
    $html = '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>' . $title . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #0054A6; text-align: center; }
        .report-info { text-align: right; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #0054A6; color: white; padding: 12px; text-align: left; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <h1>' . $title . '</h1>
    <div class="report-info">
        <p>Дата создания: ' . date('d.m.Y H:i:s') . '</p>
        <p>Система: Россети</p>
    </div>
    <table>
        <thead>
            <tr>';
    
    foreach ($columns as $col) {
        $html .= '<th>' . $col . '</th>';
    }
    
    $html .= '</tr>
        </thead>
        <tbody>';
    
    foreach ($data as $row) {
        $html .= '<tr>';
        foreach ($row as $cell) {
            $html .= '<td>' . htmlspecialchars($cell) . '</td>';
        }
        $html .= '</tr>';
    }
    
    $html .= '</tbody>
    </table>
    <div class="footer">
        <p>© 2024 Россети. Все права защищены.</p>
    </div>
</body>
</html>';
    
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $html;
}

// Получение данных для отчётов
$total_employees = $conn->query("SELECT COUNT(*) FROM employees")->fetch_row()[0];
$total_substations = $conn->query("SELECT COUNT(*) FROM substations")->fetch_row()[0];
$total_equipment = $conn->query("SELECT COUNT(*) FROM equipment")->fetch_row()[0];
$total_customers = $conn->query("SELECT COUNT(*) FROM customers")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отчёты - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
        
        .report-form {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .report-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .btn-generate {
            background: linear-gradient(to right, var(--rosseti-blue), var(--rosseti-light-blue));
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            color: white;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-generate:hover {
            background: linear-gradient(to right, var(--rosseti-light-blue), var(--rosseti-blue));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-file-pdf"></i> Генерация отчётов</h1>
                    <p>Создание и экспорт отчётов по данным системы</p>
                </div>
                <button class="btn btn-outline-light" onclick="window.close()">
                    <i class="fas fa-times"></i> Закрыть
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="report-form">
                    <h4 class="mb-4"><i class="fas fa-cog"></i> Параметры отчёта</h4>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="report_type" class="form-label">Выберите тип отчёта:</label>
                            <select class="form-select" id="report_type" name="report_type" required>
                                <option value="">-- Выберите отчёт --</option>
                                <option value="employees">📋 Отчёт по сотрудникам</option>
                                <option value="substations">🏢 Отчёт по подстанциям</option>
                                <option value="equipment">⚙️ Отчёт по оборудованию</option>
                                <option value="customers">🏭 Отчёт по потребителям</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="export_format" class="form-label">Формат экспорта:</label>
                            <div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="format_csv" name="export_format" value="csv" checked>
                                    <label class="form-check-label" for="format_csv">
                                        📊 CSV (Excel)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="format_html" name="export_format" value="html">
                                    <label class="form-check-label" for="format_html">
                                        🌐 HTML (Веб-страница)
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="generate_report" class="btn btn-generate w-100">
                            <i class="fas fa-download"></i> Сгенерировать отчёт
                        </button>
                    </form>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="report-card">
                            <h5><i class="fas fa-users"></i> Сотрудники</h5>
                            <p class="display-6 text-primary"><?php echo $total_employees; ?></p>
                            <p class="text-muted">Записей в системе</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="report-card">
                            <h5><i class="fas fa-subway"></i> Подстанции</h5>
                            <p class="display-6 text-primary"><?php echo $total_substations; ?></p>
                            <p class="text-muted">Записей в системе</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="report-card">
                            <h5><i class="fas fa-cogs"></i> Оборудование</h5>
                            <p class="display-6 text-primary"><?php echo $total_equipment; ?></p>
                            <p class="text-muted">Записей в системе</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="report-card">
                            <h5><i class="fas fa-building"></i> Потребители</h5>
                            <p class="display-6 text-primary"><?php echo $total_customers; ?></p>
                            <p class="text-muted">Записей в системе</p>
                        </div>
                    </div>
                </div>
                
                <div class="report-card mt-4">
                    <h5><i class="fas fa-info-circle"></i> Информация</h5>
                    <ul class="mb-0">
                        <li>Отчёты генерируются на основе текущих данных в системе</li>
                        <li>Формат CSV оптимален для открытия в Excel</li>
                        <li>Формат HTML позволяет просматривать в браузере и печатать</li>
                        <li>Все отчёты содержат дату создания и подпись системы</li>
                        <li>История генерации отчётов ведётся в логах системы</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>
