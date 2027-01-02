<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WISHLIST</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>" id="csrf-meta">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            padding-top: 80px;
            background-color: #f8f9fa;
        }

        .wishlist-card {
            border: 0;
            border-radius: 12px;
        }

        .wishlist-img {
            width: 76px;
            height: 76px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }

        .wishlist-desc {
            max-width: 420px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .row-removing {
            opacity: 0;
            transform: translateX(18px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        /* Place SweetAlert2 top-end toast below fixed navbar */
        .swal2-container.swal2-top-end {
            top: 76px !important;
            right: 16px !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm border-bottom border-secondary border-opacity-25 py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
            <span>WISHLIST &amp; COLLECTIONS</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="ms-auto d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                <a href="<?= site_url('/') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 fw-medium">
                    Back to Products
                </a>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light text-dark rounded-pill px-3 py-2 fw-medium dropdown-toggle d-flex align-items-center gap-1" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span><?= session()->get('users_id') ? esc(session()->get('users_name')) : 'Account' ?></span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <?php if (session()->get('users_id')): ?>
                            <li>
                                <span class="dropdown-item-text text-muted small">
                                    Signed in as <strong><?= esc(session()->get('users_name')) ?></strong>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        Logout
                                    </button>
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
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-0">My Wishlist</h3>
            <small class="text-muted">Saved items you want to revisit later</small>
        </div>
        <span class="badge bg-dark fs-6 px-3 py-2 rounded-pill">
            Total Items: <span id="wishlistCount"><?= esc($wishlistCount ?? count($products ?? [])) ?></span>
        </span>
    </div>

    <div class="card shadow-sm wishlist-card">
        <div class="card-body p-0">
            <div id="wishlistContent">
                <?php if (!empty($products)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th class="pe-4 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody id="wishlistTableBody">
                                <?php foreach ($products as $product): ?>
                                    <?php
                                        $imgPath = $product['products_imageaddress'] ?? '';

                                        $imgSrc = preg_match('/^https?:\/\//i', $imgPath)
                                            ? $imgPath
                                            : (!empty($imgPath)
                                                ? base_url(ltrim($imgPath, '/'))
                                                : 'https://placehold.co/400x300?text=No+Image');

                                        $priceVal = is_numeric($product['products_price'] ?? null)
                                            ? number_format((float) $product['products_price'], 2)
                                            : esc($product['products_price'] ?? '0.00');
                                    ?>
                                    <tr id="product-<?= esc($product['products_id']) ?>">
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= esc($imgSrc) ?>"
                                                    alt="<?= esc($product['products_name']) ?>"
                                                    class="wishlist-img"
                                                    onerror="this.onerror=null;this.src='https://placehold.co/400x300?text=No+Image';">
                                                <div class="fw-semibold text-dark">
                                                    <?= esc($product['products_name']) ?>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-3">
                                            <p class="text-muted small mb-0 wishlist-desc">
                                                <?= esc($product['products_description']) ?>
                                            </p>
                                        </td>

                                        <td class="py-3 fw-bold text-dark">
                                            ₹<?= $priceVal ?>
                                        </td>

                                        <td class="pe-4 py-3 text-end">
                                            <form
                                                action="<?= site_url('wishlist/remove/' . $product['products_id']) ?>"
                                                method="post"
                                                class="remove-form d-inline m-0">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-danger btn-sm px-3 remove-btn">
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
                    <div class="text-center py-5 px-3">
                        <h5 class="text-muted mb-2">Your wishlist is empty.</h5>
                        <p class="text-muted small mb-4">Explore our products and tap wishlist to save your favorites here.</p>
                        <a href="<?= site_url('/') ?>" class="btn btn-dark px-4">Explore Products</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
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

function showMessage(message, type = 'success') {
    const iconMap = {
        success: 'success',
        danger: 'error',
        error: 'error',
        info: 'info',
        warning: 'warning'
    };

    notify(iconMap[type] || 'info', message);
}

function getCsrfToken() {
    return csrfMeta ? csrfMeta.getAttribute('content') : '';
}

function updateCsrfToken(data) {
    if (!data || !data.csrfHash) return;

    if (csrfMeta) {
        csrfMeta.setAttribute('content', data.csrfHash);
    }

    document.querySelectorAll(`input[name="${csrfName}"]`).forEach(input => {
        input.value = data.csrfHash;
    });
}

function renderEmptyWishlist() {
    const container = document.getElementById('wishlistContent');
    if (!container) return;

    container.innerHTML = `
        <div class="text-center py-5 px-3">
            <h5 class="text-muted mb-2">Your wishlist is empty.</h5>
            <p class="text-muted small mb-4">Browse products and tap wishlist to save your favorites here.</p>
            <a href="<?= site_url('/') ?>" class="btn btn-dark px-4">Explore Products</a>
        </div>
    `;
}

document.addEventListener('DOMContentLoaded', function() {
    <?php foreach (['success', 'error', 'info'] as $type): ?>
        <?php if ($flash = session()->getFlashdata($type)): ?>
            showMessage(<?= json_encode(strip_tags($flash), JSON_UNESCAPED_UNICODE) ?>, '<?= $type ?>');
        <?php endif; ?>
    <?php endforeach; ?>
});

document.addEventListener('submit', async function(event) {
    const form = event.target.closest('.remove-form');
    if (!form) return;

    event.preventDefault();
    event.stopPropagation();

    const button = form.querySelector('button[type="submit"]');
    if (!button || button.disabled) return;

    const row = form.closest('tr');
    const formData = new FormData(form);
    formData.set(csrfName, getCsrfToken());

    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Removing';

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();
        updateCsrfToken(data);

        if (!response.ok || data.success !== true) {
            throw new Error(data.message || 'Unable to remove product.');
        }

        const currentCountEl = document.getElementById('wishlistCount');
        const currentCountNum = Math.max(0, Number(currentCountEl?.textContent || 0) - 1);
        const nextCount = typeof data.count !== 'undefined' ? Number(data.count) : currentCountNum;

        if (currentCountEl) {
            currentCountEl.textContent = nextCount;
        }

        if (row) {
            row.classList.add('row-removing');
            setTimeout(() => {
                row.remove();
                const remainingRows = document.querySelectorAll('#wishlistTableBody tr').length;
                if (nextCount === 0 || remainingRows === 0) {
                    renderEmptyWishlist();
                }
            }, 250);
        } else if (nextCount === 0) {
            renderEmptyWishlist();
        }

        showMessage(data.message || 'Product removed from wishlist.', 'info');
    } catch (error) {
        button.disabled = false;
        button.textContent = 'Remove';
        showMessage(error.message || 'Something went wrong while removing item.', 'error');
    }
});
</script>

</body>
</html>