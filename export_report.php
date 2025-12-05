<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Обработка скачивания отчёта
if (isset($_GET['type']) && isset($_GET['format'])) {
    $type = $_GET['type'];
    $format = $_GET['format'];
    
    $report_data = [];
    $report_title = '';
    $report_columns = [];
    
    switch ($type) {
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
            
        case 'maintenance':
            $report_title = 'Отчёт по плановым работам';
            $report_columns = ['ID', 'Описание', 'Дата работ', 'Ответственный', 'Статус'];
            $result = $conn->query("SELECT m.id, m.description, m.work_date, e.full_name, m.status FROM maintenance m LEFT JOIN employees e ON m.responsible_id = e.id ORDER BY m.work_date DESC");
            while ($row = $result->fetch_assoc()) {
                $report_data[] = [
                    $row['id'],
                    $row['description'],
                    $row['work_date'] ? date('d.m.Y', strtotime($row['work_date'])) : '-',
                    $row['full_name'],
                    $row['status']
                ];
            }
            break;
    }
    
    // Генерация отчёта в зависимости от формата
    if ($format == 'csv') {
        generateCSV($report_title, $report_columns, $report_data);
    } elseif ($format == 'html') {
        generateHTML($report_title, $report_columns, $report_data);
    } elseif ($format == 'print') {
        generatePrint($report_title, $report_columns, $report_data);
    }
    
    logAction("Экспорт отчёта", "Тип: $type, Формат: $format");
    exit();
}

// Функция генерации CSV
function generateCSV($title, $columns, $data) {
    $filename = 'report_' . date('Y-m-d_H-i-s') . '.csv';
    
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, [$title], ';');
    fputcsv($output, ['Дата: ' . date('d.m.Y H:i:s')], ';');
    fputcsv($output, [], ';');
    fputcsv($output, $columns, ';');
    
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
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f7fa; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #0054A6; text-align: center; border-bottom: 3px solid #0072CE; padding-bottom: 15px; }
        .report-info { text-align: right; color: #666; margin-bottom: 20px; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #0054A6; color: white; padding: 12px; text-align: left; font-weight: bold; }
        td { padding: 10px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #e3f2fd; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; border-top: 1px solid #ddd; padding-top: 15px; }
        @media print {
            body { background: white; }
            .container { box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>' . $title . '</h1>
        <div class="report-info">
            <p><strong>Дата создания:</strong> ' . date('d.m.Y H:i:s') . '</p>
            <p><strong>Система:</strong> Россети</p>
            <p><strong>Записей:</strong> ' . count($data) . '</p>
        </div>
        
        <table>
            <thead>
                <tr>';
    
    foreach ($columns as $col) {
        $html .= '<th>' . htmlspecialchars($col) . '</th>';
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
            <p>© 2024 Россети. Система управления энергосистемой. Все права защищены.</p>
        </div>
    </div>
</body>
</html>';
    
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $html;
}

// Функция для печати
function generatePrint($title, $columns, $data) {
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title><?php echo $title; ?></title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <style>
            body { background: #f5f7fa; }
            .container { max-width: 1000px; margin: 20px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            h1 { color: #0054A6; text-align: center; border-bottom: 3px solid #0072CE; padding-bottom: 15px; }
            .report-info { text-align: right; color: #666; margin-bottom: 20px; }
            table { margin-top: 20px; }
            thead { background-color: #0054A6; }
            thead th { color: white; }
            @media print {
                body { background: white; }
                .container { box-shadow: none; }
                .btn { display: none; }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1><?php echo $title; ?></h1>
            <div class="report-info">
                <p><strong>Дата:</strong> <?php echo date('d.m.Y H:i:s'); ?></p>
                <p><strong>Записей:</strong> <?php echo count($data); ?></p>
            </div>
            
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <th><?php echo htmlspecialchars($col); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): ?>
                        <tr>
                            <?php foreach ($row as $cell): ?>
                                <td><?php echo htmlspecialchars($cell); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="text-align: center; margin-top: 30px;">
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fa fa-print"></i> Печать
                </button>
                <button class="btn btn-secondary" onclick="window.close()">Закрыть</button>
            </div>
        </div>
    </body>
    </html>
    <?php
}

$conn->close();
?>
