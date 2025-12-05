<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добро пожаловать - Россети</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .welcome-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
        }
        
        .card-header-custom {
            background: linear-gradient(to right, var(--rosseti-blue), var(--rosseti-light-blue));
            color: white;
            padding: 40px;
            border-radius: 15px 15px 0 0;
            text-align: center;
        }
        
        .card-header-custom h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .btn-login {
            background: linear-gradient(to right, var(--rosseti-blue), var(--rosseti-light-blue));
            border: none;
            padding: 12px 40px;
            font-size: 1.1rem;
        }
        
        .btn-login:hover {
            background: linear-gradient(to right, var(--rosseti-light-blue), var(--rosseti-blue));
            color: white;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid var(--rosseti-blue);
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="welcome-card">
        <div class="card-header-custom">
            <h1><i class="fas fa-bolt"></i></h1>
            <h1>Россети</h1>
            <p class="lead mb-0">Система управления энергосистемой</p>
        </div>
        
        <div class="card-body p-5">
            <h3 class="mb-4">Добро пожаловать!</h3>
            
            <div class="info-box">
                <h5><i class="fas fa-key"></i> Данные для входа</h5>
                <p class="mb-0"><strong>Логин:</strong> admin</p>
                <p class="mb-0"><strong>Пароль:</strong> admin123</p>
            </div>
            
            <div class="info-box">
                <h5><i class="fas fa-check-circle"></i> Основные функции</h5>
                <ul class="mb-0">
                    <li>Управление сотрудниками</li>
                    <li>Управление подстанциями и оборудованием</li>
                    <li>Учет потребителей</li>
                    <li>Мониторинг инцидентов</li>
                    <li>Планирование работ</li>
                    <li>Анализ энергопотребления</li>
                </ul>
            </div>
            
            <div class="info-box">
                <h5><i class="fas fa-info-circle"></i> Важная информация</h5>
                <p class="mb-0">Все действия пользователей логируются в системе. Используйте систему в соответствии с корпоративными политиками.</p>
            </div>
            
            <div class="text-center mt-4">
                <a href="login.php" class="btn btn-primary btn-login btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Войти в систему
                </a>
            </div>
        </div>
    </div>
</body>
</html>
