<?php
session_start();

require_once __DIR__ . "/../config.php";

if(isset($_SESSION['user_id'])){
    header("Location: /admin/dashboard");
            exit();
};

$email= "";
$password = "";
$error = [];

function sanitize(string $data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = sanitize($_POST["email"]);
    $password = sanitize($_POST["password"]);

    // Validation
    if(empty($email)){
        $error["email"]= "Email is required!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error["email"] = "Invalid Email address!";
    }

    if(empty($password)){
        $error["password"] = "Password is required!";
    }

    // Database check
    if(empty($error)){
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $statement = $pdo->prepare($sql);
        $statement->execute([':email' => $email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){
            // Login Success
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id']; 
            header("Location: /admin/dashboard");
            exit();
        } else {
            $error["default"] = "Invalid Email or Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<?php require_once __DIR__ ."/includes/head.php" ?>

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
                    <h1 class="h4 text-gray-900 mb-4">Login</h1>
                  </div>

                  <!-- Global Error Message Display -->
                  <?php if(isset($error["default"])): ?>
                    <div class="alert alert-danger text-center"><?php echo $error["default"]; ?></div>
                  <?php endif; ?>

                  <form class="user" method="POST" autocomplete="off">
                    <div class="form-group">
                      <input type="email" class="form-control <?php echo isset($error['email']) ? 'is-invalid' : ''; ?>" 
                             id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                             placeholder="Enter Email Address">
                      <?php if(isset($error['email'])): ?>
                        <small class="text-danger"><?php echo $error['email']; ?></small>
                      <?php endif; ?>
                    </div>

                    <div class="form-group">
                      <input type="password" class="form-control <?php echo isset($error['password']) ? 'is-invalid' : ''; ?>" 
                             id="Password" name="password" placeholder="Password">
                      <?php if(isset($error['password'])): ?>
                        <small class="text-danger"><?php echo $error['password']; ?></small>
                      <?php endif; ?>
                    </div>

                    <div class="form-group">
                      <div class="custom-control custom-checkbox small" style="line-height: 1.5rem;">
                        <input type="checkbox" class="custom-control-input" id="customCheck">
                        <label class="custom-control-label" for="customCheck">Remember Me</label>
                      </div>
                    </div>

                    <div class="form-group">
                      <input type="submit" value="Login" class="btn btn-primary btn-block">
                    </div>
                    <hr>
                  </form>

                  <div class="text-center">
                    <a class="font-weight-bold small" href="/register">Create an Account!</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php require_once __DIR__ ."/includes/script.php" ?>
</body>
</html>