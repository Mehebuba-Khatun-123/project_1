<?php

require_once __DIR__ . "/../config.php";

if(isset($_SESSION['user_id'])){
    header("Location: /admin/dashboard");
            exit();
};


$name = $email = $password = $confirm_password = $address = $phone = "";
$errors = []; 

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    
  
    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirmPassword"] ?? "";
    $address = htmlspecialchars(trim($_POST["address"] ?? ""));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ""));

    if (empty($name)) $errors["name"] = "Name is required!";
    
    if (empty($email)) {
        $errors["email"] = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid Email!";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required!";
    }

    if ($password !== $confirm_password) {
        $errors["confirmPassword"] = "Passwords do not match!";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        try {
            
            $sql = "INSERT INTO users (name, email, password, phone, address) 
                    VALUES (:name, :email, :password, :phone, :address)";
            
            $statement = $pdo->prepare($sql);
            $statement->execute([
                ':name'     => $name,
                ':email'    => $email,
                ':password' => $hashedPassword,
                ':phone'    => $phone,
                ':address'  => $address
            ]);
            header('location: /login');
            echo "User Created successfully";
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . "/includes/head.php" ?>
<body class="bg-gradient-login">
<div class="container-login">
  <div class="row justify-content-center">
    <div class="col-xl-6 col-lg-12 col-md-9">
      <div class="card shadow-sm my-5">
        <div class="card-body p-0">
          <div class="row">
            <div class="col-lg-12">
              <div class="login-form">
                <div class="text-center">
                  <h1 class="h4 text-gray-900 mb-4">Register</h1>
                </div>

                <form class="user" method="POST">
                  <div class="form-group">
                    <input type="text" class="form-control" name="name" placeholder="Enter Your Name" value="<?= $name ?>">
                    <p class="text-danger"><?= $errors["name"] ?? "" ?></p>
                  </div>

                  <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Enter Email Address" value="<?= $email ?>">
                    <p class="text-danger"><?= $errors["email"] ?? "" ?></p>
                  </div>
                  <div class="form-group">
                    <input type="text" class="form-control" name="address" placeholder="Enter address" value="<?= $address ?>">
                    <p class="text-danger"><?= $errors["address"] ?? "" ?></p>
                  </div>
                  <div class="form-group">
                    <input type="tel" class="form-control" name="phone" placeholder="Enter phone Number" value="<?= $phone ?>">
                    <p class="text-danger"><?= $errors["phone"] ?? "" ?></p>
                  </div>

                  <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Create Password">
                    <p class="text-danger"><?= $errors["password"] ?? "" ?></p>
                  </div>

                  <div class="form-group">
                    <input type="password" class="form-control" name="confirmPassword" placeholder="Confirm Password">
                    <p class="text-danger"><?= $errors["confirmPassword"] ?? "" ?></p>
                  </div>
                  <div class=form-group>
                    <div class="custom-control custom-checkbox small" style="line-height: 1.5rem;">
                      <input type="cheackbox" class="custom-control-input" id="customCheak">
                      <label class="custom-control-label" for="customCheak">Remember Me</label>
                    </div>
                  </div>

                  <div class="form-group">
                    <input value="Register" class="btn btn-primary btn-block" type="submit">
                  </div>
                   <div class="text-center">
                    <a class="font-weight-bold small" href="/login">Already Register|Login Here!</a>
                  </div>
                </form>
                <hr>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . "/includes/script.php" ?>
</body>
</html>