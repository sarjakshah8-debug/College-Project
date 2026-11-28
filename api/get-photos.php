
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

require_once __DIR__ . '/../config/database.php';

try {

    $database = new Database();
    $conn = $database->connect();

    $stmt = $conn->prepare("
        SELECT
            p.id,
            p.photo_path,
            p.uploaded_at
        FROM photos p
        INNER JOIN consents c
            ON c.visitor_id = p.visitor_id
        WHERE p.status = 'approved'
          AND c.consent_given = 1
          AND c.revoked_at IS NULL
        ORDER BY p.uploaded_at ASC
    ");

    $stmt->execute();

    $photos = [];

    while ($photo = $stmt->fetch(PDO::FETCH_ASSOC)) {

        // Validate uploaded photo path
        if (!preg_match(
            '#^uploads/photos/[a-f0-9]{32}\.(jpg|png|webp)$#i',
            $photo['photo_path']
        )) {
            continue;
        }

        // Check whether the image exists
        $fileOnDisk = dirname(__DIR__) . '/' . $photo['photo_path'];

        if (!is_file($fileOnDisk)) {
            continue;
        }

        $photos[] = [
            'id' => (int) $photo['id'],
            'photo_path' => $photo['photo_path'],
            'uploaded_at' => $photo['uploaded_at']
        ];
    }

    echo json_encode([
        'success' => true,
        'photos' => $photos
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load photos.'
    ]);
}
