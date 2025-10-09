<!-- views/auth/login.php -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Sigawa MVC</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Toastify CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<body class="bg-light">

  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
      <h3 class="text-center mb-3">Login</h3>
      
      <form id="user" method="POST" action="/user/login">
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input id="email" name="email" type="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input id="password" name="password" type="password" class="form-control" required>
        </div>

        <button id="send" type="submit" class="btn btn-primary w-100">Login</button>
      </form>
    </div>
  </div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Toastify JS -->
  <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

  <!-- AJAX script -->
  <script>
  $(document).ready(function () {
      $('#user').on('submit', function (e) {
          e.preventDefault();

          var submit = $('#send');
          submit.html("Sending...").prop('disabled', true);

          var formData = {
              email: $('#email').val(),
              password: $('#password').val()
          };

          $.ajax({
              type: "POST",
              url: '/user/login',
              data: formData, // <-- sends as normal POST
              success: function (response) {
                  try {
                      var res = (typeof response === 'string') ? JSON.parse(response) : response;
                  } catch (err) { var res = { message: "Login successful" }; }

                  Toastify({
                      text: res.message || "Login successful",
                      duration: 3000,
                      close: true,
                      gravity: "top",
                      position: "right",
                      style: { background: "#22c55e" }
                  }).showToast();

                  setTimeout(function () {
                      submit.html("Login").prop('disabled', false);
                      $('#user')[0].reset();
                      window.location.href = '/dashboard'; // redirect after login
                  }, 1200);
              },
              error: function (xhr) {
                  submit.html("Login").prop('disabled', false);
                  var errJson = xhr.responseJSON || (xhr.responseText ? JSON.parse(xhr.responseText || '{}') : {});
                  let err = errJson.error || "Invalid email or password";

                  Toastify({
                      text: err,
                      duration: 4000,
                      close: true,
                      gravity: "top",
                      position: "right",
                      style: { background: "#ef4444" }
                  }).showToast();
              }
          });
      });
  });
  </script>

</body>
</html>
