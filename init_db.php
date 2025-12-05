<?php
require_once 'db_connection.php';

// Удаление существующих таблиц (осторожно - это удалит все данные!)
$drop_tables = ['logs', 'maintenance', 'incidents', 'energy_consumption', 'customers', 'equipment', 'substations', 'employees'];
foreach ($drop_tables as $table) {
    $conn->query("DROP TABLE IF EXISTS $table");
}

// Создание таблиц если их нет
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

// Добавление тестовых данных - подстанции
$substations_data = [
    ['name' => 'Подстанция Московская', 'voltage_level' => '110 кВ', 'location' => 'Москва, ул. Ленина, 1', 'status' => 'Работает'],
    ['name' => 'Подстанция Центральная', 'voltage_level' => '220 кВ', 'location' => 'Москва, ул. Советская, 5', 'status' => 'Работает'],
    ['name' => 'Подстанция Северная', 'voltage_level' => '35 кВ', 'location' => 'Москва, ул. Октябрьская, 10', 'status' => 'Работает'],
    ['name' => 'Подстанция Южная', 'voltage_level' => '110 кВ', 'location' => 'Москва, ул. Комсомольская, 15', 'status' => 'На обслуживании'],
];

foreach ($substations_data as $sub) {
    $name = $conn->real_escape_string($sub['name']);
    $voltage_level = $conn->real_escape_string($sub['voltage_level']);
    $location = $conn->real_escape_string($sub['location']);
    $status = $conn->real_escape_string($sub['status']);
    $conn->query("INSERT INTO substations (name, voltage_level, location, status, last_inspection) VALUES ('$name', '$voltage_level', '$location', '$status', CURDATE())");
}

// Добавление тестовых данных - сотрудники
$employees_data = [
    ['full_name' => 'Иван Петров', 'position' => 'Инженер', 'department' => 'Техническое обслуживание', 'email' => 'ipetrov@rosseti.ru', 'phone' => '+7-915-123-45-67', 'salary' => 50000],
    ['full_name' => 'Мария Сидорова', 'position' => 'Старший инженер', 'department' => 'Управление', 'email' => 'msidorova@rosseti.ru', 'phone' => '+7-915-234-56-78', 'salary' => 65000],
];

foreach ($employees_data as $emp) {
    $full_name = $conn->real_escape_string($emp['full_name']);
    $position = $conn->real_escape_string($emp['position']);
    $department = $conn->real_escape_string($emp['department']);
    $email = $conn->real_escape_string($emp['email']);
    $phone = $conn->real_escape_string($emp['phone']);
    $salary = intval($emp['salary']);
    $conn->query("INSERT INTO employees (full_name, position, department, email, phone, hire_date, salary) VALUES ('$full_name', '$position', '$department', '$email', '$phone', CURDATE(), $salary)");
}

// Добавление тестовых данных - клиенты
$customers_data = [
    ['name' => 'ООО Промышленное предприятие', 'address' => 'Москва, ул. Промышленная, 1', 'phone' => '+7-495-111-22-33', 'email' => 'info@company1.ru'],
    ['name' => 'ООО Торговый центр', 'address' => 'Москва, ул. Торговая, 5', 'phone' => '+7-495-222-33-44', 'email' => 'info@company2.ru'],
];

foreach ($customers_data as $cust) {
    $name = $conn->real_escape_string($cust['name']);
    $address = $conn->real_escape_string($cust['address']);
    $phone = $conn->real_escape_string($cust['phone']);
    $email = $conn->real_escape_string($cust['email']);
    $conn->query("INSERT INTO customers (name, address, phone, email) VALUES ('$name', '$address', '$phone', '$email')");
}

$conn->close();
echo "Таблицы инициализированы успешно с тестовыми данными!";
?>
