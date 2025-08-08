<?php
include('../connect.php');
date_default_timezone_set('Asia/Kathmandu');

$recommendation = null;
$message = null;

if (isset($_POST['btn_recommend'])) {
    $fromdate = $_POST['fromdate'];
    $todate = $_POST['todate'];
    $adultno = $_POST['adultno'];
    $kidno = $_POST['kidno'];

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
    } else {
        $message = "❌ No available rooms found for the selected date range.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Recommendation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">🔍 Room Recommendation System</h4>
                </div>

                <div class="card-body">

                    <?php if ($recommendation): ?>
                        <div class="alert alert-success">
                            <h5 class="fw-bold mb-1">✅ Recommended Room:</h5>
                            <p>
                                <strong><?= $recommendation['roomname'] ?></strong> 
                                (Floor: <?= $recommendation['floorno'] ?>, Color: <?= $recommendation['color'] ?>)<br>
                                💰 Estimated Price for <?= $diff_days ?> night(s): 
                                <strong>Rs. <?= number_format($recommendation['price']) ?></strong>
                            </p>
                        </div>
                    <?php elseif ($message): ?>
                        <div class="alert alert-danger"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST" class="row g-3">
                        <div class="col-md-6">
                            <label for="fromdate" class="form-label">From Date</label>
                            <input type="date" class="form-control" name="fromdate" required>
                        </div>

                        <div class="col-md-6">
                            <label for="todate" class="form-label">To Date</label>
                            <input type="date" class="form-control" name="todate" required>
                        </div>

                        <div class="col-md-6">
                            <label for="adultno" class="form-label">Number of Adults</label>
                            <input type="number" class="form-control" name="adultno" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label for="kidno" class="form-label">Number of Kids</label>
                            <input type="number" class="form-control" name="kidno" min="0" required>
                        </div>

                        <div class="col-12">
                            <button type="submit" name="btn_recommend" class="btn btn-success w-100">
                                🔍 Recommend Room
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Room Recommendation Card -->
         <div class="row">
            <div class="col-md-12">
                <div class="card p-4">
                    <h5 class="mb-3">Check Room Availability</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="fromdate" class="form-label">From Date</label>
                            <input type="date" id="fromdate" class="form-control" value="<?= $current_date ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="todate" class="form-label">To Date</label>
                            <input type="date" id="todate" class="form-control" value="<?= $current_date ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label for="adultno" class="form-label">No. of Adults</label>
                            <input type="number" id="adultno" class="form-control" placeholder="Adults" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label for="kidno" class="form-label">No. of Kids</label>
                            <input type="number" id="kidno" class="form-control" placeholder="Kids" min="0" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button onclick="getRecommendation()" class="btn btn-primary w-100">Check</button>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p id="result" class="alert" style="display: none;"></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- JS Script for Fetch API -->
<script>
    function getRecommendation() {
        const fromdate = document.getElementById("fromdate").value;
        const todate = document.getElementById("todate").value;
        const adultno = document.getElementById("adultno").value;
        const kidno = document.getElementById("kidno").value;

        fetch("http://localhost/hotel/hotel/mintu/api/recommend-room.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                fromdate: fromdate,
                todate: todate,
                adultno: adultno,
                kidno: kidno
            })
        })
        .then(res => res.json())
        .then(response => {
            const resultBox = document.getElementById("result");
            resultBox.style.display = "block";

            if (response.status === "success") {
                const room = response.recommended_room;
                resultBox.className = "alert alert-success";
                resultBox.innerText = `✅ Room Found: ${room.roomname} (Floor: ${room.floorno}, Color: ${room.color})\n💰 Price for ${response.nights} night(s): Rs. ${room.price}`;
            } else {
                resultBox.className = "alert alert-danger";
                resultBox.innerText = response.message;
            }
        })
        .catch(err => {
            const resultBox = document.getElementById("result");
            resultBox.style.display = "block";
            resultBox.className = "alert alert-warning";
            resultBox.innerText = "⚠️ Failed to fetch recommendation. Please try again.";
        });
    }
</script> 

</body>
</html>
