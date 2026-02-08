<?php
declare(strict_types=1);

$statuses = statusOptions();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Заказ #<?= (int)$order['id'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .meta { display: grid; gap: 8px; max-width: 720px; }
        .status { padding: 2px 6px; border-radius: 6px; background: #eef; }
        form { margin-top: 16px; display: flex; gap: 8px; align-items: center; }
    </style>
</head>
<body>
    <h1>Заказ #<?= (int)$order['id'] ?></h1>
    <div class="meta">
        <div><strong>Клиент:</strong> <?= htmlspecialchars($order['client_name']) ?></div>
        <div><strong>Телефон:</strong> <?= htmlspecialchars($order['client_phone']) ?></div>
        <div><strong>Связь:</strong> <?= htmlspecialchars($order['contact_pref']) ?> / <?= htmlspecialchars($order['contact_time']) ?></div>
        <div><strong>Локация:</strong> <?= htmlspecialchars($order['location']) ?></div>
        <div><strong>Объект:</strong> <?= htmlspecialchars($order['object_type']) ?> / <?= htmlspecialchars($order['object_state']) ?></div>
        <div><strong>Категории:</strong> <?= htmlspecialchars($order['categories']) ?></div>
        <div><strong>Источник:</strong> <?= htmlspecialchars($order['source']) ?></div>
        <div><strong>Бриф:</strong> <?= nl2br(htmlspecialchars($order['brief'])) ?></div>
        <div><strong>Статус:</strong> <span class="status"><?= htmlspecialchars($statuses[$order['status']] ?? $order['status']) ?></span></div>
        <div><strong>Создан:</strong> <?= htmlspecialchars($order['created_at']) ?></div>
        <div><strong>Обновлён:</strong> <?= htmlspecialchars($order['updated_at']) ?></div>
    </div>
    <form method="post" action="/?action=update-status&id=<?= (int)$order['id'] ?>">
        <label>Сменить статус:</label>
        <select name="status">
            <?php foreach ($statuses as $key => $label): ?>
                <option value="<?= htmlspecialchars($key) ?>" <?= $key === $order['status'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Обновить</button>
    </form>
    <p>
        <a href="/?action=edit&id=<?= (int)$order['id'] ?>">Изменить</a> |
        <a href="/?action=list">← Назад к списку</a>
    </p>
</body>
</html>
