<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["status" => "error", "message" => "Only POST requests allowed"]);
    exit;
}

include('../connect.php');
date_default_timezone_set('Asia/Kathmandu');

// Get the raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
if (!isset($data['fromdate'], $data['todate'], $data['adultno'], $data['kidno'])) {
    echo json_encode(["status" => "error", "message" => "Missing input values"]);
    exit;
}

$fromdate = $data['fromdate'];
$todate = $data['todate'];
$adultno = (int)$data['adultno'];
$kidno = (int)$data['kidno'];

$earlier = new DateTime($fromdate);
$later = new DateTime($todate);
$diff_days = $later->diff($earlier)->format("%a");

$rooms_sql = "SELECT * FROM tbl_rooms";
$rooms_result = mysqli_query($conn, $rooms_sql);
$recommendations = [];

while ($room = mysqli_fetch_assoc($rooms_result)) {
    $room_id = $room['id'];
    $check_sql = "SELECT * FROM tbl_booking WHERE roomname = '$room_id' AND (fromdate < '$todate' AND todate > '$fromdate')";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) == 0) {
        $adult_price = $room['peradultprice'] * $adultno;
        $kid_price = $room['perkidprice'] * $kidno;
        $total_price = ($adult_price + $kid_price) * $diff_days;

        $recommendations[] = [
            'roomname' => $room['roomname'],
            'floorno' => $room['floorno'],
            'color' => $room['color'],
            'price' => $total_price
        ];
    }
}

if (count($recommendations) > 0) {
    usort($recommendations, fn($a, $b) => $a['price'] - $b['price']);
    $recommendation = $recommendations[0];

    echo json_encode([
        "status" => "success",
        "recommended_room" => $recommendation,
        "nights" => $diff_days,
        "message" => "Room recommended successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "❌ No available rooms found for the selected date range."
    ]);
}
?>
