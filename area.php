<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab #1 Software Installation</title>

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

          <!-- REQUIRED HEADING -->
          <h3 class="text-center mb-3">
            Lab #1 Software Installation
          </h3>

          <p class="text-center text-muted">
            Rectangle Area Calculator<br>
            Author: <strong>Chris Hamilton</strong>
          </p>

          <!-- FORM -->
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Length</label>
              <input type="text" name="length" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Width</label>
              <input type="text" name="width" class="form-control" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg">
                Calculate Area
              </button>
            </div>
          </form>

          <!-- PHP → PYTHON OUTPUT -->
          <?php
          if ($_SERVER["REQUEST_METHOD"] == "POST") {

              $length = $_POST["length"];
              $width  = $_POST["width"];

              $command = "python area.py $length $width 2>&1";
              $output = shell_exec($command);

              echo "<div class='alert alert-info mt-4 text-center'>";
              echo "<strong>Result:</strong><br>$output";
              echo "</div>";
          }
          ?>

        </div>
      </div>

      <p class="text-center text-light mt-3 small">
        CPS3500 • PHP to Python Integration
      </p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
