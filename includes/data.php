<?php
function database_available(): bool {
    static $available = null;
    if ($available !== null) {
        return $available;
    }

    try {
        db();
        $available = true;
    } catch (Throwable $e) {
        $available = false;
    }

    return $available;
}

function query_all(string $sql, array $params = []): array {
    if (!database_available()) {
        return [];
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function query_one(string $sql, array $params = []): ?array {
    $rows = query_all($sql, $params);
    return $rows[0] ?? null;
}

function query_execute(string $sql, array $params = []): bool {
    if (!database_available()) {
        return false;
    }

    $stmt = db()->prepare($sql);
    return $stmt->execute($params);
}

function init_data(): void {
    if (!isset($_SESSION['data'])) {
        $_SESSION['data'] = [
            'stocks' => [
                [
                    'id' => 'stock1',
                    'userId' => 'farmer1',
                    'variety' => 'Dinorado',
                    'quantity' => 500,
                    'unit' => 'kg',
                    'unitPrice' => 18,
                    'source' => 'local',
                    'countryOfOrigin' => 'Philippines',
                    'status' => 'available',
                    'createdAt' => '2024-07-15T10:00:00Z',
                    'updatedAt' => '2024-07-20T14:30:00Z',
                    'supplierName' => "Maria's Farm",
                    'description' => 'Premium quality local Dinorado rice, fresh harvest',
                ],
                [
                    'id' => 'stock2',
                    'userId' => 'farmer1',
                    'variety' => 'Sinandomeng',
                    'quantity' => 250,
                    'unit' => 'sack',
                    'unitPrice' => 22,
                    'source' => 'local',
                    'countryOfOrigin' => 'Philippines',
                    'status' => 'available',
                    'createdAt' => '2024-07-10T09:15:00Z',
                    'updatedAt' => '2024-07-20T10:00:00Z',
                    'supplierName' => 'Luzon Rice Co.',
                    'description' => 'Certified local Sinandomeng rice',
                ],
                [
                    'id' => 'stock3',
                    'userId' => 'farmer1',
                    'variety' => 'Jasmine',
                    'quantity' => 100,
                    'unit' => 'ton',
                    'unitPrice' => 25,
                    'source' => 'local',
                    'countryOfOrigin' => 'Philippines',
                    'status' => 'low_stock',
                    'createdAt' => '2024-07-05T08:30:00Z',
                    'updatedAt' => '2024-07-20T11:45:00Z',
                    'supplierName' => 'Delta Farms',
                    'description' => 'Local jasmine rice, premium grade',
                ],
                [
                    'id' => 'stock4',
                    'userId' => 'importer1',
                    'variety' => 'Jasmine',
                    'quantity' => 300,
                    'unit' => 'ton',
                    'unitPrice' => 28,
                    'source' => 'imported',
                    'countryOfOrigin' => 'Thailand',
                    'status' => 'available',
                    'createdAt' => '2024-07-18T07:00:00Z',
                    'updatedAt' => '2024-07-20T15:20:00Z',
                    'supplierName' => 'Global Rice Ltd',
                    'description' => 'Thai jasmine rice, Grade A quality',
                ],
                [
                    'id' => 'stock5',
                    'userId' => 'importer1',
                    'variety' => 'Basmati',
                    'quantity' => 150,
                    'unit' => 'ton',
                    'unitPrice' => 35,
                    'source' => 'imported',
                    'countryOfOrigin' => 'India',
                    'status' => 'available',
                    'createdAt' => '2024-07-14T06:45:00Z',
                    'updatedAt' => '2024-07-20T13:00:00Z',
                    'supplierName' => 'Premium Imports',
                    'description' => 'Indian Basmati rice, authentic aroma',
                ],
                [
                    'id' => 'stock6',
                    'userId' => 'importer1',
                    'variety' => 'Carnaroli',
                    'quantity' => 50,
                    'unit' => 'ton',
                    'unitPrice' => 45,
                    'source' => 'imported',
                    'countryOfOrigin' => 'Italy',
                    'status' => 'available',
                    'createdAt' => '2024-07-12T05:30:00Z',
                    'updatedAt' => '2024-07-20T09:00:00Z',
                    'supplierName' => 'Italian Grains',
                    'description' => 'Italian Carnaroli rice for risotto',
                ],
                [
                    'id' => 'stock7',
                    'userId' => 'importer1',
                    'variety' => 'Arborio',
                    'quantity' => 75,
                    'unit' => 'ton',
                    'unitPrice' => 42,
                    'source' => 'imported',
                    'countryOfOrigin' => 'Italy',
                    'status' => 'available',
                    'createdAt' => '2024-07-11T04:15:00Z',
                    'updatedAt' => '2024-07-20T12:30:00Z',
                    'supplierName' => 'Mediterranean Trade',
                    'description' => 'Italian Arborio rice, excellent cooking properties',
                ],
                [
                    'id' => 'stock8',
                    'userId' => 'supplier1',
                    'variety' => 'Sinandomeng',
                    'quantity' => 400,
                    'unit' => 'sack',
                    'unitPrice' => 23,
                    'source' => 'local',
                    'countryOfOrigin' => 'Philippines',
                    'status' => 'available',
                    'createdAt' => '2024-07-16T11:00:00Z',
                    'updatedAt' => '2024-07-20T14:00:00Z',
                    'supplierName' => 'Santos Rice Trading',
                    'description' => 'Premium Sinandomeng from trusted supplier',
                ],
            ],
            'requests' => [
                [
                    'id' => 'req1',
                    'stockId' => 'stock1',
                    'requesterId' => 'supplier1',
                    'supplierId' => 'farmer1',
                    'variety' => 'Dinorado',
                    'quantityRequested' => 100,
                    'unit' => 'kg',
                    'notes' => 'Need for wholesale distribution',
                    'status' => 'pending',
                    'createdAt' => '2024-07-19T10:30:00Z',
                    'updatedAt' => '2024-07-20T10:30:00Z',
                    'requesterName' => 'Juan Santos',
                    'supplierName' => "Maria's Farm",
                ],
                [
                    'id' => 'req2',
                    'stockId' => 'stock4',
                    'requesterId' => 'supplier1',
                    'supplierId' => 'importer1',
                    'variety' => 'Jasmine',
                    'quantityRequested' => 50,
                    'unit' => 'ton',
                    'notes' => 'Export quality, wholesale order',
                    'status' => 'accepted',
                    'createdAt' => '2024-07-18T09:00:00Z',
                    'updatedAt' => '2024-07-19T14:20:00Z',
                    'requesterName' => 'Juan Santos',
                    'supplierName' => 'Global Rice Ltd',
                ],
            ],
            'documents' => [
                [
                    'id' => 'doc1',
                    'userId' => 'farmer1',
                    'documentType' => 'business_registration',
                    'fileName' => 'business_cert_2024.pdf',
                    'fileUrl' => '/docs/business_cert.pdf',
                    'status' => 'verified',
                    'ocrData' => [
                        'businessName' => "Maria's Rice Farm",
                        'permitNumber' => 'BR-2024-001',
                        'expiryDate' => '2025-12-31',
                    ],
                    'uploadedAt' => '2024-07-10T08:00:00Z',
                ],
                [
                    'id' => 'doc2',
                    'userId' => 'importer1',
                    'documentType' => 'permit',
                    'fileName' => 'import_permit.pdf',
                    'fileUrl' => '/docs/import_permit.pdf',
                    'status' => 'pending',
                    'ocrData' => [
                        'permitNumber' => 'IMP-2024-123',
                        'expiryDate' => '2024-12-31',
                    ],
                    'uploadedAt' => '2024-07-15T10:00:00Z',
                ],
            ],
            'notifications' => [
                [
                    'id' => 'notif1',
                    'userId' => 'supplier1',
                    'type' => 'stock_match',
                    'title' => 'New Stock Match Found',
                    'message' => 'Thai Jasmine rice at ₱28/kg matches your criteria',
                    'read' => false,
                    'createdAt' => '2024-07-20T15:00:00Z',
                    'relatedId' => 'stock4',
                ],
                [
                    'id' => 'notif2',
                    'userId' => 'farmer1',
                    'type' => 'request_status',
                    'title' => 'Procurement Request Accepted',
                    'message' => 'Your request for 100 kg Dinorado has been accepted',
                    'read' => true,
                    'createdAt' => '2024-07-19T12:00:00Z',
                    'relatedId' => 'req1',
                ],
            ],
            'users' => [
                'supplier1' => [
                    'id' => 'supplier1',
                    'email' => 'supplier@example.com',
                    'name' => 'Juan Santos',
                    'role' => 'supplier',
                    'company' => 'Santos Rice Trading',
                    'phone' => '+63-2-1234-5678',
                    'location' => 'Manila, Philippines',
                    'verified' => true,
                ],
                'farmer1' => [
                    'id' => 'farmer1',
                    'email' => 'farmer@example.com',
                    'name' => "Maria's Farm",
                    'role' => 'farmer',
                    'company' => "Maria's Rice Farm",
                    'phone' => '+63-917-123-4567',
                    'location' => 'Nueva Ecija, Philippines',
                    'verified' => true,
                ],
                'importer1' => [
                    'id' => 'importer1',
                    'email' => 'importer@example.com',
                    'name' => 'Global Rice Ltd',
                    'role' => 'importer',
                    'company' => 'Global Rice Imports',
                    'phone' => '+63-2-9876-5432',
                    'location' => 'Quezon City, Philippines',
                    'verified' => true,
                ],
                'admin1' => [
                    'id' => 'admin1',
                    'email' => 'admin@example.com',
                    'name' => 'Admin User',
                    'role' => 'admin',
                    'company' => '',
                    'verified' => true,
                ],
            ],
        ];
    }
}

function get_filter_value(string $key, $default = null) {
    return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
}

function get_stocks(): array {
    if (database_available()) {
        return query_all('SELECT * FROM stocks ORDER BY createdAt DESC');
    }

    init_data();
    return $_SESSION['data']['stocks'];
}

function get_stock_by_id(string $id): ?array {
    if (database_available()) {
        return query_one('SELECT * FROM stocks WHERE id = ?', [$id]);
    }

    foreach (get_stocks() as $stock) {
        if ($stock['id'] === $id) {
            return $stock;
        }
    }
    return null;
}

function get_user_by_id(string $userId): ?array {
    if (database_available()) {
        return query_one('SELECT * FROM users WHERE id = ?', [$userId]);
    }

    init_data();
    return $_SESSION['data']['users'][$userId] ?? null;
}

function get_user_stocks(string $userId): array {
    if (database_available()) {
        return query_all('SELECT * FROM stocks WHERE userId = ? ORDER BY createdAt DESC', [$userId]);
    }

    return array_values(array_filter(get_stocks(), fn($stock) => $stock['userId'] === $userId));
}

function create_stock(array $data): array {
    $stock = array_merge($data, [
        'id' => 'stock_' . time(),
        'createdAt' => date('Y-m-d H:i:s'),
        'updatedAt' => date('Y-m-d H:i:s'),
    ]);

    if (database_available()) {
        query_execute(
            'INSERT INTO stocks (id, userId, variety, quantity, unit, unitPrice, source, countryOfOrigin, status, createdAt, updatedAt, supplierName, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $stock['id'],
                $stock['userId'],
                $stock['variety'],
                $stock['quantity'],
                $stock['unit'],
                $stock['unitPrice'],
                $stock['source'],
                $stock['countryOfOrigin'],
                $stock['status'],
                $stock['createdAt'],
                $stock['updatedAt'],
                $stock['supplierName'],
                $stock['description'] ?? '',
            ]
        );
    } else {
        init_data();
        $_SESSION['data']['stocks'][] = $stock;
    }

    return $stock;
}

function get_requests(): array {
    if (database_available()) {
        return query_all('SELECT * FROM requests ORDER BY createdAt DESC');
    }

    init_data();
    return $_SESSION['data']['requests'];
}

function get_user_requests(string $userId, string $type = 'received'): array {
    if (database_available()) {
        if ($type === 'sent') {
            return query_all('SELECT * FROM requests WHERE requesterId = ? ORDER BY createdAt DESC', [$userId]);
        }
        return query_all('SELECT * FROM requests WHERE supplierId = ? ORDER BY createdAt DESC', [$userId]);
    }

    return array_values(array_filter(get_requests(), fn($request) => $type === 'sent' ? $request['requesterId'] === $userId : $request['supplierId'] === $userId));
}

function create_request(array $data): array {
    $request = array_merge($data, [
        'id' => 'req_' . time(),
        'createdAt' => date('Y-m-d H:i:s'),
        'updatedAt' => date('Y-m-d H:i:s'),
    ]);

    if (database_available()) {
        query_execute(
            'INSERT INTO requests (id, stockId, requesterId, supplierId, variety, quantityRequested, unit, notes, status, createdAt, updatedAt, requesterName, supplierName) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $request['id'],
                $request['stockId'],
                $request['requesterId'],
                $request['supplierId'],
                $request['variety'],
                $request['quantityRequested'],
                $request['unit'],
                $request['notes'] ?? '',
                $request['status'],
                $request['createdAt'],
                $request['updatedAt'],
                $request['requesterName'],
                $request['supplierName'],
            ]
        );
    } else {
        init_data();
        $_SESSION['data']['requests'][] = $request;
    }

    return $request;
}

function update_request_status(string $id, string $status): ?array {
    if (database_available()) {
        query_execute('UPDATE requests SET status = ?, updatedAt = ? WHERE id = ?', [
            $status,
            date('Y-m-d H:i:s'),
            $id,
        ]);
        return get_request_by_id($id);
    }

    init_data();
    foreach ($_SESSION['data']['requests'] as &$request) {
        if ($request['id'] === $id) {
            $request['status'] = $status;
            $request['updatedAt'] = date('c');
            return $request;
        }
    }
    return null;
}

function get_documents(string $userId): array {
    if (database_available()) {
        return query_all('SELECT * FROM documents WHERE userId = ? ORDER BY uploadedAt DESC', [$userId]);
    }

    init_data();
    return array_values(array_filter($_SESSION['data']['documents'], fn($doc) => $doc['userId'] === $userId));
}

function upload_document(array $data): array {
    $document = array_merge($data, [
        'id' => 'doc_' . time(),
        'uploadedAt' => date('Y-m-d H:i:s'),
    ]);

    if (database_available()) {
        query_execute(
            'INSERT INTO documents (id, userId, documentType, fileName, fileUrl, status, businessName, permitNumber, expiryDate, uploadedAt) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $document['id'],
                $document['userId'],
                $document['documentType'],
                $document['fileName'],
                $document['fileUrl'],
                $document['status'],
                $document['ocrData']['businessName'] ?? $document['businessName'] ?? null,
                $document['ocrData']['permitNumber'] ?? $document['permitNumber'] ?? null,
                $document['ocrData']['expiryDate'] ?? $document['expiryDate'] ?? null,
                $document['uploadedAt'],
            ]
        );
    } else {
        init_data();
        $_SESSION['data']['documents'][] = $document;
    }

    return $document;
}

function get_notifications(string $userId): array {
    if (database_available()) {
        return query_all('SELECT * FROM notifications WHERE userId = ? ORDER BY createdAt DESC', [$userId]);
    }

    init_data();
    return array_values(array_filter($_SESSION['data']['notifications'], fn($note) => $note['userId'] === $userId));
}

function mark_notification_as_read(string $notificationId): void {
    if (database_available()) {
        query_execute('UPDATE notifications SET `read` = 1 WHERE id = ?', [$notificationId]);
        return;
    }

    init_data();
    foreach ($_SESSION['data']['notifications'] as &$notification) {
        if ($notification['id'] === $notificationId) {
            $notification['read'] = true;
            return;
        }
    }
}

function get_pending_users(): array {
    if (database_available()) {
        return query_all('SELECT * FROM users WHERE verified = 0 ORDER BY email ASC');
    }

    init_data();
    return array_values(array_filter($_SESSION['data']['users'], fn($user) => !$user['verified']));
}

function approve_pending_user(string $userId): void {
    if (database_available()) {
        query_execute('UPDATE users SET verified = 1 WHERE id = ?', [$userId]);
        return;
    }

    init_data();
    if (isset($_SESSION['data']['users'][$userId])) {
        $_SESSION['data']['users'][$userId]['verified'] = true;
    }
}

function get_user_by_email(string $email): ?array {
    if (database_available()) {
        return query_one('SELECT * FROM users WHERE email = ?', [$email]);
    }

    init_data();
    foreach ($_SESSION['data']['users'] as $user) {
        if (strcasecmp($user['email'], $email) === 0) {
            return $user;
        }
    }
    return null;
}

function add_pending_user(array $user): void {
    if (database_available()) {
        query_execute(
            'INSERT INTO users (id, email, name, role, company, phone, location, verified) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $user['id'],
                $user['email'],
                $user['name'],
                $user['role'],
                $user['company'],
                $user['phone'],
                $user['location'],
                $user['verified'] ? 1 : 0,
            ]
        );
        return;
    }

    init_data();
    $_SESSION['data']['users'][$user['id']] = $user;
}

function get_pending_documents(): array {
    if (database_available()) {
        return query_all('SELECT * FROM documents WHERE status = ? ORDER BY uploadedAt DESC', ['pending']);
    }

    init_data();
    return array_values(array_filter($_SESSION['data']['documents'] ?? [], fn($doc) => $doc['status'] === 'pending'));
}

function get_request_by_id(string $id): ?array {
    if (database_available()) {
        return query_one('SELECT * FROM requests WHERE id = ?', [$id]);
    }

    foreach (get_requests() as $request) {
        if ($request['id'] === $id) {
            return $request;
        }
    }
    return null;
}

function get_warehouses(): array {
    return ['Philippines', 'Thailand', 'India', 'Italy'];
}

function get_varieties(): array {
    return ['Dinorado', 'Sinandomeng', 'Jasmine', 'Basmati', 'Arborio', 'Carnaroli'];
}
