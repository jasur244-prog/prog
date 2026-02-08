<?php
declare(strict_types=1);

function loadConfig(string $path): array
{
    $defaults = [
        'DB_HOST' => '127.0.0.1',
        'DB_PORT' => '3306',
        'DB_NAME' => 'zena',
        'DB_USER' => 'root',
        'DB_PASS' => '',
    ];
    if (!file_exists($path)) {
        return $defaults;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) {
            continue;
        }
        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $defaults[trim($key)] = trim($value);
    }
    return $defaults;
}

function collectOrderPayload(array $input): array
{
    return [
        'client_name' => trim((string)($input['client_name'] ?? '')),
        'client_phone' => trim((string)($input['client_phone'] ?? '')),
        'contact_pref' => trim((string)($input['contact_pref'] ?? '')),
        'contact_time' => trim((string)($input['contact_time'] ?? '')),
        'location' => trim((string)($input['location'] ?? '')),
        'object_type' => trim((string)($input['object_type'] ?? '')),
        'object_state' => trim((string)($input['object_state'] ?? '')),
        'categories' => trim((string)($input['categories'] ?? '')),
        'source' => trim((string)($input['source'] ?? '')),
        'brief' => trim((string)($input['brief'] ?? '')),
        'status' => trim((string)($input['status'] ?? 'SALES_WAIT_ACCEPT')),
    ];
}

function defaultOrderForm(): array
{
    return [
        'client_name' => '',
        'client_phone' => '',
        'contact_pref' => 'call',
        'contact_time' => '',
        'location' => '',
        'object_type' => 'residential',
        'object_state' => 'unknown',
        'categories' => '',
        'source' => '',
        'brief' => '',
        'status' => 'SALES_WAIT_ACCEPT',
    ];
}

function statusOptions(): array
{
    return [
        'SALES_WAIT_ACCEPT' => 'Ожидает приёмки (Продажа)',
        'SALES_WAIT_CONTACT' => 'Связаться с клиентом',
        'SALES_COLLECT' => 'Сбор информации',
        'SALES_TZ' => 'Подготовка ТЗ',
        'SALES_TZ_REWORK' => 'Доработка ТЗ (Продажа)',
        'DESIGN_WAIT_ACCEPT' => 'Приёмка (Дизайн)',
        'DESIGN_WORK' => 'Дизайн — работа',
        'DESIGN_REWORK_SALES' => 'Доработка ТЗ (Дизайн→Продажа)',
        'TECH_WAIT_ACCEPT' => 'Приёмка (Технолог)',
        'TECH_PREP' => 'Техподготовка',
        'TECH_REWORK_DESIGN' => 'Доработка (Технолог→Дизайн)',
        'BRAND_WAIT_APPROVE' => 'Согласование (Бренд)',
        'BRAND_REWORK_TECH' => 'Доработка (Бренд→Технолог)',
        'BRAND_REWORK_DESIGN' => 'Доработка (Бренд→Дизайн)',
        'BRAND_APPROVED' => 'Согласовано (Бренд)',
        'CLOSED' => 'Закрыт',
    ];
}
