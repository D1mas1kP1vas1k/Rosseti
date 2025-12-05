<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM employees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$stmt->close();

if (!$employee) {
    header("Location: employees.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль сотрудника</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Профиль сотрудника</h4>
                        <a href="employees.php" class="btn btn-outline-light btn-sm">Назад</a>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">ФИО</label>
                            <p class="form-control-static"><strong><?php echo htmlspecialchars($employee['full_name']); ?></strong></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Должность</label>
                            <p class="form-control-static"><?php echo htmlspecialchars($employee['position']); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Отдел</label>
                            <p class="form-control-static"><?php echo htmlspecialchars($employee['department']); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <p class="form-control-static"><?php echo htmlspecialchars($employee['email']); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Телефон</label>
                            <p class="form-control-static"><?php echo htmlspecialchars($employee['phone']); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Дата приема</label>
                            <p class="form-control-static"><?php echo date('d.m.Y', strtotime($employee['hire_date'])); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Зарплата</label>
                            <p class="form-control-static"><?php echo number_format($employee['salary'], 0, ',', ' '); ?> ₽</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="edit_employee.php?id=<?php echo $employee['id']; ?>" class="btn btn-primary">Редактировать</a>
                            <a href="employees.php" class="btn btn-secondary">Назад</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
