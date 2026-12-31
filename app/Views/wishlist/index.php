<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>WISHLIST</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 80px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">WISHLIST & COLLECTIONS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="ms-auto d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">

                    <a href="<?= site_url('/') ?>" class="btn btn-outline-light">
                        Back to Products
                    </a>


                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center gap-1" type="button" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://w3.org" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z" />
                            </svg>
                            <span><?= session()->get('users_id') ? esc(session()->get('users_name')) : 'Account' ?></span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="accountDropdown">
                            <?php if (session()->get('users_id')): ?>
                                <li>
                                    <span class="dropdown-item-text text-muted small">
                                        Signed in as <strong><?= esc(session()->get('users_name')) ?></strong>
                                    </span>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?= site_url('login') ?>">Login</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('register') ?>">Register</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-3">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('info')): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('info')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">
                    Total Products: <?= esc($wishlistCount ?? 0) ?>
                </h5>

                <?php if (!empty($products)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <?php
                                    $imgPath = $product['products_imageaddress'] ?? '';
                                    $imgSrc = preg_match('/^https?:\/\//i', $imgPath)
                                        ? $imgPath
                                        : (!empty($imgPath) ? base_url(ltrim($imgPath, '/')) : 'https://placehold.co');
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="<?= esc($imgSrc) ?>"
                                                alt="<?= esc($product['products_name']) ?>"
                                                style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px;"
                                                onerror="this.onerror=null;this.src='https://placehold.co';">
                                        </td>
                                        <td><?= esc($product['products_name']) ?></td>
                                        <td><?= esc($product['products_description']) ?></td>
                                        <td>₹<?= esc($product['products_price']) ?></td>
                                        <td>
                                            <form action="<?= site_url('wishlist/remove/' . esc($product['products_id'], 'url')) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        Your wishlist is empty.
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>