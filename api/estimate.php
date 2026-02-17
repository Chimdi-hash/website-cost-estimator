<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON input
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        // Fallback to POST if not JSON
        $data = $_POST;
    }

    $project_type = $data['project_type'] ?? '';
    $pages = $data['pages'] ?? 0;
    $features = $data['features'] ?? [];
    $design_level = $data['design_level'] ?? '';
    $estimated_cost = $data['estimated_cost'] ?? 0;

    if (is_array($features)) {
        $features_str = implode(', ', $features);
    } else {
        $features_str = $features;
    }

    if ($project_type && $estimated_cost) {
        try {
            $stmt = $pdo->prepare("INSERT INTO estimations (project_type, features, estimated_cost) VALUES (?, ?, ?)");
            $stmt->execute([$project_type, $features_str, $estimated_cost]);
            echo json_encode(['success' => true, 'message' => 'Estimate saved successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>