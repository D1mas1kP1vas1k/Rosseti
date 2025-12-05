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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр инцидента</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Инцидент #<?php echo $item['id']; ?></h4>
                        <a href="incidents.php" class="btn btn-outline-secondary btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <p><strong>Дата и время:</strong> <?php echo date('d.m.Y H:i', strtotime($item['incident_date'])); ?></p>
                        <p><strong>Описание:</strong><br><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                        <p><strong>Статус:</strong> <?php echo htmlspecialchars($item['status']); ?></p>
                        <div class="d-flex gap-2">
                            <a href="edit_incident.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">Изменить</a>
                            <a href="incidents.php" class="btn btn-secondary">Закрыть</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>