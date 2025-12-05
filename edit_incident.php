<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM incidents WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: incidents.php");
    exit();
}

$message = '';
if (isset($_POST['edit_incident'])) {
    $description = sanitize($_POST['description']);
    $incident_date = $_POST['incident_date'] ?: null;
    $status = sanitize($_POST['status']);

    $update = $conn->prepare("UPDATE incidents SET description=?, incident_date=?, status=? WHERE id=?");
    $update->bind_param("sssi", $description, $incident_date, $status, $id);
    if ($update->execute()) {
        $_SESSION['message'] = "Инцидент обновлен";
        $_SESSION['message_type'] = 'success';
        header("Location: incidents.php");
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
    <title>Редактировать инцидент</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Редактировать инцидент</h4>
                        <a href="incidents.php" class="btn btn-outline-light btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Дата и время</label>
                                <input type="datetime-local" name="incident_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($item['incident_date'])); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Описание</label>
                                <textarea name="description" class="form-control"><?php echo htmlspecialchars($item['description']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Статус</label>
                                <input type="text" name="status" class="form-control" value="<?php echo htmlspecialchars($item['status']); ?>">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_incident" class="btn btn-primary">Сохранить</button>
                                <a href="incidents.php" class="btn btn-secondary">Отмена</a>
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