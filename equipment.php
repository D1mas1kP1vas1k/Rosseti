<?php
require_once 'db_connection.php';
session_start();

// Проверка авторизации
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Обработка удаления
if (isset($_POST['delete_equipment'])) {
    $equipment_id = $_POST['equipment_id'];
    
    $sql = "DELETE FROM equipment WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $equipment_id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Оборудование успешно удалено";
        $_SESSION['message_type'] = "success";
        logAction("Удаление оборудования", "ID: $equipment_id");
    } else {
        $_SESSION['message'] = "Ошибка удаления: " . $conn->error;
        $_SESSION['message_type'] = "error";
    }
    $stmt->close();
    
    header("Location: equipment.php");
    exit();
}

// Получение данных с фильтрацией
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$substation_id = isset($_GET['substation_id']) ? intval($_GET['substation_id']) : 0;
$type_filter = isset($_GET['type']) ? sanitize($_GET['type']) : '';

$sql = "SELECT e.*, s.name as substation_name 
        FROM equipment e 
        LEFT JOIN substations s ON e.substation_id = s.id 
        WHERE 1=1";

$params = [];
$types = "";

if ($search) {
    $sql .= " AND (e.name LIKE ? OR e.type LIKE ? OR e.technical_state LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

if ($substation_id > 0) {
    $sql .= " AND e.substation_id = ?";
    $params[] = $substation_id;
    $types .= "i";
}

if ($type_filter) {
    $sql .= " AND e.type = ?";
    $params[] = $type_filter;
    $types .= "s";
}

$sql .= " ORDER BY e.name";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Получение списка подстанций для фильтра
$substations_result = $conn->query("SELECT id, name FROM substations ORDER BY name");
$types_result = $conn->query("SELECT DISTINCT type FROM equipment ORDER BY type");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оборудование - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
            --rosseti-dark-blue: #003366;
            --rosseti-red: #E30613;
            --rosseti-green: #28a745;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-good { background: #d4edda; color: #155724; }
        .status-warning { background: #fff3cd; color: #856404; }
        .status-critical { background: #f8d7da; color: #721c24; }
        
        .card-header {
            background: linear-gradient(135deg, var(--rosseti-dark-blue), var(--rosseti-blue));
            color: white;
        }
        
        .btn-rosseti {
            background: var(--rosseti-blue);
            color: white;
            border: none;
        }
        
        .btn-rosseti:hover {
            background: var(--rosseti-light-blue);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Заголовок -->
        <div class="row mb-4">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="display-6">
                        <i class="fas fa-cogs"></i> Оборудование подстанций
                    </h1>
                    <div>
                        <a href="adminpage.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Назад
                        </a>
                        <a href="add_equipment.php" class="btn btn-rosseti">
                            <i class="fas fa-plus"></i> Добавить оборудование
                        </a>
                    </div>
                </div>
                <p class="lead text-muted">Управление техническим оборудованием энергосистемы</p>
            </div>
        </div>

        <!-- Сообщения -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] == 'error' ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <!-- Фильтры -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-filter"></i> Фильтры
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" placeholder="Поиск по названию..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="substation_id">
                            <option value="">Все подстанции</option>
                            <?php while ($sub = $substations_result->fetch_assoc()): ?>
                                <option value="<?php echo $sub['id']; ?>" <?php echo $sub['id'] == $substation_id ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sub['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="type">
                            <option value="">Все типы</option>
                            <?php while ($type = $types_result->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($type['type']); ?>" <?php echo $type['type'] == $type_filter ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($type['type']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-rosseti w-100">
                            <i class="fas fa-search"></i> Применить
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Таблица оборудования -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Список оборудования
                    <span class="badge bg-secondary ms-2"><?php echo $result->num_rows; ?> шт.</span>
                </h5>
                <button class="btn btn-outline-primary btn-sm" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Экспорт
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Тип</th>
                                <th>Подстанция</th>
                                <th>Дата установки</th>
                                <th>Техсостояние</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                            <?php if ($row['installation_date'] && date('Y', strtotime($row['installation_date'])) < 2010): ?>
                                                <span class="badge bg-warning text-dark ms-1" title="Устаревшее оборудование">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($row['type']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($row['substation_name']): ?>
                                                <a href="substations.php?search=<?php echo urlencode($row['substation_name']); ?>" 
                                                   class="text-decoration-none">
                                                    <i class="fas fa-subway"></i> <?php echo htmlspecialchars($row['substation_name']); ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Не назначено</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo $row['installation_date'] ? date('d.m.Y', strtotime($row['installation_date'])) : '—'; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status_class = 'status-good';
                                            if (strpos(strtolower($row['technical_state']), 'требует') !== false) {
                                                $status_class = 'status-warning';
                                            } elseif (strpos(strtolower($row['technical_state']), 'аварий') !== false) {
                                                $status_class = 'status-critical';
                                            }
                                            ?>
                                            <span class="status-badge <?php echo $status_class; ?>">
                                                <i class="fas fa-<?php echo $status_class == 'status-critical' ? 'exclamation-circle' : ($status_class == 'status-warning' ? 'exclamation-triangle' : 'check-circle'); ?>"></i>
                                                <?php echo htmlspecialchars($row['technical_state']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="view_equipment.php?id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-outline-info" title="Просмотр">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit_equipment.php?id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-outline-primary" title="Изменить">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Удалить оборудование \'<?php echo addslashes($row['name']); ?>\'?')">
                                                    <input type="hidden" name="equipment_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" name="delete_equipment" 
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
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-cogs fa-3x mb-3"></i>
                                            <h5>Оборудование не найдено</h5>
                                            <p>Добавьте первое оборудование или измените критерии поиска</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Статистика -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Всего оборудования</h6>
                                <h3 class="card-text"><?php echo $result->num_rows; ?></h3>
                            </div>
                            <i class="fas fa-cogs fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Исправно</h6>
                                <h3 class="card-text">
                                    <?php 
                                    $good_count = $conn->query("SELECT COUNT(*) FROM equipment WHERE technical_state LIKE '%исправ%'")->fetch_row()[0];
                                    echo $good_count;
                                    ?>
                                </h3>
                            </div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Требует ремонта</h6>
                                <h3 class="card-text">
                                    <?php 
                                    $warning_count = $conn->query("SELECT COUNT(*) FROM equipment WHERE technical_state LIKE '%требует%'")->fetch_row()[0];
                                    echo $warning_count;
                                    ?>
                                </h3>
                            </div>
                            <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Аварийное</h6>
                                <h3 class="card-text">
                                    <?php 
                                    $critical_count = $conn->query("SELECT COUNT(*) FROM equipment WHERE technical_state LIKE '%аварий%'")->fetch_row()[0];
                                    echo $critical_count;
                                    ?>
                                </h3>
                            </div>
                            <i class="fas fa-times-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        function exportToExcel() {
            const table = document.querySelector('table');
            const workbook = XLSX.utils.table_to_book(table, {sheet: "Оборудование"});
            XLSX.writeFile(workbook, 'Оборудование_Россети_' + new Date().toLocaleDateString('ru-RU') + '.xlsx');
        }
    </script>
</body>
</html>
<?php 
$conn->close();
?>