<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CARTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 80px;
            background-color: #f8f9fa;
        }

        .product-img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>

<body>


    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= site_url('cart') ?>">CARTS & COLLECTIONS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="ms-auto d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                    <a href="<?= site_url('/') ?>" class="btn btn-outline-light">Back to Products</a>
                    <a href="<?= site_url('wishlist') ?>" class="btn btn-outline-light position-relative">
                        <svg xmlns="http://w3.org" width="18" height="18" fill="#dc3545" class="me-1" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z" />
                        </svg>
                        Wishlist
                        <?php if (($wishlistCount ?? 0) > 0): ?>
                            <span id="wishlist-count" class="badge bg-danger ms-1"><?= esc($wishlistCount ?? 0) ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center gap-1" type="button" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <!-- <svg xmlns="http://w3.org" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z" />
                            </svg> -->
                            <span><?= session()->get('users_id') ? esc(session()->get('users_name')) : 'Account' ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="accountDropdown">
                            <?php if (session()->get('users_id')): ?>
                                <li><span class="dropdown-item-text text-muted small">Signed in as <strong><?= esc(session()->get('users_name')) ?></strong></span></li>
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



    <div class="container my-4">
        <h3 class="mb-4 fw-bold">Your Shopping Cart</h3>

        <?php if (session()->getFlashdata('info')): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('info') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>


        <?php if (empty($cartItems)): ?>
            <div class="card shadow-sm border-0 text-center py-5">
                <div class="card-body">
                    <h5 class="text-muted mb-3">Your cart is currently empty.</h5>
                    <a href="<?= site_url('/') ?>" class="btn btn-dark px-4">Continue Shopping</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">

                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th style="width: 140px;">Quantity</th>
                                        <th>Subtotal</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img src="<?= base_url('uploads/' . esc($item['image'])) ?>" alt="<?= esc($item['name']) ?>" class="product-img border">
                                                    <?php endif; ?>
                                                    <div>
                                                        <h6 class="mb-1 fw-semibold"><?= esc($item['name']) ?></h6>
                                                        <?php if (!empty($item['size'])): ?>
                                                            <span class="badge bg-secondary">Size: <?= esc($item['size']) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>₹<?= number_format($item['price'], 2) ?></td>
                                            <td>
                                                <form action="<?= site_url('cart/update/' . $item['cart_id']) ?>" method="post" class="d-flex align-items-center gap-1">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="cart_id" value="<?= esc($item['cart_id']) ?>">
                                                    <input type="number" name="quantity" value="<?= esc($item['quantity']) ?>" min="1" class="form-control form-control-sm text-center" onchange="this.form.submit()">
                                                </form>
                                            </td>
                                            <td class="fw-bold">₹<?= number_format($item['subtotal'], 2) ?></td>
                                            <td class="text-end">
                                                <form action="<?= site_url('cart/remove/' . $item['cart_id']) ?>" method="post" class="m-0">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="cart_id" value="<?= esc($item['cart_id']) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3">Order Summary</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Items Total</span>
                                <span>₹<?= number_format($totalAmount, 2) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Shipping</span>
                                <span class="text-success">Free</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold fs-5">Total</span>
                                <span class="fw-bold fs-5">₹<?= number_format($totalAmount, 2) ?></span>
                            </div>
                            <a href="#" class="btn btn-dark w-100 py-2 fw-semibold">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>