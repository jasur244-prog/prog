<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$action = $_GET['action'] ?? 'list';
$repo = new OrderRepository($db);

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $payload = collectOrderPayload($_POST);
            $repo->create($payload);
            header('Location: /?action=list');
            exit;
        }
        $order = defaultOrderForm();
        $title = 'Создать заказ';
        require __DIR__ . '/../src/views/form.php';
        break;
    case 'edit':
        $id = (int)($_GET['id'] ?? 0);
        $order = $repo->getById($id);
        if (!$order) {
            http_response_code(404);
            echo 'Заказ не найден';
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $payload = collectOrderPayload($_POST);
            $repo->update($id, $payload);
            header('Location: /?action=view&id=' . $id);
            exit;
        }
        $title = 'Редактировать заказ';
        require __DIR__ . '/../src/views/form.php';
        break;
    case 'view':
        $id = (int)($_GET['id'] ?? 0);
        $order = $repo->getById($id);
        if (!$order) {
            http_response_code(404);
            echo 'Заказ не найден';
            exit;
        }
        require __DIR__ . '/../src/views/view.php';
        break;
    case 'update-status':
        $id = (int)($_GET['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($id > 0 && $status !== '') {
            $repo->updateStatus($id, $status);
        }
        header('Location: /?action=view&id=' . $id);
        exit;
    case 'list':
    default:
        $filters = [
            'status' => $_GET['status'] ?? null,
            'search' => $_GET['search'] ?? null,
        ];
        $orders = $repo->list($filters);
        require __DIR__ . '/../src/views/list.php';
        break;
}
