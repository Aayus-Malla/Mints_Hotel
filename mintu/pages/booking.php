<?php
date_default_timezone_set('Asia/Kathmandu');
$current_date = date('Y-m-d');
include('../connect.php');
if(isset($_POST["btn_save"])){



extract($_POST);
$roomname=explode(',',$_POST['roomname']);

$tax=explode(',',$_POST['tax']);

?>

<a href="recommend_room.php" target="_blank">🔍 Get Room Recommendation</a>



<?php $earlier = new DateTime($_POST['fromdate']);
$later = new DateTime($_POST['todate']);

$diff = $later->diff($earlier)->format("%a");
    
    $totalamount = 0.0;
$totalamountperday = $_POST['kidno'] * $roomname[2] + $_POST['adultno'] * $roomname[1]   ;echo "<br>"; /*}*/ $totalamount = $totalamountperday * $diff;

   $taxamount = 0.0;
   $num = $totalamount * $tax[1];
   $deno = 100;
   $total1 = $num / $deno;
   $taxamount = $totalamount + $total1;
} 

$paid = 0;

   // --- Algorithm Used - Room Booking Algorithm which checks the same date and it is linear-search algorithm --- 
   // --- Room availability check ---
    $room_id = $roomname[0];   
    $fromdate = $_POST['fromdate'];
    $todate = $_POST['todate'];

    $check_sql = "SELECT * FROM tbl_booking WHERE roomname = ? AND (fromdate < ? AND todate > ?)";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("iss", $room_id, $todate, $fromdate);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Room is not available for the selected dates.');window.location='../add_booking.php';</script>";
        exit();
    }
   // --- Finish algorithm ---

   $sql = "INSERT INTO `tbl_booking`(`name`, `roomname`, `kidno`, `adultno`, `fromdate`, `todate`, `taxamount`, `totalamount`, `paid`, `created_date` ) VALUES ('$name', '$roomname[0]', '$kidno', '$adultno', '$fromdate', '$todate', '$taxamount', '$totalamount', '$paid', CURDATE())";
 
 if ($conn->query($sql) === TRUE) {
      $_SESSION['success']=' Record Successfully Added';
     ?>
<script type="text/javascript">
window.location="../view_booking.php";
</script>
<?php
} else {
     echo "Error: " . $conn->error; // <-- Add this line
      $_SESSION['error']='Something Went Wrong';
?>
<script type="text/javascript">
window.location="../view_booking.php";
</script>
<?php } ?>



