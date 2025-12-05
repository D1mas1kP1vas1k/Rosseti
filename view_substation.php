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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр подстанции</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Подстанция: <?php echo htmlspecialchars($item['name']); ?></h4>
                        <a href="substations.php" class="btn btn-outline-secondary btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <p><strong>Уровень напряжения:</strong> <?php echo htmlspecialchars($item['voltage_level']); ?></p>
                        <p><strong>Местоположение:</strong> <?php echo htmlspecialchars($item['location']); ?></p>
                        <p><strong>Статус:</strong> <?php echo htmlspecialchars($item['status']); ?></p>
                        <p><strong>Последняя проверка:</strong> <?php echo $item['last_inspection'] ? date('d.m.Y', strtotime($item['last_inspection'])) : '—'; ?></p>
                        <div class="d-flex gap-2">
                            <a href="edit_substation.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">Изменить</a>
                            <a href="substations.php" class="btn btn-secondary">Закрыть</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>