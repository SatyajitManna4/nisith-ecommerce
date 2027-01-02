<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PRODUCTS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>" id="csrf-meta">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 80px;
            background-color: #f8f9fa;
        }

        
        .swal2-container.swal2-top-end {
            margin-top: 72px;
        }

        .product-card {
            border: 0;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.08) !important;
        }

        .product-img-wrap {
            height: 225px;
            width: 100%;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            border-bottom: 1px solid #f1f3f5;
        }

        .product-img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .product-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.7em;
        }

        .btn-wishlist-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            flex-shrink: 0;
            transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
        }

        .btn-wishlist-circle:hover:not(:disabled) {
            transform: scale(1.06);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm border-bottom border-secondary border-opacity-25 py-2">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <span>PRODUCT LIST</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="ms-auto d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                    <a href="<?= site_url('cart') ?>" id="nav-cart-link" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 fw-medium">
                        CART
                        <span id="cart-count" class="badge bg-danger rounded-pill ms-1 <?= (($cartItemsCount ?? 0) > 0) ? '' : 'd-none' ?>">
                            <?= esc($cartItemsCount ?? 0) ?>
                        </span>
                    </a>
                    <a href="<?= site_url('wishlist') ?>" id="nav-wishlist-link" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 fw-medium">
                        Wishlist
                        <span id="wishlist-count" class="badge bg-danger rounded-pill ms-1 <?= (($wishlistCount ?? 0) > 0) ? '' : 'd-none' ?>">
                            <?= esc($wishlistCount ?? 0) ?>
                        </span>
                    </a>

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

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">Featured Products</h3>
                <small class="text-muted">Explore items and add favorites to your cart or wishlist</small>
            </div>
        </div>

        <div class="row g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <?php
                    $productId = (int) $product['products_id'];
                    $imgPath = $product['products_imageaddress'] ?? '';
                    $imgSrc = preg_match('/^https?:\/\//i', $imgPath) ? $imgPath : base_url(ltrim($imgPath, '/'));
                    $isWishlisted = in_array($productId, $wishlistedIds ?? [], true);
                    $priceFormatted = is_numeric($product['products_price'] ?? null)
                        ? number_format((float) $product['products_price'], 2)
                        : esc($product['products_price'] ?? '0.00');
                    ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card h-100 shadow-sm product-card">
                            <div class="product-img-wrap">
                                <img src="<?= esc($imgSrc) ?>"
                                    class="product-img"
                                    alt="<?= esc($product['products_name']) ?>"
                                    onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=No+Image';">
                            </div>

                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title fw-semibold mb-2"><?= esc($product['products_name']) ?></h5>
                                <p class="card-text text-muted small product-desc mb-3"><?= esc($product['products_description']) ?></p>

                                <div class="mt-auto pt-2">
                                    <div class="fs-5 fw-bold text-dark mb-3">₹<?= $priceFormatted ?></div>

                                    <div class="d-flex align-items-center gap-2">
                                        <form action="<?= site_url('cart/add/' . $productId) ?>" method="post" class="flex-grow-1 m-0 ajax-cart-form">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-dark w-100 d-flex align-items-center justify-content-center gap-2 py-2 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                                                </svg>
                                                <span>Add to Cart</span>
                                            </button>
                                        </form>

                                        <form action="<?= site_url(($isWishlisted ? 'wishlist/toggleremove/' : 'wishlist/add/') . $productId) ?>"
                                            method="post"
                                            class="m-0 ajax-wishlist-form"
                                            data-product-id="<?= $productId ?>"
                                            data-wishlisted="<?= $isWishlisted ? '1' : '0' ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                class="btn btn-wishlist-circle <?= $isWishlisted ? 'btn-danger' : 'btn-outline-secondary' ?>"
                                                title="<?= $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' ?>"
                                                aria-label="<?= $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' ?>">
                                                <?php if ($isWishlisted): ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z" />
                                                    </svg>
                                                <?php else: ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z" />
                                                    </svg>
                                                <?php endif; ?>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm text-center py-5">
                        <div class="card-body">
                            <h5 class="text-muted mb-0">No products found!</h5>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfName = '<?= csrf_token() ?>';
            const csrfMeta = document.getElementById('csrf-meta');
            const baseUrl = '<?= rtrim(site_url(), '/') ?>';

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
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            function getCsrfToken() {
                return csrfMeta ? csrfMeta.getAttribute('content') : '';
            }

            function setCsrfToken(newToken) {
                if (!newToken) return;
                if (csrfMeta) csrfMeta.setAttribute('content', newToken);
                document.querySelectorAll(`input[name="${csrfName}"]`).forEach((input) => {
                    input.value = newToken;
                });
            }

            function setBadgeCount(elementId, count) {
                const badge = document.getElementById(elementId);
                if (!badge || typeof count === 'undefined') return;
                const num = Number(count);
                badge.textContent = num;
                badge.classList.toggle('d-none', num <= 0);
            }

            function renderHeartSvg(filled) {
                if (filled) {
                    return `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z" />
                    </svg>`;
                }
                return `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                    <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z" />
                </svg>`;
            }

            document.querySelectorAll('.ajax-cart-form').forEach((form) => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    const btn = form.querySelector('button[type="submit"]');
                    if (!btn || btn.disabled) return;

                    const formData = new FormData(form);
                    formData.set(csrfName, getCsrfToken());
                    btn.disabled = true;

                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        if (data.csrfHash) setCsrfToken(data.csrfHash);

                        if (res.ok && data.success) {
                            setBadgeCount('cart-count', data.cartCount);
                            notify('success', data.message || 'Product added to cart.');
                        } else {
                            notify('info', data.message || 'Could not add product to cart.');
                        }
                    } catch (err) {
                        form.submit();
                        return;
                    } finally {
                        btn.disabled = false;
                    }
                });
            });

            document.querySelectorAll('.ajax-wishlist-form').forEach((form) => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    const btn = form.querySelector('button[type="submit"]');
                    if (!btn || btn.disabled) return;

                    const productId = form.dataset.productId;
                    const currentlyWishlisted = form.dataset.wishlisted === '1';
                    const formData = new FormData(form);
                    formData.set(csrfName, getCsrfToken());
                    btn.disabled = true;

                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        if (data.csrfHash) setCsrfToken(data.csrfHash);

                        if (res.ok && data.success) {
                            const nextWishlisted = !currentlyWishlisted;
                            form.dataset.wishlisted = nextWishlisted ? '1' : '0';
                            form.action = `${baseUrl}/${nextWishlisted ? 'wishlist/toggleremove' : 'wishlist/add'}/${productId}`;

                            btn.classList.toggle('btn-danger', nextWishlisted);
                            btn.classList.toggle('btn-outline-secondary', !nextWishlisted);
                            btn.title = nextWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist';
                            btn.setAttribute('aria-label', btn.title);
                            btn.innerHTML = renderHeartSvg(nextWishlisted);

                            setBadgeCount('wishlist-count', data.count);
                            notify(
                                nextWishlisted ? 'success' : 'info',
                                data.message || (nextWishlisted ? 'Added to wishlist.' : 'Removed from wishlist.')
                            );
                        } else {
                            notify('error', data.message || 'Could not update wishlist.');
                        }
                    } catch (err) {
                        form.submit();
                        return;
                    } finally {
                        btn.disabled = false;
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