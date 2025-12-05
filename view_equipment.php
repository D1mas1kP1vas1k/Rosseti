<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT e.*, s.name as substation_name FROM equipment e LEFT JOIN substations s ON e.substation_id = s.id WHERE e.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: equipment.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр оборудования</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Оборудование: <?php echo htmlspecialchars($item['name']); ?></h4>
                        <a href="equipment.php" class="btn btn-outline-secondary btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <p><strong>Тип:</strong> <?php echo htmlspecialchars($item['type']); ?></p>
                        <p><strong>Подстанция:</strong> <?php echo htmlspecialchars($item['substation_name'] ?? 'Не назначено'); ?></p>
                        <p><strong>Дата установки:</strong> <?php echo $item['installation_date'] ? date('d.m.Y', strtotime($item['installation_date'])) : '—'; ?></p>
                        <p><strong>Техсостояние:</strong> <?php echo htmlspecialchars($item['technical_state']); ?></p>
                        <p><strong>Серийный номер:</strong> <?php echo htmlspecialchars($item['serial_number']); ?></p>
                        <p><strong>Производитель:</strong> <?php echo htmlspecialchars($item['manufacturer']); ?></p>
                        <p><strong>Мощность:</strong> <?php echo $item['power']; ?></p>
                        <p><strong>Напряжение:</strong> <?php echo $item['voltage']; ?></p>
                        <p><strong>Следующее ТО:</strong> <?php echo $item['next_maintenance'] ? date('d.m.Y', strtotime($item['next_maintenance'])) : '—'; ?></p>
                        <p><strong>Примечания:</strong><br><?php echo nl2br(htmlspecialchars($item['notes'])); ?></p>
                        <div class="d-flex gap-2">
                            <a href="edit_equipment.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">Изменить</a>
                            <a href="equipment.php" class="btn btn-secondary">Закрыть</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>