<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LOGIN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-card {
            max-width: 420px;
            border: none;
            border-radius: 12px;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>

<body>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<div class="container mt-5 mb-5">
    <div class="card login-card shadow-sm mx-auto">
        <div class="card-body p-4">

            <h3 class="text-center text-primary mb-4">LOGIN</h3>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form id="loginForm" action="<?= site_url('login') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="users_email" class="form-label">Email Address</label>
                    <input type="text"
                           id="users_email"
                           name="users_email"
                           class="form-control <?= isset($errors['users_email']) ? 'is-invalid' : '' ?>"
                           placeholder="Enter your email"
                           value="<?= esc(old('users_email')) ?>">

                    <?php if (isset($errors['users_email'])): ?>
                        <div class="invalid-feedback">
                            <?= esc($errors['users_email']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="users_password" class="form-label">Password</label>
                    <div class="input-group has-validation">
                        <input type="password"
                               id="users_password"
                               name="users_password"
                               class="form-control <?= isset($errors['users_password']) ? 'is-invalid' : '' ?>"
                               placeholder="Enter your password">

                        <button class="btn btn-outline-secondary"
                                type="button"
                                id="togglePassword"
                                aria-label="Show password">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>

                        <?php if (isset($errors['users_password'])): ?>
                            <div class="invalid-feedback">
                                <?= esc($errors['users_password']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100" id="loginButton">
                    Login
                </button>
            </form>

            <hr>

            <p class="text-center mb-0">
                Don't have an account?
                <a href="<?= site_url('register') ?>">Register</a>
            </p>

            <p class="text-center mt-2 mb-0">
                <a href="<?= site_url('/') ?>" class="text-secondary text-decoration-none">
                    Back to Home
                </a>
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('users_password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            togglePassword.setAttribute('aria-label', 'Hide password');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            togglePassword.setAttribute('aria-label', 'Show password');
        }
    });
});

document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;

        const target = e.target;
        if (!target.matches('input, select')) return;
        if (target.type === 'submit' || target.type === 'textarea') return;

        const fields = Array.from(
            form.querySelectorAll('input:not([type="hidden"]):not([disabled]), select:not([disabled]), button[type="submit"]')
        );
        const index = fields.indexOf(target);

        if (index > -1 && index < fields.length - 1) {
            e.preventDefault();
            fields[index + 1].focus();
        }
    });
});
</script>

</body>
</html>
