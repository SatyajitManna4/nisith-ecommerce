<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Wishlist</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Wishlist</h2>
        <a href="<?= site_url('/') ?>" class="btn btn-primary">
            Back to Products
        </a>
    </div>

    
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

    <?php if (session()->getFlashdata('info')): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('info')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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
