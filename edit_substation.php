<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM substations WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: substations.php");
    exit();
}

$message = '';
if (isset($_POST['edit_substation'])) {
    $name = sanitize($_POST['name']);
    $voltage_level = sanitize($_POST['voltage_level']);
    $location = sanitize($_POST['location']);
    $status = sanitize($_POST['status']);
    $last_inspection = $_POST['last_inspection'] ?: null;

    $update = $conn->prepare("UPDATE substations SET name=?, voltage_level=?, location=?, status=?, last_inspection=? WHERE id=?");
    $update->bind_param("sssssi", $name, $voltage_level, $location, $status, $last_inspection, $id);
    if ($update->execute()) {
        $_SESSION['message'] = "Подстанция обновлена";
        $_SESSION['message_type'] = 'success';
        header("Location: substations.php");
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
    <title>Редактировать подстанцию</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Редактировать подстанцию</h4>
                        <a href="substations.php" class="btn btn-outline-light btn-sm">Назад</a>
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
                                <label class="form-label">Уровень напряжения</label>
                                <input type="text" name="voltage_level" class="form-control" value="<?php echo htmlspecialchars($item['voltage_level']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Местоположение</label>
                                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($item['location']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Статус</label>
                                <input type="text" name="status" class="form-control" value="<?php echo htmlspecialchars($item['status']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Последняя проверка</label>
                                <input type="date" name="last_inspection" class="form-control" value="<?php echo $item['last_inspection']; ?>">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_substation" class="btn btn-primary">Сохранить</button>
                                <a href="substations.php" class="btn btn-secondary">Отмена</a>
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