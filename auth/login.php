<?php
include '../includes/auth_check.php';
redirect_if_authenticated('../');

// Get Database File
include('../config/db.php');
$database_class = new Database();
$db = $database_class->connectDB();
// Get Validation File
include('../includes/validation.php');
$validator = new Validator();

$alert = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $email = $validator->emailValidation($_POST['email']);
        $password = $validator->passwordValidation($_POST['password']);
        if ($email['is_valid']) {
            if ($password['is_valid']) {
                $email = $email['data'];
                $password = $password['data'];
                $stmt = $db->prepare('select * from users where email = ?');
                $stmt->execute([$email]);
                if ($stmt->rowCount() > 0) {
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (password_verify($password, $user['password'])) {
                        session_start();
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['full_name'] = $user['full_name'];
                        $_SESSION['email'] = $user['email'];
                        header('Location: ../index.php');
                        exit();
                    } else {
                        $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Incorrect email or password'});</script>";
                    }
                } else {
                    $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'No account found with this email.'});</script>";
                }
            } else {
                $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Incorrect email or password'});</script>";
            }
        } else {
            $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Incorrect email or password'});</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Login</title>
    <?php include('../includes/links.php'); ?>
    <style>
        .login-box {
            width: 450px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 700px) {
            .login-box {
                width: 100%;
            }
        }
    </style>
</head>

<body class='bg-light'>
    <div class='login-box bg-white p-4 rounded shadow-sm mx-auto mt-5'>
        <div class='container-header d-flex gap-2 align-items-baseline bg-success text-white p-2 rounded-top'>
            <i class='fa-solid fa-user fs-3'></i>
            <h3>login || Get Account</h3>
        </div>
        <form method='post'>
            <label for='email' class='form-label mt-3'>Email address</label>
            <input type='email' class='form-control' id='email' name='email' placeholder='Enter your email'>
            <label for='password' class='form-label mt-3'>Password</label>
            <input type='password' class='form-control' id='password' name='password' placeholder='Enter your password'>
            <a href="./register.php" class="d-block mt-3">Don't have an account? Register here</a>
            <button type='submit' class='btn btn-success mt-4' name='login'>Login</button>
        </form>
    </div>
    <?php include('../includes/scripts.php'); ?>
    <?php echo $alert;
    ?>
</body>

</html>