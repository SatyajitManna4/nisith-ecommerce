<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CARTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>" id="csrf-meta">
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

        
        .swal2-container.swal2-top-end {
            top: 76px !important;
            right: 16px !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm border-bottom border-secondary border-opacity-25 py-2">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url('cart') ?>">
                <span>CARTS &amp; COLLECTIONS</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="ms-auto d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                    <a href="<?= site_url('/') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 fw-medium">Back to Products</a>
                    <!-- <a href="<?= site_url('wishlist') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 fw-medium position-relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#dc3545" class="me-1" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z" />
                        </svg>
                        Wishlist
                        <?php if (($wishlistCount ?? 0) > 0): ?>
                            <span id="wishlist-count" class="badge bg-danger rounded-pill ms-1"><?= esc($wishlistCount ?? 0) ?></span>
                        <?php endif; ?>
                    </a> -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light text-dark rounded-pill px-3 py-2 fw-medium dropdown-toggle d-flex align-items-center gap-1" type="button" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z" />
                            </svg>
                            <span><?= session()->get('users_id') ? esc(session()->get('users_name')) : 'Account' ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="accountDropdown">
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

        <div id="empty-cart-box" class="card shadow-sm border-0 text-center py-5 <?= empty($cartItems) ? '' : 'd-none' ?>">
            <div class="card-body">
                <h5 class="text-muted mb-3">Your cart is currently empty.</h5>
                <a href="<?= site_url('/') ?>" class="btn btn-dark px-4">Continue Shopping</a>
            </div>
        </div>

        <div id="cart-content" class="row g-4 <?= empty($cartItems) ? 'd-none' : '' ?>">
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
                            <tbody id="cart-items-body">
                                <?php
                                $placeholderUrl = base_url('assets/img/placeholder.png');
                                $uploadBaseUrl  = base_url('uploads/products/');
                                ?>
                                <?php foreach ($cartItems as $item): ?>
                                    <?php
                                    $rawImg = trim((string) ($item['image'] ?? ''));
                                    if ($rawImg === '') {
                                        $imgSrc = $placeholderUrl;
                                    } elseif (preg_match('#^https?://#i', $rawImg)) {
                                        $imgSrc = $rawImg;
                                    } else {
                                        $cleanPath = ltrim($rawImg, '/');
                                        if (str_starts_with($cleanPath, 'uploads/products/')) {
                                            $imgSrc = base_url($cleanPath);
                                        } else {
                                            $imgSrc = $uploadBaseUrl . $cleanPath;
                                        }
                                    }
                                    ?>
                                    <tr data-cart-row="<?= esc($item['cart_id']) ?>">
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img
                                                    src="<?= esc($imgSrc) ?>"
                                                    alt="<?= esc($item['name']) ?>"
                                                    class="product-img border"
                                                    onerror="this.onerror=null;this.src='<?= esc($placeholderUrl) ?>';">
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
                                            <form action="<?= site_url('cart/update/' . $item['cart_id']) ?>" method="post" class="d-flex align-items-center gap-1 cart-update-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="cart_id" value="<?= esc($item['cart_id']) ?>">
                                                <input type="number" name="quantity" value="<?= esc($item['quantity']) ?>" min="1" max="10" class="form-control form-control-sm text-center cart-qty-input">
                                            </form>
                                        </td>
                                        <td class="fw-bold item-subtotal">₹<?= number_format($item['subtotal'], 2) ?></td>
                                        <td class="text-end">
                                            <form action="<?= site_url('cart/remove/' . $item['cart_id']) ?>" method="post" class="m-0 cart-remove-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="cart_id" value="<?= esc($item['cart_id']) ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger remove-item-btn">Remove</button>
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
                            <span class="text-muted">Items Total (<span id="summary-count"><?= esc($cartCount ?? 0) ?></span>)</span>
                            <span id="summary-items-total">₹<?= number_format($totalAmount ?? 0, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold fs-5">Total</span>
                            <span id="summary-grand-total" class="fw-bold fs-5">₹<?= number_format($totalAmount ?? 0, 2) ?></span>
                        </div>
                        <a href="#" class="btn btn-dark w-100 py-2 fw-semibold">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfName = '<?= csrf_token() ?>';
            const csrfMeta = document.getElementById('csrf-meta');

            const notify = (icon, title) => Swal.fire({
                toast: true,
                position: 'top-end',
                icon,
                title,
                showCloseButton: true,
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            function getCsrfToken() {
                return csrfMeta ? csrfMeta.getAttribute('content') : '';
            }

            function setCsrfToken(newToken) {
                if (!newToken) return;
                if (csrfMeta) {
                    csrfMeta.setAttribute('content', newToken);
                }
                document.querySelectorAll(`input[name="${csrfName}"]`).forEach((input) => {
                    input.value = newToken;
                });
            }

            function formatINR(amount) {
                return '₹' + Number(amount || 0).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function updateSummary(data) {
                const countEl = document.getElementById('summary-count');
                const itemsTotalEl = document.getElementById('summary-items-total');
                const grandTotalEl = document.getElementById('summary-grand-total');
                const emptyBox = document.getElementById('empty-cart-box');
                const cartContent = document.getElementById('cart-content');

                if (countEl && typeof data.cartCount !== 'undefined') {
                    countEl.textContent = data.cartCount;
                }
                if (itemsTotalEl && typeof data.totalAmount !== 'undefined') {
                    itemsTotalEl.textContent = formatINR(data.totalAmount);
                }
                if (grandTotalEl && typeof data.totalAmount !== 'undefined') {
                    grandTotalEl.textContent = formatINR(data.totalAmount);
                }

                const remainingRows = document.querySelectorAll('#cart-items-body tr[data-cart-row]').length;
                if (remainingRows === 0) {
                    cartContent?.classList.add('d-none');
                    emptyBox?.classList.remove('d-none');
                }
            }

            document.querySelectorAll('.cart-remove-form').forEach((form) => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();

                    const row = form.closest('tr[data-cart-row]');
                    const button = form.querySelector('.remove-item-btn');
                    const formData = new FormData(form);
                    formData.set(csrfName, getCsrfToken());

                    if (button) button.disabled = true;

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const data = await response.json();
                        if (data.csrfHash) {
                            setCsrfToken(data.csrfHash);
                        }

                        if (data.success) {
                            row?.remove();
                            updateSummary(data);
                            notify('info', data.message || 'Item removed from cart.');
                        } else {
                            if (button) button.disabled = false;
                            notify('error', data.message || 'Could not remove item.');
                        }
                    } catch (err) {
                        if (button) button.disabled = false;
                        form.submit();
                    }
                });
            });

            document.querySelectorAll('.cart-qty-input').forEach((input) => {
                input.addEventListener('change', async function() {
                    const form = input.closest('.cart-update-form');
                    const row = input.closest('tr[data-cart-row]');
                    if (!form) return;

                    const formData = new FormData(form);
                    formData.set(csrfName, getCsrfToken());

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const data = await response.json();
                        if (data.csrfHash) {
                            setCsrfToken(data.csrfHash);
                        }

                        if (data.success) {
                            const subtotalEl = row?.querySelector('.item-subtotal');
                            if (subtotalEl && typeof data.subtotal !== 'undefined') {
                                subtotalEl.textContent = formatINR(data.subtotal);
                            }
                            updateSummary(data);
                            notify('success', data.message || 'Cart updated.');
                        } else {
                            notify('info', data.message || 'Could not update quantity.');
                        }
                    } catch (err) {
                        form.submit();
                    }
                });
            });

            <?php foreach (['success', 'error', 'info'] as $type): ?>
                <?php if ($flash = session()->getFlashdata($type)): ?>
                    notify('<?= $type ?>', <?= json_encode(strip_tags($flash), JSON_UNESCAPED_UNICODE) ?>);
                <?php endif; ?>
            <?php endforeach; ?>
        });
    </script>
</body>

</html>