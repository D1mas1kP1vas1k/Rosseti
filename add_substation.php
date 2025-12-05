<?php
require_once 'db_connection.php';
session_start();

// Проверка авторизации
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $voltage_level = $_POST['voltage_level'];
    $location = $_POST['location'];
    $status = $_POST['status'];
    $last_inspection = $_POST['last_inspection'] ?: null;
    
    $sql = "INSERT INTO substations (name, voltage_level, location, status, last_inspection) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $voltage_level, $location, $status, $last_inspection);
    
    if ($stmt->execute()) {
        $message = "<div class='alert success'>Подстанция успешно добавлена!</div>";
        // Очистка формы после успешного добавления
        $_POST = array();
    } else {
        $message = "<div class='alert error'>Ошибка: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить подстанцию - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
            --rosseti-dark-blue: #003366;
            --rosseti-gray: #F5F5F5;
            --rosseti-red: #E30613;
            --rosseti-green: #28a745;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 84, 166, 0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, var(--rosseti-dark-blue), var(--rosseti-blue));
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .header h1 {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            font-size: 1.8rem;
        }
        
        .header h1 i {
            color: #FFD700;
            font-size: 2rem;
        }
        
        .content {
            padding: 40px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid var(--rosseti-green);
        }
        
        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--rosseti-red);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--rosseti-dark-blue);
            font-size: 1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--rosseti-blue);
            box-shadow: 0 0 0 3px rgba(0, 84, 166, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 15px;
            border-radius: 12px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--rosseti-green), #20c997);
            color: white;
        }
        
        .btn-secondary {
            background: var(--rosseti-gray);
            color: var(--rosseti-dark-blue);
            border: 1px solid #ddd;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.15);
        }
        
        .required::after {
            content: " *";
            color: var(--rosseti-red);
        }
        
        @media (max-width: 768px) {
            .container {
                border-radius: 10px;
            }
            
            .content {
                padding: 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-plus-circle"></i> Добавить новую подстанцию</h1>
    </div>
    
    <div class="content">
        <?php echo $message; ?>
        
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="required">Название подстанции</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" 
                           required placeholder="Введите название">
                </div>
                
                <div class="form-group">
                    <label for="voltage_level" class="required">Уровень напряжения</label>
                    <select id="voltage_level" name="voltage_level" class="form-control" required>
                        <option value="">Выберите уровень</option>
                        <option value="110 кВ" <?php echo (isset($_POST['voltage_level']) && $_POST['voltage_level'] == '110 кВ') ? 'selected' : ''; ?>>110 кВ</option>
                        <option value="220 кВ" <?php echo (isset($_POST['voltage_level']) && $_POST['voltage_level'] == '220 кВ') ? 'selected' : ''; ?>>220 кВ</option>
                        <option value="330 кВ" <?php echo (isset($_POST['voltage_level']) && $_POST['voltage_level'] == '330 кВ') ? 'selected' : ''; ?>>330 кВ</option>
                        <option value="500 кВ" <?php echo (isset($_POST['voltage_level']) && $_POST['voltage_level'] == '500 кВ') ? 'selected' : ''; ?>>500 кВ</option>
                        <option value="750 кВ" <?php echo (isset($_POST['voltage_level']) && $_POST['voltage_level'] == '750 кВ') ? 'selected' : ''; ?>>750 кВ</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="location" class="required">Местоположение</label>
                <input type="text" id="location" name="location" class="form-control" 
                       value="<?php echo isset($_POST['location']) ? $_POST['location'] : ''; ?>" 
                       required placeholder="Адрес или координаты">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="status" class="required">Статус</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="">Выберите статус</option>
                        <option value="Работает" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Работает') ? 'selected' : ''; ?>>Работает</option>
                        <option value="На ремонте" <?php echo (isset($_POST['status']) && $_POST['status'] == 'На ремонте') ? 'selected' : ''; ?>>На ремонте</option>
                        <option value="В резерве" <?php echo (isset($_POST['status']) && $_POST['status'] == 'В резерве') ? 'selected' : ''; ?>>В резерве</option>
                        <option value="Отключена" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Отключена') ? 'selected' : ''; ?>>Отключена</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="last_inspection">Дата последней проверки</label>
                    <input type="date" id="last_inspection" name="last_inspection" class="form-control"
                           value="<?php echo isset($_POST['last_inspection']) ? $_POST['last_inspection'] : date('Y-m-d'); ?>">
                </div>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Сохранить подстанцию
                </button>
                <a href="substations.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Отмена
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Установка максимальной даты как сегодня
    document.getElementById('last_inspection').max = new Date().toISOString().split('T')[0];
    
    // Валидация формы
    document.querySelector('form').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const voltage = document.getElementById('voltage_level').value;
        const location = document.getElementById('location').value.trim();
        const status = document.getElementById('status').value;
        
        if (!name || !voltage || !location || !status) {
            e.preventDefault();
            alert('Пожалуйста, заполните все обязательные поля!');
            return false;
        }
        
        return true;
    });
</script>
</body>
</html>
<?php $conn->close(); ?>