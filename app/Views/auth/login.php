<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Student Information System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      overflow: hidden;
    }

    .login-container {
      display: flex;
      height: 100vh;
    }

    /* ✅ Make left panel a bit wider */
    .login-left {
      flex: 1.4;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #ffffff;
    }

    /* ✅ Form box is now about 80% width of left panel */
    .login-card {
      width: 80%;
      max-width: 500px;
      background: #fff;
      padding: 60px 50px;
      border-radius: 18px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .login-card:hover {
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      transform: translateY(-3px);
    }

    .login-card h4 {
      font-weight: 600;
      text-align: center;
      margin-bottom: 15px;
      font-size: 1.8rem;
    }

    .login-card p {
      text-align: center;
      color: #6c757d;
      margin-bottom: 30px;
      font-size: 1rem;
    }

    .form-control {
      height: 45px;
      font-size: 0.95rem;
      border-radius: 8px;
    }

    .form-control:focus {
      border-color: #6a5af9;
      box-shadow: 0 0 0 0.2rem rgba(106, 90, 249, 0.25);
    }

    .btn-login {
      background-color: #5d50f1;
      border: none;
      font-weight: 500;
      padding: 12px;
      font-size: 1.05rem;
      border-radius: 8px;
      transition: all 0.2s ease;
    }

    .btn-login:hover {
      background-color: #4c41e0;
      transform: scale(1.03);
    }

    .text-muted a {
      color: #5d50f1;
      text-decoration: none;
    }

    .text-muted a:hover {
      text-decoration: underline;
    }

    .login-right {
      flex: 1;
      background: linear-gradient(135deg, #5d50f1, #6a5af9);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 40px;
    }

    .login-right h2 {
      font-weight: 700;
      font-size: 2rem;
    }

    .login-right p {
      font-size: 0.95rem;
      opacity: 0.9;
      margin-top: 10px;
      max-width: 320px;
    }

    @media (max-width: 992px) {
      .login-container {
        flex-direction: column;
      }

      .login-right {
        display: none;
      }

      .login-card {
        width: 90%;
        max-width: 450px;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    <!-- Left Side -->
    <div class="login-left">
      <div class="login-card">
        <h4>Login</h4>
        <p>Access your Student Information System account</p>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="<?= site_url('login/submit') ?>" method="post">
          <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
          </div>
          <div class="mb-3">
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <div class="form-check mt-2">
              <input type="checkbox" class="form-check-input" id="showPassword">
              <label for="showPassword" class="form-check-label">Show Password</label>
            </div>
          </div>

          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="rememberMe">
            <label class="form-check-label" for="rememberMe">Remember me</label>
          </div>

          <button type="submit" class="btn btn-login w-100 text-white">Login</button>

          <div class="text-center mt-3">
            <a href="#" class="text-muted small">Forgot password?</a>
          </div>

          <div class="text-center mt-3 text-muted">
            Not registered yet? <a href="<?= site_url('register') ?>">Create an Account</a>
          </div>
        </form>
      </div>
    </div>

    <!-- Right Side -->
    <div class="login-right">
      <div>
        <h2>Where Student Data<br>Meets Efficiency.</h2>
        <p>Seamless access and management of student records, anytime and anywhere.</p>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('showPassword').addEventListener('change', function() {
      const password = document.getElementById('password');
      password.type = this.checked ? 'text' : 'password';
    });
  </script>

</body>
</html>
