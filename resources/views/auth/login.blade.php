<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - TAU</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #032344ff, #549ee7ff);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-box {
      background-color: #1f2e50;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
      width: 100%;
      max-width: 400px;
    }
    .btn-primary {
      width: 100%;
      background-color: #ffc107;
      border: none;
      font-weight: bold;
      color: #032344;
    }
    .btn-primary:hover {
      background-color: #e0a800;
      color: #032344;
    }
    .form-control {
      background-color: #495057;
      border: none;
      color: white;
    }
    .form-control:focus {
      background-color: #495057;
      color: white;
      box-shadow: none;
    }
    .form-label {
      color: #ffc107;
    }
    .form-text {
      color: #ced4da;
    }
    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #ffc107;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>

    {{-- Error message --}}
    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.process') }}">
      @csrf
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" class="form-control" id="username" required autofocus>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Kata Sandi</label>
        <input type="password" name="password" class="form-control" id="password" required>
      </div>
      <button type="submit" class="btn btn-primary">Masuk</button>
    </form>
  </div>
</body>
</html>
