<?php
include '../includes/auth_check.php';
redirect_if_not_authenticated('../');
$full_name = $_SESSION['full_name'];
$email = $_SESSION['email'];

?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Dashboard</title>
    <?php include '../includes/links.php';?>
</head>

<body>
    <header class="bg-dark">
        <div class='container'>
            <nav class='navbar navbar-expand-lg navbar-light'>
                <a class='navbar-brand text-white' href='#'>Dashboard</a>
                <button class='navbar-toggler' type='button' data-toggle='collapse' data-target='#navbarNav' aria-controls='navbarNav' aria-expanded='false' aria-label='Toggle navigation'>
                    <span class='navbar-toggler-icon'></span>
                </button>
                <div class='collapse navbar-collapse' id='navbarNav'>
                    <ul class='navbar-nav ml-auto'>

                        <li class='nav-item'>
                            <a class='nav-link text-white' href='../profile/edit-profile.php'><i class='fa-solid fa-user'></i> Profile</a>
                        </li>
                        <li class='nav-item'>
                            <a class='nav-link text-danger' href='../auth/logout.php'><i class='fa-solid fa-arrow-right-from-bracket'></i>Logout</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <section class="mt-3 text-center">
        <h1>Welcome <?php echo $full_name;?></h1>
        <p class="lead">This is a demo control panel.</p>
    </section>
    <?php include '../includes/scripts.php';
    ?>
</body>

</html>