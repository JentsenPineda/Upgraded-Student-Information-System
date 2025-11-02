<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Student Information System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    /* ✅ Bigger, centered container */
    .register-container {
      display: flex;
      width: 65%; /* about 2/3 of the screen */
      max-width: 1300px;
      background: white;
      border-radius: 18px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .register-container:hover {
      box-shadow: 0 16px 50px rgba(0, 0, 0, 0.18);
      transform: translateY(-3px);
    }

    .register-left {
      flex: 1.2;
      padding: 80px 60px; /* ✅ more padding to look large */
      background-color: #fff;
    }

    .register-left h4 {
      font-weight: 600;
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .register-left p {
      color: #6c757d;
      font-size: 1rem;
      margin-bottom: 30px;
    }

    .form-control {
      height: 50px;
      font-size: 1rem;
      border-radius: 10px;
    }

    .form-control:focus {
      border-color: #6a5af9;
      box-shadow: 0 0 0 0.2rem rgba(106, 90, 249, 0.25);
    }

    .btn-register {
      background-color: #5d50f1;
      border: none;
      padding: 14px;
      font-size: 1.1rem;
      border-radius: 10px;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .btn-register:hover {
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

    /* ✅ Wider gradient side */
    .register-right {
      flex: 1;
      background: linear-gradient(135deg, #6a5af9, #3a86ff);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
      padding: 60px;
    }

    .register-right h2 {
      font-weight: 700;
      font-size: 2.2rem;
    }

    .register-right p {
      font-size: 1rem;
      opacity: 0.9;
      max-width: 350px;
      margin-top: 15px;
    }

    @media (max-width: 992px) {
      .register-container {
        flex-direction: column;
        width: 90%;
      }

      .register-right {
        display: none;
      }

      .register-left {
        padding: 50px 30px;
      }
    }
  </style>
</head>
<body>

  <div class="register-container">
    <!-- Left Side -->
    <div class="register-left">
      <h4>📝 Create Account</h4>
      <p>Register a new Student Information System account</p>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>

      <form action="<?= site_url('register/submit') ?>" method="post">
        <div class="mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>

        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-3 position-relative">
          <input type="password" id="password" name="password" class="form-control" placeholder="Password (min 8 characters)" required>
          <div class="form-check mt-2">
            <input type="checkbox" class="form-check-input" id="showPassword">
            <label class="form-check-label" for="showPassword">Show Password</label>
          </div>
        </div>

        <button type="submit" class="btn btn-register w-100 text-white">Register</button>

        <div class="text-center mt-3 text-muted">
          Already have an account? <a href="<?= site_url('login') ?>">Login</a>
        </div>
      </form>
    </div>

    <!-- Right Side -->
    <div class="register-right">
      <h2>Empowering Students<br>Through Technology.</h2>
      <p>Manage student records, grades, and courses efficiently with our system.</p>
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
