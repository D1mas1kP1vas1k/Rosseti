<?php
require_once 'db_connection.php';
session_start();

// Проверка авторизации
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $type = sanitize($_POST['type']);
    $substation_id = intval($_POST['substation_id']);
    $installation_date = $_POST['installation_date'] ? date('Y-m-d', strtotime($_POST['installation_date'])) : null;
    $technical_state = sanitize($_POST['technical_state']);
    $serial_number = sanitize($_POST['serial_number']);
    $manufacturer = sanitize($_POST['manufacturer']);
    $power = $_POST['power'] ? floatval($_POST['power']) : null;
    $voltage = $_POST['voltage'] ? floatval($_POST['voltage']) : null;
    $next_maintenance = $_POST['next_maintenance'] ? date('Y-m-d', strtotime($_POST['next_maintenance'])) : null;
    $notes = sanitize($_POST['notes']);
    
    $sql = "INSERT INTO equipment (name, type, substation_id, installation_date, technical_state, 
            serial_number, manufacturer, power, voltage, next_maintenance, notes) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissssddss", $name, $type, $substation_id, $installation_date, $technical_state,
                     $serial_number, $manufacturer, $power, $voltage, $next_maintenance, $notes);
    
    if ($stmt->execute()) {
        $equipment_id = $stmt->insert_id;
        logAction("Добавление оборудования", "ID: $equipment_id, Название: $name");
        
        $_SESSION['message'] = "Оборудование '$name' успешно добавлено!";
        $_SESSION['message_type'] = "success";
        header("Location: equipment.php");
        exit();
    } else {
        $message = "Ошибка при добавлении оборудования: " . $stmt->error;
        $message_type = "error";
    }
    $stmt->close();
}

// Получение списка подстанций
$substations = $conn->query("SELECT id, name, voltage_level FROM substations ORDER BY name");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить оборудование - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
            --rosseti-dark-blue: #003366;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--rosseti-dark-blue), var(--rosseti-blue));
            color: white;
        }
        
        .btn-rosseti {
            background: var(--rosseti-blue);
            color: white;
            border: none;
        }
        
        .btn-rosseti:hover {
            background: var(--rosseti-light-blue);
            color: white;
        }
        
        .required::after {
            content: " *";
            color: #dc3545;
        }
        
        .equipment-icon {
            font-size: 5rem;
            color: var(--rosseti-blue);
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Навигация -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="adminpage.php"><i class="fas fa-home"></i> Главная</a></li>
                <li class="breadcrumb-item"><a href="equipment.php">Оборудование</a></li>
                <li class="breadcrumb-item active">Добавление оборудования</li>
            </ol>
        </nav>

        <!-- Заголовок -->
        <div class="row mb-4">
            <div class="col">
                <h1 class="display-5">
                    <i class="fas fa-plus-circle"></i> Добавить новое оборудование
                </h1>
                <p class="lead text-muted">Заполните форму для добавления оборудования в систему</p>
            </div>
        </div>

        <!-- Сообщения -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type == 'error' ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Форма -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-cogs"></i> Основная информация</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="equipmentForm">
                    <div class="row">
                        <!-- Левая колонка -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label required">Название оборудования</label>
                                <input type="text" class="form-control" id="name" name="name" required
                                       placeholder="Например: Трансформатор ТМ-1000">
                            </div>
                            
                            <div class="mb-3">
                                <label for="type" class="form-label required">Тип оборудования</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="">Выберите тип</option>
                                    <option value="Трансформатор">Трансформатор</option>
                                    <option value="Выключатель">Выключатель</option>
                                    <option value="Разъединитель">Разъединитель</option>
                                    <option value="Токопровод">Токопровод</option>
                                    <option value="Реактор">Реактор</option>
                                    <option value="Конденсатор">Конденсатор</option>
                                    <option value="Релейная защита">Релейная защита</option>
                                    <option value="Трансформатор тока">Трансформатор тока</option>
                                    <option value="Трансформатор напряжения">Трансформатор напряжения</option>
                                    <option value="Система управления">Система управления</option>
                                    <option value="Система связи">Система связи</option>
                                    <option value="Другое">Другое</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="substation_id" class="form-label required">Подстанция</label>
                                <select class="form-select" id="substation_id" name="substation_id" required>
                                    <option value="">Выберите подстанцию</option>
                                    <?php while ($sub = $substations->fetch_assoc()): ?>
                                        <option value="<?php echo $sub['id']; ?>">
                                            <?php echo htmlspecialchars($sub['name']); ?> (<?php echo $sub['voltage_level']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="manufacturer" class="form-label">Производитель</label>
                                        <input type="text" class="form-control" id="manufacturer" name="manufacturer"
                                               placeholder="Например: Siemens, ABB">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="serial_number" class="form-label">Серийный номер</label>
                                        <input type="text" class="form-control" id="serial_number" name="serial_number">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Правая колонка -->
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="installation_date" class="form-label">Дата установки</label>
                                        <input type="date" class="form-control" id="installation_date" name="installation_date"
                                               max="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="next_maintenance" class="form-label">Следующее ТО</label>
                                        <input type="date" class="form-control" id="next_maintenance" name="next_maintenance"
                                               min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="power" class="form-label">Мощность (кВА)</label>
                                        <input type="number" step="0.01" class="form-control" id="power" name="power"
                                               placeholder="Например: 1000">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="voltage" class="form-label">Напряжение (кВ)</label>
                                        <input type="number" step="0.01" class="form-control" id="voltage" name="voltage"
                                               placeholder="Например: 110">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="technical_state" class="form-label required">Техническое состояние</label>
                                <select class="form-select" id="technical_state" name="technical_state" required>
                                    <option value="">Выберите состояние</option>
                                    <option value="Исправно">Исправно</option>
                                    <option value="Требует обслуживания">Требует обслуживания</option>
                                    <option value="Требует ремонта">Требует ремонта</option>
                                    <option value="Аварийное состояние">Аварийное состояние</option>
                                    <option value="Выведено из эксплуатации">Выведено из эксплуатации</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="notes" class="form-label">Примечания</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"
                                          placeholder="Дополнительная информация..."></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <!-- Кнопки -->
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="equipment.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Отмена
                            </a>
                        </div>
                        <div>
                            <button type="reset" class="btn btn-outline-warning me-2">
                                <i class="fas fa-redo"></i> Очистить
                            </button>
                            <button type="submit" class="btn btn-rosseti">
                                <i class="fas fa-save"></i> Сохранить оборудование
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Подсказки -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <i class="fas fa-lightbulb equipment-icon"></i>
                        <h5 class="mt-3">Правила заполнения</h5>
                        <p class="text-muted">Заполняйте все обязательные поля (отмечены звёздочкой) для корректного учёта оборудования</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="fas fa-cogs equipment-icon"></i>
                        <h5 class="mt-3">Технические данные</h5>
                        <p class="text-muted">Указывайте точные технические характеристики для правильного планирования обслуживания</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check equipment-icon"></i>
                        <h5 class="mt-3">Планирование ТО</h5>
                        <p class="text-muted">Укажите дату следующего технического обслуживания для своевременного планирования работ</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Валидация формы
        document.getElementById('equipmentForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const type = document.getElementById('type').value;
            const substation = document.getElementById('substation_id').value;
            const state = document.getElementById('technical_state').value;
            
            if (!name || !type || !substation || !state) {
                e.preventDefault();
                alert('Пожалуйста, заполните все обязательные поля!');
                return false;
            }
            
            // Проверка даты установки
            const installDate = document.getElementById('installation_date').value;
            if (installDate) {
                const install = new Date(installDate);
                const today = new Date();
                if (install > today) {
                    e.preventDefault();
                    alert('Дата установки не может быть в будущем!');
                    return false;
                }
            }
            
            return true;
        });
        
        // Автоматическое заполнение даты следующего ТО
        document.getElementById('technical_state').addEventListener('change', function() {
            const nextMaintenance = document.getElementById('next_maintenance');
            if (!nextMaintenance.value) {
                const today = new Date();
                today.setMonth(today.getMonth() + 3); // +3 месяца по умолчанию
                nextMaintenance.value = today.toISOString().split('T')[0];
            }
        });
        
        // Автоматическое определение типа по названию
        document.getElementById('name').addEventListener('blur', function() {
            const name = this.value.toLowerCase();
            const typeSelect = document.getElementById('type');
            
            if (name.includes('трансформатор')) typeSelect.value = 'Трансформатор';
            else if (name.includes('выключатель')) typeSelect.value = 'Выключатель';
            else if (name.includes('разъединитель')) typeSelect.value = 'Разъединитель';
            else if (name.includes('реактор')) typeSelect.value = 'Реактор';
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>