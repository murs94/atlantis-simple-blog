<?php
include 'db.php';

$error = '';

if ($_POST) {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');

    if ($u === '' || $p === '') {
        $error = "Username and password are required";
    } else {
        $stmt = $conn->prepare(
            "SELECT id FROM admins WHERE username=? AND password=MD5(?)"
        );
        $stmt->bind_param("ss", $u, $p);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows) {
            $_SESSION['admin'] = true;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid login credentials";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        .login-card {
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow login-card">
        <div class="card-body p-4">
            <h4 class="text-center mb-3"> Admin Login </h4>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Enter username"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Enter password"
                            required
                        >
                        <button class="btn btn-outline-secondary" type="button" id="togglePass">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button class="btn btn-primary w-100 mt-2">
                    Login
                </button>
            </form>

            <div class="text-center mt-3">
                <small class="text-muted">
                    Authorized access only
                </small>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePass').onclick = function () {
    let pass = document.getElementById('password');
    pass.type = pass.type === 'password' ? 'text' : 'password';
};
</script>

</body>
</html>
