<?php
require_once 'db_connection.php';

// Обработка удаления
if (isset($_POST['delete_record'])) {
    $record_id = $_POST['record_id'];
    $sql = "DELETE FROM substations WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $record_id);
    if ($stmt->execute()) {
        $message = "<div class='alert success'>Подстанция успешно удалена</div>";
    } else {
        $message = "<div class='alert error'>Ошибка удаления: " . $conn->error . "</div>";
    }
    $stmt->close();
}

// Получение данных
$sql = "SELECT * FROM substations ORDER BY name";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление подстанциями - Россети</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --rosseti-blue: #0054A6;
            --rosseti-light-blue: #0072CE;
            --rosseti-dark-blue: #003366;
            --rosseti-gray: #F5F5F5;
            --rosseti-red: #E30613;
            --rosseti-green: #28a745;
            --rosseti-yellow: #ffc107;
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
            padding: 20px;
        }
        
        .container {
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 84, 166, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, var(--rosseti-dark-blue), var(--rosseti-blue));
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header h1 {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.8rem;
        }
        
        .header h1 i {
            color: #FFD700;
            font-size: 2rem;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 30px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 0.95rem;
        }
        
        .btn-primary {
            background: var(--rosseti-green);
            color: white;
        }
        
        .btn-secondary {
            background: var(--rosseti-gray);
            color: var(--rosseti-dark-blue);
            border: 1px solid #ddd;
        }
        
        .btn-danger {
            background: var(--rosseti-red);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .content {
            padding: 30px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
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
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        thead {
            background: linear-gradient(to right, var(--rosseti-blue), var(--rosseti-light-blue));
            color: white;
        }
        
        th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 1rem;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        tr:hover {
            background: rgba(0, 84, 166, 0.03);
        }
        
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-maintenance {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 8px 15px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        
        .action-edit {
            background: #e3f2fd;
            color: var(--rosseti-blue);
        }
        
        .action-delete {
            background: #ffebee;
            color: var(--rosseti-red);
        }
        
        .action-view {
            background: #e8f5e9;
            color: var(--rosseti-green);
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1rem;
        }
        
        .no-data i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 15px;
            display: block;
        }
        
        .search-box {
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .search-box input {
            flex: 1;
            min-width: 250px;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 30px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--rosseti-blue);
            box-shadow: 0 0 0 3px rgba(0, 84, 166, 0.1);
        }
        
        @media (max-width: 768px) {
            .container {
                border-radius: 0;
            }
            
            .content {
                padding: 15px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .actions {
                justify-content: center;
            }
            
            th, td {
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-subway"></i> Управление подстанциями</h1>
        <div class="actions">
            <a href="adminpage.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Назад
            </a>
            <a href="add_substation.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Добавить подстанцию
            </a>
        </div>
    </div>
    
    <div class="content">
        <?php if (isset($message)) echo $message; ?>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Поиск подстанций...">
            <select id="statusFilter" style="padding: 12px 20px; border-radius: 30px; border: 2px solid #e0e0e0;">
                <option value="">Все статусы</option>
                <option value="Работает">Работает</option>
                <option value="На ремонте">На ремонте</option>
                <option value="Отключена">Отключена</option>
            </select>
        </div>
        
        <table id="substationsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Уровень напряжения</th>
                    <th>Местоположение</th>
                    <th>Статус</th>
                    <th>Последняя проверка</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $statusClass = '';
                        if ($row['status'] == 'Работает') $statusClass = 'status-active';
                        elseif ($row['status'] == 'На ремонте') $statusClass = 'status-maintenance';
                        else $statusClass = 'status-inactive';
                        
                        echo "<tr data-status='{$row['status']}'>";
                        echo "<td>#" . str_pad($row['id'], 4, '0', STR_PAD_LEFT) . "</td>";
                        echo "<td><strong>{$row['name']}</strong></td>";
                        echo "<td>{$row['voltage_level']}</td>";
                        echo "<td>{$row['location']}</td>";
                        echo "<td><span class='status-badge {$statusClass}'>{$row['status']}</span></td>";
                        echo "<td>" . ($row['last_inspection'] ? date('d.m.Y', strtotime($row['last_inspection'])) : 'Не проводилась') . "</td>";
                        echo "<td>
                                <div class='action-buttons'>
                                    <a href='view_substation.php?id={$row['id']}' class='action-btn action-view'>
                                        <i class='fas fa-eye'></i> Просмотр
                                    </a>
                                    <a href='edit_substation.php?id={$row['id']}' class='action-btn action-edit'>
                                        <i class='fas fa-edit'></i> Изменить
                                    </a>
                                    <form method='post' onsubmit='return confirmDelete()' style='display: inline;'>
                                        <input type='hidden' name='record_id' value='{$row['id']}'>
                                        <button type='submit' name='delete_record' class='action-btn action-delete'>
                                            <i class='fas fa-trash'></i> Удалить
                                        </button>
                                    </form>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>
                            <div class='no-data'>
                                <i class='fas fa-industry'></i>
                                <p>Нет данных о подстанциях</p>
                            </div>
                          </td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function confirmDelete() {
        return confirm('Вы уверены, что хотите удалить эту подстанцию? Это действие нельзя отменить.');
    }
    
    // Поиск и фильтрация
    document.getElementById('searchInput').addEventListener('keyup', function() {
        filterTable();
    });
    
    document.getElementById('statusFilter').addEventListener('change', function() {
        filterTable();
    });
    
    function filterTable() {
        const searchText = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('#substationsTable tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const status = row.getAttribute('data-status');
            
            const matchesSearch = text.includes(searchText);
            const matchesStatus = !statusFilter || status === statusFilter;
            
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    // Сортировка таблицы
    document.querySelectorAll('th').forEach((th, index) => {
        th.style.cursor = 'pointer';
        th.addEventListener('click', () => sortTable(index));
    });
    
    function sortTable(columnIndex) {
        const table = document.getElementById('substationsTable');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.sort((a, b) => {
            const aText = a.children[columnIndex].textContent;
            const bText = b.children[columnIndex].textContent;
            
            // Для числовых значений
            if (!isNaN(aText) && !isNaN(bText)) {
                return aText - bText;
            }
            
            // Для дат
            if (aText.match(/\d{2}\.\d{2}\.\d{4}/) && bText.match(/\d{2}\.\d{2}\.\d{4}/)) {
                return new Date(aText.split('.').reverse().join('-')) - new Date(bText.split('.').reverse().join('-'));
            }
            
            // Для текста
            return aText.localeCompare(bText);
        });
        
        // Очищаем и перезаполняем таблицу
        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
    }
</script>

<?php
$conn->close();
?>
</body>
</html>