<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM maintenance WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: maintenance.php");
    exit();
}

// Получаем список сотрудников
$employees = $conn->query("SELECT id, full_name FROM employees ORDER BY full_name");

$message = '';
if (isset($_POST['edit_maintenance'])) {
    $description = sanitize($_POST['description']);
    $work_date = $_POST['work_date'] ?: null;
    $responsible_id = intval($_POST['responsible_id']);
    $status = sanitize($_POST['status']);

    $update = $conn->prepare("UPDATE maintenance SET description=?, work_date=?, responsible_id=?, status=? WHERE id=?");
    $update->bind_param("ssisi", $description, $work_date, $responsible_id, $status, $id);
    if ($update->execute()) {
        $_SESSION['message'] = "Работа обновлена";
        $_SESSION['message_type'] = 'success';
        header("Location: maintenance.php");
        exit();
    } else {
        $message = "Ошибка: " . $conn->error;
    }
    $update->close();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать работу</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Редактировать работу</h4>
                        <a href="maintenance.php" class="btn btn-outline-light btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Дата работ</label>
                                <input type="date" name="work_date" class="form-control" value="<?php echo $item['work_date']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Описание</label>
                                <textarea name="description" class="form-control"><?php echo htmlspecialchars($item['description']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ответственный</label>
                                <select name="responsible_id" class="form-select">
                                    <option value="0">Не назначен</option>
                                    <?php while ($e = $employees->fetch_assoc()): ?>
                                        <option value="<?php echo $e['id']; ?>" <?php echo $e['id']==$item['responsible_id']? 'selected' : ''; ?>><?php echo htmlspecialchars($e['full_name']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Статус</label>
                                <input type="text" name="status" class="form-control" value="<?php echo htmlspecialchars($item['status']); ?>">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_maintenance" class="btn btn-primary">Сохранить</button>
                                <a href="maintenance.php" class="btn btn-secondary">Отмена</a>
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