<?php
declare(strict_types=1);

$statuses = statusOptions();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>CRM — Заявки</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f5f5f5; text-align: left; }
        .toolbar { display: flex; gap: 12px; align-items: center; margin-bottom: 16px; }
        .toolbar form { display: flex; gap: 8px; align-items: center; }
        .status { padding: 2px 6px; border-radius: 6px; background: #eef; }
    </style>
</head>
<body>
    <h1>CRM — Заявки</h1>
    <div class="toolbar">
        <a href="/?action=create">➕ Создать заказ</a>
        <form method="get" action="/">
            <input type="hidden" name="action" value="list">
            <input type="text" name="search" placeholder="Поиск по имени/телефону" value="<?= htmlspecialchars((string)($_GET['search'] ?? '')) ?>">
            <select name="status">
                <option value="">Все статусы</option>
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?= htmlspecialchars($key) ?>" <?= ($key === ($_GET['status'] ?? '')) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Фильтр</button>
        </form>
    </div>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Телефон</th>
            <th>Статус</th>
            <th>Создан</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= (int)$order['id'] ?></td>
                <td><?= htmlspecialchars($order['client_name']) ?></td>
                <td><?= htmlspecialchars($order['client_phone']) ?></td>
                <td><span class="status"><?= htmlspecialchars($statuses[$order['status']] ?? $order['status']) ?></span></td>
                <td><?= htmlspecialchars($order['created_at']) ?></td>
                <td>
                    <a href="/?action=view&id=<?= (int)$order['id'] ?>">Открыть</a> |
                    <a href="/?action=edit&id=<?= (int)$order['id'] ?>">Изменить</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
