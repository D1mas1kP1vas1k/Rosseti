<?php
require_once 'db_connection.php';
session_start();

// Проверка авторизации
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Обработка удаления
if (isset($_POST['delete_employee'])) {
    $employee_id = $_POST['employee_id'];
    
    // Проверяем, нет ли связанных записей
    $check_sql = "SELECT COUNT(*) FROM maintenance WHERE responsible_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $employee_id);
    $check_stmt->execute();
    $check_stmt->bind_result($count);
    $check_stmt->fetch();
    $check_stmt->close();
    
    if ($count > 0) {
        $_SESSION['message'] = "Нельзя удалить сотрудника, так как он назначен ответственным за работы!";
        $_SESSION['message_type'] = "warning";
    } else {
        $sql = "DELETE FROM employees WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $employee_id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Сотрудник успешно удален";
            $_SESSION['message_type'] = "success";
            logAction("Удаление сотрудника", "ID: $employee_id");
        } else {
            $_SESSION['message'] = "Ошибка удаления: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
    }
    
    header("Location: employees.php");
    exit();
}

// Получение данных с фильтрацией
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$department = isset($_GET['department']) ? sanitize($_GET['department']) : '';
$position = isset($_GET['position']) ? sanitize($_GET['position']) : '';

$sql = "SELECT * FROM employees WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $sql .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

if ($department) {
    $sql .= " AND department = ?";
    $params[] = $department;
    $types .= "s";
}

if ($position) {
    $sql .= " AND position = ?";
    $params[] = $position;
    $types .= "s";
}

$sql .= " ORDER BY full_name";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Получение уникальных отделов и должностей для фильтров
$departments = $conn->query("SELECT DISTINCT department FROM employees WHERE department IS NOT NULL AND department != '' ORDER BY department");
$positions = $conn->query("SELECT DISTINCT position FROM employees ORDER BY position");

// Статистика
$total_employees = $conn->query("SELECT COUNT(*) FROM employees")->fetch_row()[0];
$avg_salary = $conn->query("SELECT AVG(salary) FROM employees WHERE salary IS NOT NULL")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сотрудники - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
        }
        
        .employee-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rosseti-light-blue), var(--rosseti-blue));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .department-badge {
            background: #e3f2fd;
            color: var(--rosseti-blue);
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85rem;
        }
        
        .experience-badge {
            background: #fff3cd;
            color: #856404;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Заголовок -->
        <div class="row mb-4">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="display-6">
                            <i class="fas fa-users"></i> Сотрудники компании
                        </h1>
                        <p class="lead text-muted">Управление персоналом энергосистемы</p>
                    </div>
                    <div>
                        <a href="adminpage.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Назад
                        </a>
                        <a href="add_employee.php" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Добавить сотрудника
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Сообщения -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : ($_SESSION['message_type'] == 'warning' ? 'warning' : 'success'); ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <!-- Быстрая статистика -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h1 class="display-4 text-primary"><?php echo $total_employees; ?></h1>
                        <p class="text-muted">Всего сотрудников</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h1 class="display-4 text-success"><?php echo number_format($avg_salary, 0, ',', ' '); ?></h1>
                        <p class="text-muted">Средняя зарплата (₽)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <?php
                        $active_employees = $conn->query("SELECT COUNT(*) FROM employees WHERE hire_date <= DATE_SUB(NOW(), INTERVAL 1 YEAR)")->fetch_row()[0];
                        ?>
                        <h1 class="display-4 text-info"><?php echo $active_employees; ?></h1>
                        <p class="text-muted">Опыт > 1 года</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <?php
                        $new_employees = $conn->query("SELECT COUNT(*) FROM employees WHERE hire_date >= DATE_SUB(NOW(), INTERVAL 3 MONTH)")->fetch_row()[0];
                        ?>
                        <h1 class="display-4 text-warning"><?php echo $new_employees; ?></h1>
                        <p class="text-muted">Новых (3 месяца)</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Фильтры -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <i class="fas fa-filter"></i> Фильтры и поиск
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Поиск по имени, email или телефону..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="department">
                            <option value="">Все отделы</option>
                            <?php while ($dept = $departments->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($dept['department']); ?>" 
                                        <?php echo $dept['department'] == $department ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['department']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="position">
                            <option value="">Все должности</option>
                            <?php while ($pos = $positions->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($pos['position']); ?>" 
                                        <?php echo $pos['position'] == $position ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($pos['position']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Найти
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Таблица сотрудников -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Список сотрудников
                    <span class="badge bg-secondary ms-2"><?php echo $result->num_rows; ?></span>
                </h5>
                <div>
                    <button class="btn btn-outline-success btn-sm me-2" onclick="printTable()">
                        <i class="fas fa-print"></i> Печать
                    </button>
                    <a href="employee_report.php" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-chart-bar"></i> Отчет
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="employeesTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Сотрудник</th>
                                <th>Должность</th>
                                <th>Отдел</th>
                                <th>Контакты</th>
                                <th>Дата приема</th>
                                <th>Опыт</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $counter = 1; ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="employee-avatar me-3">
                                                    <?php 
                                                    $name_parts = explode(' ', $row['full_name']);
                                                    $initials = '';
                                                    foreach ($name_parts as $part) {
                                                        $initials .= mb_substr($part, 0, 1, 'UTF-8');
                                                    }
                                                    echo mb_strtoupper($initials);
                                                    ?>
                                                </div>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
                                                    <?php if ($row['salary']): ?>
                                                        <br><small class="text-muted">Зарплата: <?php echo number_format($row['salary'], 0, ',', ' '); ?> ₽</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($row['position']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($row['department']): ?>
                                                <span class="department-badge"><?php echo htmlspecialchars($row['department']); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <?php if ($row['email']): ?>
                                                    <div><i class="fas fa-envelope text-primary"></i> <?php echo htmlspecialchars($row['email']); ?></div>
                                                <?php endif; ?>
                                                <?php if ($row['phone']): ?>
                                                    <div><i class="fas fa-phone text-success"></i> <?php echo htmlspecialchars($row['phone']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo $row['hire_date'] ? date('d.m.Y', strtotime($row['hire_date'])) : '—'; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['hire_date']): 
                                                $hire_date = new DateTime($row['hire_date']);
                                                $today = new DateTime();
                                                $interval = $today->diff($hire_date);
                                                $years = $interval->y;
                                                $months = $interval->m;
                                                
                                                if ($years > 0) {
                                                    $experience = "$years год" . ($years > 1 && $years < 5 ? 'а' : ($years >= 5 ? 'ов' : ''));
                                                    $badge_class = $years >= 5 ? 'bg-success' : ($years >= 3 ? 'bg-info' : 'bg-warning');
                                                } else {
                                                    $experience = "$months мес.";
                                                    $badge_class = 'bg-secondary';
                                                }
                                            ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <?php echo $experience; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="view_employee.php?id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-outline-info" title="Профиль">
                                                    <i class="fas fa-user"></i>
                                                </a>
                                                <a href="edit_employee.php?id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-outline-primary" title="Изменить">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" class="d-inline" 
                                                      onsubmit="return confirmDelete('<?php echo addslashes($row['full_name']); ?>')">
                                                    <input type="hidden" name="employee_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" name="delete_employee" 
                                                            class="btn btn-outline-danger" title="Удалить">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-user-slash fa-3x mb-3"></i>
                                            <h5>Сотрудники не найдены</h5>
                                            <p>Добавьте первого сотрудника или измените критерии поиска</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(name) {
            return confirm(`Вы уверены, что хотите удалить сотрудника "${name}"?`);
        }
        
        function printTable() {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Список сотрудников - Россети</title>
                    <style>
                        body { font-family: Arial, sans-serif; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .header { text-align: center; margin-bottom: 20px; }
                        .date { float: right; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>Список сотрудников - Россети</h2>
                        <p>Отчет от ${new Date().toLocaleDateString('ru-RU')}</p>
                    </div>
                    ${document.getElementById('employeesTable').outerHTML}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }
        
        // Сортировка таблицы
        document.querySelectorAll('#employeesTable th').forEach((th, index) => {
            th.addEventListener('click', () => {
                sortTable(index);
            });
        });
        
        function sortTable(columnIndex) {
            const table = document.getElementById('employeesTable');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                const aText = a.children[columnIndex].textContent.toLowerCase();
                const bText = b.children[columnIndex].textContent.toLowerCase();
                
                if (!isNaN(aText) && !isNaN(bText)) {
                    return aText - bText;
                }
                
                return aText.localeCompare(bText);
            });
            
            tbody.innerHTML = '';
            rows.forEach(row => tbody.appendChild(row));
        }
    </script>
</body>
</html>
<?php 
$conn->close();
?>