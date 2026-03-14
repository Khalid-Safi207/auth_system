<?php
include '../includes/auth_check.php';
redirect_if_not_authenticated('../');
// Get Database File
include('../config/db.php');
$database_class = new Database();
$db = $database_class->connectDB();
// Get Validation File
include('../includes/validation.php');
$validator = new Validator();

$id = $_SESSION['user_id'];
$stmt = $db->prepare('SELECT full_name, email FROM users WHERE id = :id');
$stmt->bindParam(':id', $id);
if ($stmt->execute()) {
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
}
$alert = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update-btn'])) {
        $full_name = $validator->textInpValiation($_POST['full_name']);
        $email = $validator->emailValidation($_POST['email']);
        if ($full_name['is_valid']) {
            if ($email['is_valid']) {
                $full_name = $full_name['data'];
                $email = $email['data'];
                $stmt = $db->prepare('UPDATE users SET full_name = :full_name, email = :email WHERE id = :id');
                $stmt->bindParam(':full_name', $full_name);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':id', $id);
                if ($stmt->execute()) {
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['email'] = $email;
                    header("location: ./edit-profile.php");
                    exit();
                } else {
                    $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Try Again Later!!!'});</script>";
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
    <title>Edit Profile</title>
    <?php include '../includes/links.php';
    ?>
    <style>
        .update-container {

            width: 450px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 700px) {
            .update-container {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class='update-container p-2 rounded bg-white mx-auto mt-5'>
        <div class='container-header d-flex gap-2 align-items-baseline bg-primary text-white p-2 rounded-top'>
            <i class='fa-solid fa-pencil fs-3'></i>
            <h3>Edit Profile</h3>
        </div>
        <form method='post'>

            <label for='full_name'>Full Name</label>
            <input type='text' class='form-control' id='full_name' name='full_name' value="<?php echo $result['full_name']; ?>">
            <label for='email'>Email</label>
            <input type='email' class='form-control' id='email' name='email' value="<?php echo $result['email']; ?>">
            <button type='submit' class='btn btn-primary mt-3' name='update-btn'>Update Profile</button>
            <a href='change-password.php' class='btn btn-warning mt-3'>Change Password</a>
        </form>
    </div>
    <?php include '../includes/scripts.php';?>
    <?php echo $alert;?>
</body>

</html>