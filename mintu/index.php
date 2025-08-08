<!DOCTYPE html>
<html lang="en">
<?php require_once('check_login.php'); ?>
<?php include('head.php'); ?>
<?php include 'connect.php'; ?>
<?php include('header.php'); ?>
<?php include('sidebar.php'); ?>

<?php 
date_default_timezone_set('Asia/Kathmandu');
$current_date = date('Y-m-d');
?>

<!-- Main wrapper -->
<div id="main-wrapper">
    <!-- Page wrapper -->
    <div class="page-wrapper">
        <!-- Bread crumb -->
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-primary">DashBoard</h3>
            </div>
            <div class="col-md-7 align-self-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                    <li class="breadcrumb-item active">DashBoard</li>
                </ol>
            </div>
        </div>
        <!-- End Bread crumb -->

        <!-- Container fluid -->
        <div class="container-fluid">
            <!-- Start Page Content -->
            <div class="row">
                <!-- Total Rooms -->
                <div class="col-md-3">
                    <div class="card p-30">
                        <div class="media">
                            <div class="media-left meida media-middle">
                                <span><i class="fa fa-address-card f-s-40 color-primary"></i></span>
                            </div>
                            <div class="media-body media-text-right">
                                <?php 
                                $sql = "SELECT COUNT(*) FROM `tbl_rooms`";
                                $res = $conn->query($sql);
                                $row = mysqli_fetch_array($res);
                                ?> 
                                <h2 class="color-black"><?php echo $row[0]; ?></h2>
                                <p class="m-b-0">Total Rooms</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Customers -->
                <div class="col-md-3">
                    <div class="card p-30">
                        <div class="media">
                            <div class="media-left meida media-middle">
                                <span><i class="fa fa-users f-s-40 color-success"></i></span>
                            </div>
                            <div class="media-body media-text-right">
                                <?php 
                                $sql = "SELECT COUNT(*) FROM `tbl_customer`";
                                $res = $conn->query($sql);
                                $row = mysqli_fetch_array($res);
                                ?> 
                                <h2 class="color-black"><?php echo $row[0]; ?></h2>
                                <p class="m-b-0">Total Customers</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Bookings -->
                <div class="col-md-3">
                    <div class="card p-30">
                        <div class="media">
                            <div class="media-left meida media-middle">
                                <span><i class="fa fa-book f-s-40 color-warning"></i></span>
                            </div>
                            <div class="media-body media-text-right">
                                <?php 
                                $sql = "SELECT COUNT(*) FROM `tbl_booking`";
                                $res = $conn->query($sql);
                                $row = mysqli_fetch_array($res);
                                ?> 
                                <h2 class="color-black"><?php echo $row[0]; ?></h2>
                                <p class="m-b-0">Total Bookings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hotel Image Section -->
            <div class="row justify">
                <div class="col-md-10">
                    <div class="card p-30" style="width:1000px; height:360px;">
                        <div class="box box-danger">
                            <div class="box-body d-flex justify-content-center align-items-center p-0" style="height: 100%; background-color: #f5e8c7;">
                                <img src="uploadImage/Logo/image.png" alt="MINTS HOTEL" style="width: 100%; height: 100%;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Page Content -->
        </div>
        <!-- End Container fluid -->

          

        <!-- Footer -->
        <?php include('footer.php'); ?>
    </div>
</div>

<!-- Success/Error Popups -->
<?php if (!empty($_SESSION['success'])) { ?>
<div class="popup popup--icon -success js_success-popup popup--visible">
    <div class="popup__background"></div>
    <div class="popup__content">
        <h3 class="popup__content__title">Success</h3>
        <p><?php echo $_SESSION['success']; ?></p>
        <p>
            <button class="button button--success" data-for="js_success-popup">Close</button>
        </p>
    </div>
</div>
<?php unset($_SESSION["success"]); } ?>

<?php if (!empty($_SESSION['error'])) { ?>
<div class="popup popup--icon -error js_error-popup popup--visible">
    <div class="popup__background"></div>
    <div class="popup__content">
        <h3 class="popup__content__title">Error</h3>
        <p><?php echo $_SESSION['error']; ?></p>
        <p>
            <button class="button button--error" data-for="js_error-popup">Close</button>
        </p>
    </div>
</div>
<?php unset($_SESSION["error"]); } ?>

<script>
var addButtonTrigger = function addButtonTrigger(el) {
    el.addEventListener('click', function () {
        var popupEl = document.querySelector('.' + el.dataset.for);
        popupEl.classList.toggle('popup--visible');
    });
};
Array.from(document.querySelectorAll('button[data-for]')).forEach(addButtonTrigger);
</script>

</body>
</html>
