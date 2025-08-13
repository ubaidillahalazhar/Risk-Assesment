<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "risk_assessment";

$riskId = $_GET['risk_id'] ?? '';
if (empty($riskId)) {
    echo json_encode(["error" => "Missing risk_id"]);
    exit;
}

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed"]);
    exit;
}

$sql = "SELECT * FROM risk_data WHERE risk_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["error" => "Failed to prepare statement"]);
    exit;
}

$stmt->bind_param("s", $riskId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Data not found"]);
}

$stmt->close();
$conn->close();
?>
