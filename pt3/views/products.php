<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your card game products</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a card game product</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="e.g. CG001"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : '' ?>"
                        <?= isset($aproduct) ? 'readonly' : '' ?> required>
                    <div class="invalid-feedback">
                        Please enter the product ID.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the product name.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="price" class="form-label">Price (RM) <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="e.g. 25.00"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : '' ?>"
                        required min="0" step="0.01">
                    <div class="invalid-feedback">
                        Please enter a valid price (0 or more).
                    </div>
                </div>

                <!-- Category (dropdown) -->
                <div class="col-md-3">
                    <label for="category" class="form-label">
                        Category <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <?php
                    $categories = [
                        'Strategy',
                        'Party',
                        'Family & Classic',
                        'Bluffing & Deduction',
                        'Speed & Reaction',
                        'Cooperative',
                        'Set Collection'
                    ];
                    $selectedCategory = $aproduct['fld_product_category'] ?? '';
                    ?>
                    <select name="category" id="category" class="form-select" required>
                        <option value="" <?= $selectedCategory === '' ? 'selected' : '' ?> disabled>Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"
                                <?= $selectedCategory === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        Please select a category.
                    </div>
                </div>

                <!-- Number of Players (min & max) -->
                <div class="col-md-3">
                    <label for="min_players" class="form-label">Min Players <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="min_players" id="min_players" type="number" class="form-control" placeholder="e.g. 2"
                        min="1" max="20"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_min_players']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter minimum players (1 to 20).
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="max_players" class="form-label">Max Players <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="max_players" id="max_players" type="number" class="form-control" placeholder="e.g. 6"
                        min="1" max="20"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_max_players']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter maximum players (1 to 20).
                    </div>
                </div>

                <!-- Age Rating (dropdown) -->
                <div class="col-md-3">
                    <label for="age_rating" class="form-label">
                        Age Rating <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <?php
                    $ageRatings = ['4+', '6+', '7+', '8+', '9+', '10+', '12+', '14+'];
                    $selectedAge = $aproduct['fld_product_age_rating'] ?? '';
                    ?>
                    <select name="age_rating" id="age_rating" class="form-select" required>
                        <option value="" <?= $selectedAge === '' ? 'selected' : '' ?> disabled>Select Age Rating</option>
                        <?php foreach ($ageRatings as $age): ?>
                            <option value="<?= htmlspecialchars($age) ?>"
                                <?= $selectedAge === $age ? 'selected' : '' ?>>
                                <?= htmlspecialchars($age) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        Please select an age rating.
                    </div>
                </div>

                <!-- Play Time -->
                <div class="col-md-3">
                    <label for="play_time" class="form-label">Play Time (minutes) <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="play_time" id="play_time" type="number" class="form-control" placeholder="e.g. 30"
                        min="5" step="5"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_play_time']) : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter a valid play time (minimum 5 minutes, in steps of 5).
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : '' ?>"
                        required min="0">
                    <div class="invalid-feedback">
                        Please enter a quantity (0 or more).
                    </div>
                </div>

                <div class="col-md-9">
                    <label for="product_image" class="form-label">Image Path <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_image" id="product_image" type="text" class="form-control" placeholder="e.g. images/1_UnoBiasa.jpg"
                        value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_image'] ?? '') : '' ?>" required>
                    <div class="invalid-feedback">
                        Please enter the image path.
                    </div>
                </div>

                <!-- Description (textarea) -->
                <div class="col-12">
                    <label for="description" class="form-label">Description <span class="text-danger" aria-hidden="true">*</span></label>
                    <textarea name="description" id="description" class="form-control" rows="4"
                        placeholder="Describe the game, what's inside the box, and how it plays"
                        required><?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_description']) : '' ?></textarea>
                    <div class="invalid-feedback">
                        Please enter a product description.
                    </div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num"
                    value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
            <?php endif; ?>
            <div>
                <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i><?= isset($aproduct) ? 'Cancel' : 'Clear' ?>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= is_array($products) ? count($products) : 0 ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price (RM)</th>
                        <th>Category</th>
                        <th>Players</th>
                        <th>Age</th>
                        <th>Time</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['fld_product_num']) ?></td>
                                <td><?= htmlspecialchars($product['fld_product_name']) ?></td>
                                <td>RM <?= number_format((float)$product['fld_product_price'], 2) ?></td>
                                <td><?= htmlspecialchars($product['fld_product_category']) ?></td>
                                <td>
                                    <?= htmlspecialchars($product['fld_product_min_players']) ?>-<?= htmlspecialchars($product['fld_product_max_players']) ?>
                                </td>
                                <td><?= htmlspecialchars($product['fld_product_age_rating']) ?></td>
                                <td><?= htmlspecialchars($product['fld_product_play_time']) ?> min</td>
                                <td><?= htmlspecialchars($product['fld_product_quantity']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>productcontroller/edit/<?= urlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-info text-white" title="Preview Image"
                                        data-bs-toggle="modal" data-bs-target="#imageModal"
                                        data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                                        data-product="<?= htmlspecialchars($product['fld_product_num'] . ' - ' . $product['fld_product_name']) ?>">
                                        <i class="bi bi-image"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>productcontroller/delete/<?= urlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-danger" title="Delete"
                                        onclick="return confirm('Are you sure to delete this product?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Product Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product image" class="img-fluid rounded">
                <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageModal = document.getElementById('imageModal');
        if (!imageModal) return;

        imageModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget; // the button that opened the modal
            const imageFile = button.getAttribute('data-image');
            const productLabel = button.getAttribute('data-product');

            const modalImage = document.getElementById('modalImage');
            const modalNoImage = document.getElementById('modalNoImage');
            const modalTitle = document.getElementById('imageModalLabel');

            modalTitle.textContent = productLabel || 'Product Image';

            if (imageFile && imageFile.trim() !== '') {
                const cleanPath = imageFile.trim().replace(/^\/+/, '');
                modalImage.src = cleanPath.startsWith('images/') ?
                    '<?= BASE_URL ?>' + cleanPath :
                    '<?= BASE_URL ?>images/' + cleanPath;
                modalImage.alt = productLabel || 'Product image';
                modalImage.classList.remove('d-none');
                modalNoImage.classList.add('d-none');
            } else {
                modalImage.src = '';
                modalImage.classList.add('d-none');
                modalNoImage.classList.remove('d-none');
            }
        });
    });
</script>

<?php if (!empty($flash)): ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="productToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toastEl = document.getElementById('productToast');
            if (toastEl) {
                const toast = new bootstrap.Toast(toastEl, {
                    autohide: true,
                    delay: 4000
                });
                toast.show();
            }
        });
    </script>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>