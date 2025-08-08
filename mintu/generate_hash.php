<?php
$plain = 'mints'; // <-- Replace with your desired password
$passw = hash('sha256', $plain);
$salt = '2123293dsj2hu2nikhiljdsd';
$final = hash('sha256', $salt . $passw);
echo $final;
?>