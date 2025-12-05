<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Обработка переходов
$pages = [
    'view_substations' => 'substations.php',
    'view_equipment' => 'equipment.php',
    'view_employees' => 'employees.php',
    'view_customers' => 'customers.php',
    'view_incidents' => 'incidents.php',
    'view_maintenance' => 'maintenance.php',
    'view_energy' => 'energy.php'
];

foreach ($pages as $key => $page) {
    if (isset($_POST[$key])) {
        header("Location: $page");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
            --rosseti-dark-blue: #003366;
            --rosseti-gray: #F5F5F5;
            --rosseti-red: #E30613;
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
            background-image: url('https://images.unsplash.com/photo-1629654291660-3c98113a0438?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .header {
            background: linear-gradient(to right, var(--rosseti-dark-blue), var(--rosseti-blue));
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            position: relative;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .header h1 i {
            font-size: 2.2rem;
            color: #FFD700;
        }
        
        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--rosseti-red);
            color: white;
            padding: 10px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logout-btn:hover {
            background: #C40000;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 84, 166, 0.15);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 84, 166, 0.1);
        }
        
        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 84, 166, 0.25);
        }
        
        .dashboard-card h2 {
            color: var(--rosseti-blue);
            margin-bottom: 20px;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid var(--rosseti-light-blue);
            padding-bottom: 10px;
        }
        
        .dashboard-card h2 i {
            color: var(--rosseti-red);
        }
        
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .action-btn {
            background: linear-gradient(to right, var(--rosseti-blue), var(--rosseti-light-blue));
            color: white;
            border: none;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 6px rgba(0, 84, 166, 0.2);
        }
        
        .action-btn:hover {
            background: linear-gradient(to right, var(--rosseti-light-blue), var(--rosseti-blue));
            transform: translateX(5px);
            box-shadow: 0 6px 12px rgba(0, 84, 166, 0.3);
        }
        
        .action-btn i {
            font-size: 1.2rem;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-item {
            background: var(--rosseti-gray);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid var(--rosseti-blue);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--rosseti-blue);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            color: var(--rosseti-dark-blue);
            font-size: 0.9rem;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                padding: 15px;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
            
            .action-btn {
                padding: 14px 20px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
<header class="header">
    <h1><i class="fas fa-bolt"></i> Панель управления Россети</h1>
    <p>Система мониторинга и управления энергосистемой</p>
    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Выход</a>
</header>

<div class="container">
    <!-- Карточка инфраструктуры -->
    <div class="dashboard-card">
        <h2><i class="fas fa-industry"></i> Энергообъекты</h2>
        <p style="color: #666; margin-bottom: 20px;">Управление подстанциями и оборудованием</p>
        <div class="btn-group">
            <a href="substations.php" class="action-btn" style="text-decoration: none; color: white;">
                <span><i class="fas fa-subway"></i> Подстанции</span>
                <i class="fas fa-chevron-right"></i>
            </a>
            <a href="equipment.php" class="action-btn" style="text-decoration: none; color: white;">
                <span><i class="fas fa-cogs"></i> Оборудование</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        <div class="stats">
            <div class="stat-item">
                <div class="stat-value">24/7</div>
                <div class="stat-label">Мониторинг</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">98%</div>
                <div class="stat-label">Надежность</div>
            </div>
        </div>
    </div>

    <!-- Карточка персонала -->
    <div class="dashboard-card">
        <h2><i class="fas fa-users"></i> Персонал</h2>
        <p style="color: #666; margin-bottom: 20px;">Управление сотрудниками и работами</p>
        <div class="btn-group">
            <a href="employees.php" class="action-btn" style="text-decoration: none; color: white;">
                <span><i class="fas fa-user-tie"></i> Сотрудники</span>
                <i class="fas fa-chevron-right"></i>
            </a>
            <a href="maintenance.php" class="action-btn" style="text-decoration: none; color: white;">
                <span><i class="fas fa-tools"></i> Плановые работы</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        <div class="stats">
            <div class="stat-item">
                <div class="stat-value">150+</div>
                <div class="stat-label">Сотрудников</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">12</div>
                <div class="stat-label">Бригад</div>
            </div>
        </div>
    </div>

    <!-- Карточка клиентов -->
    <div class="dashboard-card">
        <h2><i class="fas fa-user-check"></i> Клиенты</h2>
        <p style="color: #666; margin-bottom: 20px;">Управление потребителями и потреблением</p>
        <div class="btn-group">
            <a href="customers.php" class="action-btn" style="text-decoration: none; color: white;">
                <span><i class="fas fa-building"></i> Потребители</span>
                <i class="fas fa-chevron-right"></i>
            </a>
            <a href="energy.php" class="action-btn" style="text-decoration: none; color: white;">
                <span><i class="fas fa-chart-line"></i> Энергопотребление</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        <div class="stats">
            <div class="stat-item">
                <div class="stat-value">5k+</div>
                <div class="stat-label">Клиентов</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">50 МВт</div>
                <div class="stat-label">Нагрузка</div>
            </div>
        </div>
    </div>

    <!-- Карточка инцидентов -->
    <div class="dashboard-card">
        <h2><i class="fas fa-exclamation-triangle"></i> Безопасность</h2>
        <p style="color: #666; margin-bottom: 20px;">Мониторинг и управление инцидентами</p>
        <div class="btn-group">
            <a href="incidents.php" class="action-btn" style="text-decoration: none; color: white;">
                <span><i class="fas fa-history"></i> Аварийные события</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        <div class="stats">
            <div class="stat-item">
                <div class="stat-value">99.8%</div>
                <div class="stat-label">Доступность</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">< 30мин</div>
                <div class="stat-label">Время реакции</div>
            </div>
        </div>
    </div>


</div>

<footer class="footer">
    <p>© 2024 Россети. Все права защищены. Система управления энергоснабжением</p>
    <p style="margin-top: 10px; font-size: 0.8rem; color: #888;">
        Версия 2.1.4 | Последнее обновление: <?php echo date('d.m.Y'); ?>
    </p>
</footer>

<script>
    // Анимация при загрузке
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.dashboard-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            }, index * 100);
        });
    });
</script>
</body>
</html>