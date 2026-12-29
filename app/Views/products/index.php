<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-img {
            height: 220px;
            object-fit: cover;
        }

        .btn-heart {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            padding: 0;
        }

        .btn-heart:hover:not(:disabled) {
            color: #dc3545;
            border-color: #dc3545;
            transform: scale(1.1);
        }

        .btn-heart.wishlisted {
            border-color: #f8d7da;
            background-color: #fff5f5;
            cursor: default;
        }
    </style>
</head>

<body>
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Product List</h2>
            <div>
                <a href="<?= site_url('wishlist') ?>" class="btn btn-outline-primary">
                    Wishlist (<span id="wishlist-count"><?= esc($wishlistCount ?? 0) ?></span>)
                </a>
                <?php if (session()->get('users_id')): ?>
                    <span class="ms-2">Welcome, <?= esc(session()->get('users_name')) ?></span>
                    <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger ms-2">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-primary ms-2">Login</a>
                    <a href="<?= site_url('register') ?>" class="btn btn-success">Register</a>
                <?php endif; ?>
            </div>
        </div>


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

        <!-- Product Grid -->
        <div class="row">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <?php
                    $imgPath = $product['products_imageaddress'] ?? '';
                    $imgSrc = preg_match('/^https?:\/\//i', $imgPath)
                        ? $imgPath
                        : base_url(ltrim($imgPath, '/'));

                    $isWishlisted = in_array((int) $product['products_id'], $wishlistedIds ?? [], true);
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= esc($imgSrc) ?>"
                                class="card-img-top product-img"
                                alt="<?= esc($product['products_name']) ?>"
                                onerror="this.onerror=null;this.src='https://placehold.co';">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= esc($product['products_name']) ?></h5>
                                <p class="card-text"><?= esc($product['products_description']) ?></p>
                                <div class="mt-auto">
                                    <h6 class="text-primary">Price: ₹<?= esc($product['products_price']) ?></h6>
                                    <form action="<?= site_url('wishlist/add/' . esc($product['products_id'], 'url')) ?>" method="post">
                                        <?= csrf_field() ?>

                                        <button type="submit"
                                            class="btn-heart <?= $isWishlisted ? 'wishlisted' : '' ?>"
                                            title="<?= $isWishlisted ? 'Added to Wishlist' : 'Add to Wishlist' ?>"
                                            aria-label="<?= $isWishlisted ? 'Added to Wishlist' : 'Add to Wishlist' ?>"
                                            <?= $isWishlisted ? 'disabled' : '' ?>>
                                            <?php if ($isWishlisted): ?>
                                                
                                                <!-- Filled Red Heart -->
                                                <svg xmlns="http://w3.org" width="22" height="22" fill="#dc3545" viewBox="0 0 16 16">
                                                    <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z" />
                                                </svg>
                                            <?php else: ?>
                                                <!-- Outlined Heart -->
                                                <svg xmlns="http://w3.org" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z" />
                                                </svg>
                                            <?php endif; ?>
                                        </button>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">No products found!</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>