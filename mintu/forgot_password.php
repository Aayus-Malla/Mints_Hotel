<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('head.php');
include('connect.php');

$step = 1;
$error = '';
$success = '';

if (isset($_POST['check_email'])) {
    $email = $_POST['email'];
    $sql = "SELECT * FROM admin WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows == 1) {
        $_SESSION['reset_email'] = $email;
        $step = 2;
    } else {
        $error = "Email not found!";
    }
}

if (isset($_POST['reset_password'])) {
    if (!isset($_SESSION['reset_email'])) {
        $error = "Session expired. Please try again.";
        $step = 1;
    } else {
        $email = $_SESSION['reset_email'];
        $password = $_POST['password'];
        $password2 = $_POST['password2'];
        if ($password !== $password2) {
            $error = "Passwords do not match!";
            $step = 2;
        } else {
            // Hash password as in your login system
            $passw = hash('sha256', $password);
            function createSalt() { return '2123293dsj2hu2nikhiljdsd'; }
            $salt = createSalt();
            $pass = hash('sha256', $salt . $passw);

            $sql = "UPDATE admin SET password = ? WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $pass, $email);
            if ($stmt->execute()) {
                $success = "<span style='color:#fff;background:#28a745;padding:10px 20px;border-radius:5px;display:inline-block;font-size:18px;font-weight:bold;'>
                Password changed successfully! <a href='login.php' style='color:#ffd700;text-decoration:underline;font-weight:bold;'>Login here</a>
                </span>";
                unset($_SESSION['reset_email']);
                $step = 3;
            } else {
                $error = "Failed to update password.";
                $step = 2;
            }
        }
    }
}
?>

<div id="main-wrapper">
    <div class="unix-login">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="login-content card">
                        <div class="login-form">
                            <h4>Forgot Password</h4>
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            <?php if ($success): ?>
                                <div class="alert alert-success"><?php echo $success; ?></div>
                            <?php endif; ?>

                            <?php if ($step == 1): ?>
                                <form method="POST">
                                    <div class="form-group">
                                        <label>Enter your email address</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <button type="submit" name="check_email" class="btn btn-primary btn-flat m-b-30 m-t-30">Next</button>
                                </form>
                            <?php elseif ($step == 2): ?>
                                <form method="POST">
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Confirm New Password</label>
                                        <input type="password" name="password2" class="form-control" required>
                                    </div>
                                    <button type="submit" name="reset_password" class="btn btn-success btn-flat m-b-30 m-t-30">Change Password</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>