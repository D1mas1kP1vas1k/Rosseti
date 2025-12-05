<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM energy_consumption WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: energy.php");
    exit();
}

$message = '';
if (isset($_POST['edit_energy'])) {
    $consumption_date = $_POST['consumption_date'] ?: null;
    $consumption_kwh = floatval($_POST['consumption_kwh']);

    $update = $conn->prepare("UPDATE energy_consumption SET consumption_date=?, consumption_kwh=? WHERE id=?");
    $update->bind_param("sdi", $consumption_date, $consumption_kwh, $id);
    if ($update->execute()) {
        $_SESSION['message'] = "Запись обновлена";
        $_SESSION['message_type'] = 'success';
        header("Location: energy.php");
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
    <title>Редактировать запись энергопотребления</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Редактировать запись</h4>
                        <a href="energy.php" class="btn btn-outline-light btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Дата и время</label>
                                <input type="datetime-local" name="consumption_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($item['consumption_date'])); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Потребление (кВт)</label>
                                <input type="number" step="0.01" name="consumption_kwh" class="form-control" value="<?php echo $item['consumption_kwh']; ?>">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_energy" class="btn btn-primary">Сохранить</button>
                                <a href="energy.php" class="btn btn-secondary">Отмена</a>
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