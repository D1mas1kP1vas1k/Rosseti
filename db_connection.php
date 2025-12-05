<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rosseti";

// Создаем соединение
$conn = new mysqli($servername, $username, $password, $dbname);

// Проверяем соединение
if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}

// Устанавливаем кодировку
$conn->set_charset("utf8");

// Настройки времени
date_default_timezone_set('Europe/Moscow');

// Функция для очистки данных
function sanitize($data) {
    $data = htmlspecialchars(trim($data));
    return $data;
}

// Функция для логирования действий
function logAction($action, $details = '') {
    global $conn;
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $timestamp = date('Y-m-d H:i:s');
        $sql = "INSERT INTO logs (user_id, action, details, timestamp) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("isss", $user_id, $action, $details, $timestamp);
            $stmt->execute();
            $stmt->close();
        }
    }
}

// Инициализация таблицы users если её нет
$check_users = $conn->query("SHOW TABLES LIKE 'users'");
if ($check_users->num_rows == 0) {
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Добавляем тестового пользователя
    $default_password = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password, email) VALUES ('admin', '$default_password', 'admin@rosseti.ru')");
}

// Инициализация всех остальных таблиц
$tables = [
    "employees" => "CREATE TABLE IF NOT EXISTS employees (
        id INT PRIMARY KEY AUTO_INCREMENT,
        full_name VARCHAR(100) NOT NULL,
        position VARCHAR(50),
        department VARCHAR(50),
        email VARCHAR(100),
        phone VARCHAR(20),
        hire_date DATE,
        salary INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "substations" => "CREATE TABLE IF NOT EXISTS substations (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        voltage_level VARCHAR(50),
        location VARCHAR(200),
        status VARCHAR(50),
        last_inspection DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "equipment" => "CREATE TABLE IF NOT EXISTS equipment (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        type VARCHAR(50),
        substation_id INT,
        installation_date DATE,
        technical_state VARCHAR(100),
        serial_number VARCHAR(100),
        manufacturer VARCHAR(100),
        power FLOAT,
        voltage FLOAT,
        next_maintenance DATE,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (substation_id) REFERENCES substations(id)
    )",
    
    "customers" => "CREATE TABLE IF NOT EXISTS customers (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        address VARCHAR(200),
        phone VARCHAR(20),
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "incidents" => "CREATE TABLE IF NOT EXISTS incidents (
        id INT PRIMARY KEY AUTO_INCREMENT,
        description TEXT,
        incident_date DATETIME,
        status VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "maintenance" => "CREATE TABLE IF NOT EXISTS maintenance (
        id INT PRIMARY KEY AUTO_INCREMENT,
        description TEXT,
        work_date DATE,
        responsible_id INT,
        status VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (responsible_id) REFERENCES employees(id)
    )",
    
    "energy_consumption" => "CREATE TABLE IF NOT EXISTS energy_consumption (
        id INT PRIMARY KEY AUTO_INCREMENT,
        consumption_date DATETIME,
        consumption_kwh FLOAT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "logs" => "CREATE TABLE IF NOT EXISTS logs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT,
        action VARCHAR(100),
        details TEXT,
        timestamp DATETIME,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $name => $sql) {
    $conn->query($sql);
}

// Проверка и добавление отсутствующих колонок в таблицу employees
$result = $conn->query("SHOW COLUMNS FROM employees LIKE 'salary'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE employees ADD COLUMN salary INT DEFAULT 0");
}

// Проверка и добавление отсутствующих колонок в таблицу substations
$result = $conn->query("SHOW COLUMNS FROM substations LIKE 'voltage_level'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE substations ADD COLUMN voltage_level VARCHAR(50)");
}

// Проверка и добавление отсутствующих колонок в таблицу energy_consumption
$result = $conn->query("SHOW COLUMNS FROM energy_consumption LIKE 'consumption_date'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE energy_consumption ADD COLUMN consumption_date DATETIME DEFAULT CURRENT_TIMESTAMP");
}

// Проверка и добавление отсутствующих колонок в таблицу maintenance
$result = $conn->query("SHOW COLUMNS FROM maintenance LIKE 'work_date'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE maintenance ADD COLUMN work_date DATE DEFAULT (CURDATE())");
}
?>