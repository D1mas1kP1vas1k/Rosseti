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

$message = '';
if (isset($_POST['edit_employee'])) {
    $full_name = sanitize($_POST['full_name']);
    $position = sanitize($_POST['position']);
    $department = sanitize($_POST['department']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $hire_date = $_POST['hire_date'];
    $salary = intval($_POST['salary']);
    
    $sql = "UPDATE employees SET full_name = ?, position = ?, department = ?, email = ?, phone = ?, hire_date = ?, salary = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssii", $full_name, $position, $department, $email, $phone, $hire_date, $salary, $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Сотрудник успешно обновлен";
        $_SESSION['message_type'] = "success";
        logAction("Редактирование сотрудника", "ID: $id");
        header("Location: employees.php");
        exit();
    } else {
        $message = "Ошибка: " . $conn->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать сотрудника</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Редактировать сотрудника</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">ФИО</label>
                                <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($employee['full_name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Должность</label>
                                <input type="text" class="form-control" name="position" value="<?php echo htmlspecialchars($employee['position']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Отдел</label>
                                <input type="text" class="form-control" name="department" value="<?php echo htmlspecialchars($employee['department']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Телефон</label>
                                <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($employee['phone']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Дата приема на работу</label>
                                <input type="date" class="form-control" name="hire_date" value="<?php echo $employee['hire_date']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Зарплата (₽)</label>
                                <input type="number" class="form-control" name="salary" value="<?php echo $employee['salary']; ?>">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_employee" class="btn btn-primary">Сохранить</button>
                                <a href="employees.php" class="btn btn-secondary">Отмена</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
