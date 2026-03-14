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
    if (isset($_POST['register'])) {
        $full_name = $validator->textInpValiation($_POST['full_name']);
        $email = $validator->emailValidation($_POST['email']);
        $password = $validator->passwordValidation($_POST['password']);
        if ($full_name['is_valid']) {
            if ($email['is_valid']) {
                if ($password['is_valid']) {
                    $full_name = $full_name['data'];
                    $email = $email['data'];
                    $password = $password['data'];
                    $stmt = $db->prepare('select * from users where email = ?');
                    $stmt->execute([$email]);
                    if ($stmt->rowCount() == 0) {
                        $stmt = $db->prepare('insert into users (full_name,email,password) values (?,?,?)');
                        $stmt->execute([$full_name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                        if ($stmt->rowCount() > 0) {
                            header("Location: ./login.php");                            
                            exit();
                        } else {
                            $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'An error occurred while creating your account. Please try again.'});</script>";
                        }
                    } else {

                        $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'This email is already registered.'});</script>";
                    }
                } else {
                    $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: '" . $password['message'] . "'});</script>";
                }
            } else {
                $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: '" . $email['message'] . "'});</script>";
            }
        } else {
            $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: '" . $full_name['message'] . "'});</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Register</title>
    <?php include('../includes/links.php'); ?>
    <style>
        .register-box {
            width: 450px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 700px) {
            .register-box {
                width: 100%;
            }
        }
    </style>
</head>

<body class='bg-light'>
    <div class='register-box bg-white p-4 rounded shadow-sm mx-auto mt-5'>
        <div class='container-header d-flex gap-2 align-items-baseline bg-primary text-white p-2 rounded-top'>
             <i class='fa-solid fa-user-plus fs-3'></i>
            <h3>Register || New Account</h3>
        </div>
        <form method='post'>
            <label for='full_name' class='form-label mt-3'>Full Name</label>
            <input type='text' class='form-control' id='full_name' name='full_name' placeholder='Enter your full name'>
            <label for='email' class='form-label mt-3'>Email address</label>
            <input type='email' class='form-control' id='email' name='email' placeholder='Enter your email'>
            <label for='password' class='form-label mt-3'>Password</label>
            <input type='password' class='form-control' id='password' name='password' placeholder='Enter your password'>
            <a href="./login.php" class="d-block mt-3">Already have an account? Login here</a>
            <button type='submit' class='btn btn-primary mt-4' name='register'>Register</button>
        </form>
    </div>
    <?php include('../includes/scripts.php'); ?>
    <?php echo $alert;
    ?>
</body>

</html>