<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CPS3500 | PHP to Python Calculator</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0d6efd, #6610f2);
    }
    .card {
      border-radius: 1rem;
    }
  </style>
</head>

<body>
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow-lg">
        <div class="card-body p-4">

          <h2 class="text-center mb-4">Python Calculator</h2>

          <!-- Calculator Form -->
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Number 1</label>
              <input type="text" name="num1" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Number 2</label>
              <input type="text" name="num2" class="form-control" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">
                Calculate
              </button>
            </div>
          </form>

          <!-- PHP → Python Output -->
          <?php
          if ($_SERVER["REQUEST_METHOD"] == "POST") {

              // Lab #1 Software Installation – Chris Hamilton

              $num1 = $_POST["num1"];
              $num2 = $_POST["num2"];

              // Run Python script and capture output + errors
              $command = "python sum.py $num1 $num2 2>&1";
              $output = shell_exec($command);

              echo "<div class='alert alert-info mt-4 text-center'>";
              echo "<strong>Result:</strong><br>$output";
              echo "</div>";
          }
          ?>

        </div>
      </div>

      <p class="text-center text-light mt-3 small">
        Created by <strong>Chris Hamilton</strong> • CPS3500
      </p>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
