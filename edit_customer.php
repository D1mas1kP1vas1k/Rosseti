<?php
require_once 'db_connection.php';
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM customers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: customers.php");
    exit();
}

$message = '';
if (isset($_POST['edit_customer'])) {
    $name = sanitize($_POST['name']);
    $address = sanitize($_POST['address']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);

    $update = $conn->prepare("UPDATE customers SET name=?, address=?, phone=?, email=? WHERE id=?");
    $update->bind_param("ssssi", $name, $address, $phone, $email, $id);
    if ($update->execute()) {
        $_SESSION['message'] = "Потребитель обновлен";
        $_SESSION['message_type'] = 'success';
        header("Location: customers.php");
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
    <title>Редактировать потребителя</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Редактировать потребителя</h4>
                        <a href="customers.php" class="btn btn-outline-light btn-sm">Назад</a>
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
                                <label class="form-label">Адрес</label>
                                <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($item['address']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Телефон</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($item['phone']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($item['email']); ?>">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_customer" class="btn btn-primary">Сохранить</button>
                                <a href="customers.php" class="btn btn-secondary">Отмена</a>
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