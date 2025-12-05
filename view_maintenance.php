<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT m.*, e.full_name FROM maintenance m LEFT JOIN employees e ON m.responsible_id = e.id WHERE m.id = ?";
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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр работы</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Работа #<?php echo $item['id']; ?></h4>
                        <a href="maintenance.php" class="btn btn-outline-secondary btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <p><strong>Дата работ:</strong> <?php echo $item['work_date'] ? date('d.m.Y', strtotime($item['work_date'])) : '—'; ?></p>
                        <p><strong>Описание:</strong><br><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                        <p><strong>Ответственный:</strong> <?php echo htmlspecialchars($item['full_name'] ?? 'Не назначен'); ?></p>
                        <p><strong>Статус:</strong> <?php echo htmlspecialchars($item['status']); ?></p>
                        <div class="d-flex gap-2">
                            <a href="edit_maintenance.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">Изменить</a>
                            <a href="maintenance.php" class="btn btn-secondary">Закрыть</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>