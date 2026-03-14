<?php
include '../includes/auth_check.php';
redirect_if_not_authenticated( '../' );
// Get Database File
include( '../config/db.php' );
$database_class = new Database();
$db = $database_class->connectDB();
// Get Validation File
include( '../includes/validation.php' );
$validator = new Validator();
$id = $_SESSION[ 'user_id' ];
$status = '';
$alert = '';
if ( $_SERVER[ 'REQUEST_METHOD' ] == 'POST' ) {
    if ( isset( $_POST[ 'verify-btn' ] ) ) {
        $verify_password = $validator->passwordValidation( $_POST[ 'old_password' ] );
        
        if ( $verify_password[ 'is_valid' ] ) {
            $verify_password = $validator->passwordValidation( $_POST[ 'old_password' ] )[ 'data' ];
            $stmt = $db->prepare( 'SELECT * FROM users WHERE id = :id' );
            $stmt->bindParam( ':id', $id );
            if ( $stmt->execute() ) {
                $result = $stmt->fetch( PDO::FETCH_ASSOC );
                $hashed_password = $result['password'];
                if (password_verify($verify_password , $hashed_password)) {
                    $status = 'verified';
                } else {
                    $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Wrong Password!!!'});</script>";
                }
            } else {
                $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Wrong Password!!!'});</script>";
            }
        } else {
            $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Wrong Password!!!'});</script>";
        }
    }
    if ( isset( $_POST[ 'change-btn' ] ) ) {
        $verify_password = $validator->passwordValidation( $_POST[ 'new_password' ] );
        if ( $verify_password[ 'is_valid' ] ) {
            $password = $verify_password['data'];
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare( 'UPDATE users SET password = :password WHERE id = :id' );
            $stmt->bindParam( ':password',  $hashed_password);
            $stmt->bindParam( ':id', $id );
            if ( $stmt->execute() ) {
                $alert = "<script>Swal.fire({icon: 'success',title: 'Success',text: 'Password Changed!!!'}).then(()=>{window.location.href = './edit-profile.php'});</script>";

            }else{
                $alert = "<script>Swal.fire({icon: 'error',title: 'Error',text: 'Try Again Later!!!'});</script>";

            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang = 'en'>

<head>
<meta charset = 'UTF-8'>
<meta name = 'viewport' content = 'width=device-width, initial-scale=1.0'>
<title>Document</title>
<?php include '../includes/links.php';
?>
<style>
.change-container {

    width: 450px;
    box-shadow: 2px 2px 10px rgba( 0, 0, 0, 0.1 );
}

@media ( max-width: 700px ) {
    .change-container {
        width: 100%;
    }
}
</style>
</head>

<body>
<?php if ( $status != 'verified' ): ?>

<div class = 'change-container p-2 rounded bg-white mx-auto mt-5'>
<div class = 'container-header d-flex gap-2 align-items-baseline bg-warning text-white p-2 rounded-top'>
<i class = 'fa-solid fa-pencil fs-3'></i>
<h3>Verify Password</h3>
</div>

<form method = 'post'>
<label for = 'old_password'>Old Password</label>
<input type = 'password' class = 'form-control' id = 'old_password' name = 'old_password'>
<button type = 'submit' class = 'btn btn-warning mt-3' name = 'verify-btn'>Verify</button>
</form>
</div>

<?php else: ?>

<div class = 'change-container p-2 rounded bg-white mx-auto mt-5'>
<div class = 'container-header d-flex gap-2 align-items-baseline bg-success text-white p-2 rounded-top'>
<i class = 'fa-solid fa-pencil fs-3'></i>
<h3>Change Password</h3>
</div>
<form method = 'post'>
<label for = 'new_password'>New Password</label>
<input type = 'password' class = 'form-control' name = 'new_password' id = 'new_password'>
<button type = 'submit' class = 'btn btn-success mt-3' name = 'change-btn'>
Change Password
</button>
</form>
</div>

<?php endif;
?>
<?php include '../includes/scripts.php';
?>
<?php echo $alert;
?>
</body>

</html>