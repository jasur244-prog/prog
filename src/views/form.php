<?php
declare(strict_types=1);

$statuses = statusOptions();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        form { max-width: 720px; display: grid; gap: 12px; }
        label { font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($title) ?></h1>
    <form method="post">
        <div>
            <label>Имя клиента</label>
            <input name="client_name" value="<?= htmlspecialchars($order['client_name']) ?>" required>
        </div>
        <div>
            <label>Телефон</label>
            <input name="client_phone" value="<?= htmlspecialchars($order['client_phone']) ?>" required>
        </div>
        <div>
            <label>Канал связи</label>
            <select name="contact_pref">
                <?php foreach (['call' => 'Звонок', 'telegram' => 'Telegram', 'whatsapp' => 'WhatsApp'] as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $key === $order['contact_pref'] ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Удобное время</label>
            <input name="contact_time" value="<?= htmlspecialchars($order['contact_time']) ?>">
        </div>
        <div>
            <label>Локация</label>
            <input name="location" value="<?= htmlspecialchars($order['location']) ?>">
        </div>
        <div>
            <label>Тип объекта</label>
            <select name="object_type">
                <?php foreach (['residential' => 'Жилой', 'commercial' => 'Коммерческий'] as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $key === $order['object_type'] ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Состояние объекта</label>
            <select name="object_state">
                <?php foreach (['rough' => 'Черновая', 'finishing' => 'Чистовая', 'finish_2w' => 'Заканчивается', 'measure' => 'Готов к замерам', 'install' => 'Готов к установке', 'unknown' => 'Пока не известно'] as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $key === $order['object_state'] ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Категории</label>
            <input name="categories" value="<?= htmlspecialchars($order['categories']) ?>" placeholder="Например: Кухня, Ванная">
        </div>
        <div>
            <label>Источник</label>
            <input name="source" value="<?= htmlspecialchars($order['source']) ?>">
        </div>
        <div>
            <label>Бриф</label>
            <textarea name="brief" rows="5"><?= htmlspecialchars($order['brief']) ?></textarea>
        </div>
        <div>
            <label>Статус</label>
            <select name="status">
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?= htmlspecialchars($key) ?>" <?= $key === $order['status'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit">Сохранить</button>
    </form>
    <p><a href="/?action=list">← Назад к списку</a></p>
</body>
</html>
