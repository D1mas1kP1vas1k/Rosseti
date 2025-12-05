<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM equipment WHERE id = ?";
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

$message = '';
if (isset($_POST['edit_equipment'])) {
    $name = sanitize($_POST['name']);
    $type = sanitize($_POST['type']);
    $substation_id = intval($_POST['substation_id']);
    $installation_date = $_POST['installation_date'] ?: null;
    $technical_state = sanitize($_POST['technical_state']);
    $serial_number = sanitize($_POST['serial_number']);
    $manufacturer = sanitize($_POST['manufacturer']);
    $power = floatval($_POST['power']);
    $voltage = floatval($_POST['voltage']);
    $next_maintenance = $_POST['next_maintenance'] ?: null;
    $notes = sanitize($_POST['notes']);

    // Обновляем запись оборудования
    $update = $conn->prepare("UPDATE equipment SET name=?, type=?, substation_id=?, installation_date=?, technical_state=?, serial_number=?, manufacturer=?, power=?, voltage=?, next_maintenance=?, notes=? WHERE id=?");
    $update->bind_param("ssissssddssi", $name, $type, $substation_id, $installation_date, $technical_state, $serial_number, $manufacturer, $power, $voltage, $next_maintenance, $notes, $id);
    if ($update->execute()) {
        $_SESSION['message'] = "Оборудование обновлено";
        $_SESSION['message_type'] = 'success';
        header("Location: equipment.php");
        exit();
    } else {
        $message = "Ошибка: " . $conn->error;
    }
    $update->close();
}

// Получаем список подстанций для селекта
$substations = $conn->query("SELECT id, name FROM substations ORDER BY name");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать оборудование</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Редактировать оборудование</h4>
                        <a href="equipment.php" class="btn btn-outline-light btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Название</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($item['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Тип</label>
                                <input type="text" name="type" class="form-control" value="<?php echo htmlspecialchars($item['type']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Подстанция</label>
                                <select name="substation_id" class="form-select">
                                    <option value="0">Не назначено</option>
                                    <?php while ($s = $substations->fetch_assoc()): ?>
                                        <option value="<?php echo $s['id']; ?>" <?php echo $s['id']==$item['substation_id']? 'selected' : ''; ?>><?php echo htmlspecialchars($s['name']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Дата установки</label>
                                <input type="date" name="installation_date" class="form-control" value="<?php echo $item['installation_date']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Техсостояние</label>
                                <input type="text" name="technical_state" class="form-control" value="<?php echo htmlspecialchars($item['technical_state']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Серийный номер</label>
                                <input type="text" name="serial_number" class="form-control" value="<?php echo htmlspecialchars($item['serial_number']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Производитель</label>
                                <input type="text" name="manufacturer" class="form-control" value="<?php echo htmlspecialchars($item['manufacturer']); ?>">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Мощность</label>
                                    <input type="number" step="0.01" name="power" class="form-control" value="<?php echo $item['power']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Напряжение</label>
                                    <input type="number" step="0.01" name="voltage" class="form-control" value="<?php echo $item['voltage']; ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Следующее ТО</label>
                                <input type="date" name="next_maintenance" class="form-control" value="<?php echo $item['next_maintenance']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Примечания</label>
                                <textarea name="notes" class="form-control"><?php echo htmlspecialchars($item['notes']); ?></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_equipment" class="btn btn-primary">Сохранить</button>
                                <a href="equipment.php" class="btn btn-secondary">Отмена</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>