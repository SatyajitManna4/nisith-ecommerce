<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<div class="container mt-5 mb-5">
    <div class="card shadow-sm mx-auto" style="max-width:450px;">
        <div class="card-body p-4">

            <h3 class="text-center text-primary mb-4">Create Account</h3>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form id="registerForm" action="<?= site_url('register') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="users_name" class="form-label">Full Name</label>
                    <input type="text"
                           id="users_name"
                           name="users_name"
                           class="form-control <?= isset($errors['users_name']) ? 'is-invalid' : '' ?>"
                           placeholder="Enter your name"
                           value="<?= esc(old('users_name')) ?>">

                    <?php if (isset($errors['users_name'])): ?>
                        <div class="invalid-feedback">
                            <?= esc($errors['users_name']) ?>
                        </div>
                    <?php endif; ?>
                </div>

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
                               placeholder="Enter password">

                        <button class="btn btn-outline-secondary toggle-password"
                                type="button"
                                data-target="users_password"
                                aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>

                        <?php if (isset($errors['users_password'])): ?>
                            <div class="invalid-feedback">
                                <?= esc($errors['users_password']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="users_confirm_password" class="form-label">Confirm Password</label>
                    <div class="input-group has-validation">
                        <input type="password"
                               id="users_confirm_password"
                               name="users_confirm_password"
                               class="form-control <?= isset($errors['users_confirm_password']) ? 'is-invalid' : '' ?>"
                               placeholder="Confirm password">

                        <button class="btn btn-outline-secondary toggle-password"
                                type="button"
                                data-target="users_confirm_password"
                                aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>

                        <?php if (isset($errors['users_confirm_password'])): ?>
                            <div class="invalid-feedback">
                                <?= esc($errors['users_confirm_password']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Register
                </button>
            </form>

            <hr>

            <p class="text-center mb-0">
                Already have an account?
                <a href="<?= site_url('login') ?>">Login</a>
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
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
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
