<?php

$pageTitle = 'Edit Product';

require_once __DIR__ . '/includes/header.php';


$db = (new Database())->connect();

$product = new Product($db);

$category = new Category();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if (!$id) {

    Session::flash(
        'error',
        'Invalid product.'
    );

    redirect(BASE_URL . 'admin/products.php');
}

$productData = $product->getById($id);

if (!$productData) {

    Session::flash(
        'error',
        'Product not found.'
    );

    redirect(BASE_URL . 'admin/products.php');
}

$inventory = $product->getInventory($id);

$galleryImages = $product->getGalleryImages($id);

$primaryImage = null;

foreach ($galleryImages as $image) {

    if ($image['is_primary']) {

        $primaryImage = $image;
        break;
    }
}

$categories = $category->getAll();

$validator = new Validator();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = $_POST;

    foreach ($data as $key => $value) {

        if (!is_array($value)) {
            $data[$key] = trim($value);
        }
    }
    $validator->validate($data, [

        'name'              => 'required|max:200',
        'sku'               => 'required|max:100',
        'short_description' => 'required|max:200',
        'description'       => 'required',
        'category_id'       => 'required',
        'price'             => 'required',
        'seo_title'         => 'required|max:100',
        'meta_description'  => 'required|max:100',
        'quantity'          => 'required',
        'low_stock_level'   => 'required',
        'brand'             => 'required|max:100'

    ]);

    if (

        !empty($data['name']) &&
        $product->nameExistsExcept($data['name'], $id)

    ) {

        $validator->addError(

            'name',
            'Product name already exists.'

        );
    }

    if (

        !empty($data['slug']) &&
        $product->slugExistsExcept(slugify($data['slug']), $id)

    ) {

        $validator->addError(

            'name',
            'Another product already uses this slug.'

        );
    }

    if (

        !empty($data['sku']) &&
        $product->skuExistsExcept($data['sku'], $id)

    ) {

        $validator->addError(

            'sku',
            'SKU already exists.'

        );
    }

    if (!$validator->fails()) {

        $data['id'] = $id;

        $data['featured'] = isset($_POST['featured']) ? 1 : 0;

        $data['track_inventory'] = isset($_POST['track_inventory']) ? 1 : 0;

        $data['primary_image'] = $_FILES['primary_image'];

        $data['gallery_images'] = $_FILES['gallery_images'];

        $data['delete_images'] = $_POST['delete_images'] ?? [];

        $data['primary_gallery'] = $_POST['primary_gallery'] ?? null;

        $data['sort_order'] = $_POST['sort_order'] ?? [];

        try {

            $db->beginTransaction();

            $product->update($data);

            $db->commit();

            Session::flash(

                'success',

                'Product updated successfully.'

            );

            redirect(

                BASE_URL . 'admin/products.php'

            );
        } catch (Throwable $e) {

            if ($db->inTransaction()) {

                $db->rollBack();
            }

            $validator->addError(

                'general',

                $e->getMessage()

            );
        }
    }

    $errors = $validator->errors();

    /*
    |--------------------------------------------------------------------------
    | Repopulate Data After Validation Failure
    |--------------------------------------------------------------------------
    */

    $productData = array_merge($productData, $data);

    $inventory['quantity'] = $data['quantity'];

    $inventory['low_stock_level'] = $data['low_stock_level'];
}

?>

<div class="dashboard-header">

    <div>

        <h2>Edit Product</h2>

        <p>

            Update an existing product.

        </p>

    </div>

</div>

<form method="post" enctype="multipart/form-data" action="<?= $_SERVER['PHP_SELF']; ?>?id=<?= $productData['id']; ?>">

    <input
        type="hidden"
        name="id"
        value="<?= $productData['id']; ?>">

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Basic Information

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Product Name

                    </label>

                    <input
                        name="name"
                        type="text"
                        class="form-control"
                        value="<?= sanitize($_POST['name'] ?? $productData['name']); ?>"
                        placeholder="Vitamin C Brightening Serum">

                    <?php if (isset($errors['name'])): ?>

                        <small class="text-danger">

                            <?= $errors['name']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            SKU

                        </label>

                        <input
                            type="text"
                            name="sku"
                            class="form-control"
                            value="<?= sanitize($_POST['sku'] ?? $productData['sku']); ?>"
                            placeholder="LUM-0001">

                        <?php if (isset($errors['sku'])): ?>

                            <small class="text-danger">

                                <?= $errors['sku']; ?>

                            </small>

                        <?php endif; ?>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Slug

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            readonly
                            value="<?= sanitize($productData['slug']); ?>">

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Short Description

                    </label>

                    <textarea
                        rows="3"
                        name="short_description"
                        class="form-control"><?= sanitize($_POST['short_description'] ?? $productData['short_description']); ?></textarea>

                    <?php if (isset($errors['short_description'])): ?>

                        <small class="text-danger">

                            <?= $errors['short_description']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <div>

                    <label class="form-label">

                        Full Description

                    </label>

                    <textarea
                        rows="8"
                        name="description"
                        class="form-control"><?= sanitize($_POST['description'] ?? $productData['description']); ?></textarea>

                    <?php if (isset($errors['description'])): ?>

                        <small class="text-danger">

                            <?= $errors['description']; ?>

                        </small>

                    <?php endif; ?>

                </div>

            </div>


            <!-- 
            
            ---------Images---------
             
            
            -->

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Product Images

                </h3>

                <div class="mb-5">

                    <label class="form-label">

                        Current Primary Image

                    </label>

                    <div class="text-center">

                        <img
                            src="<?= BASE_URL ?>uploads/products/<?= sanitize($primaryImage['image'] ?? 'default.png'); ?>"
                            class="img-fluid rounded border mb-3"
                            style="max-height:220px;">

                    </div>

                </div>

                <div class="upload-area text-center p-5 mb-4">

                    <i
                        data-lucide="image-plus"
                        class="mb-3"></i>

                    <h5>

                        Replace Primary Image

                    </h5>

                    <p>

                        Leave empty to keep the current primary image.

                    </p>

                    <input
                        type="file"
                        name="primary_image"
                        class="form-control mt-3">

                    <?php if (isset($errors['primary_image'])): ?>

                        <small class="text-danger">

                            <?= $errors['primary_image']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <hr class="my-5">

                <h5 class="mb-4">

                    Gallery Images

                </h5>

                <div class="gallery row g-4">


                    <?php foreach ($galleryImages as $image): ?>

                        <div class="col-md-4">

                            <div class="card h-100">

                                <img
                                    src="<?= BASE_URL ?>uploads/products/<?= sanitize($image['image']); ?>"
                                    class="card-img-top"
                                    style="height:180px;object-fit:cover;">

                                <div class="card-body">

                                    <div class="form-check mb-2">

                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="primary_gallery"
                                            value="<?= $image['id']; ?>"
                                            <?= $image['is_primary'] ? 'checked' : ''; ?>>

                                        <label class="form-check-label gallery-label">

                                            Primary Image

                                        </label>

                                    </div>

                                    <div class="form-check mb-3">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="delete_images[]"
                                            value="<?= $image['id']; ?>">

                                        <label class="form-check-label text-danger">

                                            Delete Image

                                        </label>

                                    </div>

                                    <input
                                        type="hidden"
                                        name="sort_order[<?= $image['id']; ?>]"
                                        value="<?= $image['sort_order']; ?>">

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

                <hr class="my-5">

                <div class="upload-area text-center p-5">

                    <i
                        data-lucide="image-plus"
                        class="mb-3"></i>

                    <h5>

                        Upload Additional Images

                    </h5>

                    <p>

                        Select one or multiple gallery images.

                    </p>

                    <input
                        type="file"
                        name="gallery_images[]"
                        class="form-control mt-3"
                        multiple>

                </div>

            </div>

            <div class="admin-card">

                <h3 class="mb-4">

                    SEO

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Meta Title

                    </label>

                    <input
                        name="seo_title"
                        type="text"
                        class="form-control"
                        value="<?= sanitize($_POST['seo_title'] ?? $productData['seo_title']); ?>">

                    <?php if (isset($errors['seo_title'])): ?>

                        <small class="text-danger">

                            <?= $errors['seo_title']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <div>

                    <label class="form-label">

                        Meta Description

                    </label>

                    <textarea
                        rows="4"
                        name="meta_description"
                        class="form-control"><?= sanitize($_POST['meta_description'] ?? $productData['meta_description']); ?></textarea>

                    <?php if (isset($errors['meta_description'])): ?>

                        <small class="text-danger">

                            <?= $errors['meta_description']; ?>

                        </small>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Pricing

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Price

                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        class="form-control"
                        value="<?= sanitize($_POST['price'] ?? $productData['price']); ?>">

                    <?php if (isset($errors['price'])): ?>

                        <small class="text-danger">

                            <?= $errors['price']; ?>

                        </small>

                    <?php endif; ?>

                </div>

            </div>

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Inventory

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Quantity in Stock

                    </label>

                    <input
                        type="number"
                        name="quantity"
                        class="form-control"
                        value="<?= sanitize($_POST['quantity'] ?? $inventory['quantity']); ?>">

                    <?php if (isset($errors['quantity'])): ?>

                        <small class="text-danger">

                            <?= $errors['quantity']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Low Stock Alert

                    </label>

                    <input
                        type="number"
                        name="low_stock_level"
                        class="form-control"
                        value="<?= sanitize($_POST['low_stock_level'] ?? $inventory['low_stock_level']); ?>">

                    <?php if (isset($errors['low_stock_level'])): ?>

                        <small class="text-danger">

                            <?= $errors['low_stock_level']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <div class="form-check form-switch">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="track_inventory"
                        value="1"
                        <?= (($_POST['track_inventory'] ?? $productData['track_inventory']) == 1) ? 'checked' : ''; ?>>

                    <label class="form-check-label">

                        Track Inventory

                    </label>

                </div>

            </div>

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Organization

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Category

                    </label>

                    <select
                        name="category_id"
                        class="form-select">

                        <option value="">Select Category</option>

                        <?php foreach ($categories as $cat): ?>

                            <option
                                value="<?= $cat['id']; ?>"
                                <?= (($_POST['category_id'] ?? $productData['category_id']) == $cat['id']) ? 'selected' : ''; ?>>

                                <?= sanitize($cat['name']); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?php if (isset($errors['category_id'])): ?>

                        <small class="text-danger">

                            <?= $errors['category_id']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Brand

                    </label>

                    <input
                        type="text"
                        name="brand"
                        class="form-control"
                        value="<?= sanitize($_POST['brand'] ?? $productData['brand']); ?>">

                    <?php if (isset($errors['brand'])): ?>

                        <small class="text-danger">

                            <?= $errors['brand']; ?>

                        </small>

                    <?php endif; ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Product Status

                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option
                            value="active"
                            <?= (($_POST['status'] ?? $productData['status']) == 'active') ? 'selected' : ''; ?>>

                            Active

                        </option>

                        <option
                            value="inactive"
                            <?= (($_POST['status'] ?? $productData['status']) == 'inactive') ? 'selected' : ''; ?>>

                            Inactive

                        </option>

                    </select>

                </div>

            </div>

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Shipping

                </h3>

                <div class="mb-3">

                    <label class="form-label">

                        Weight (kg)

                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="weight"
                        class="form-control"
                        value="<?= sanitize($_POST['weight'] ?? $productData['weight']); ?>">

                </div>

                <div class="row">

                    <div class="col-4">

                        <label class="form-label">

                            Length

                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="length"
                            class="form-control"
                            value="<?= sanitize($_POST['length'] ?? $productData['length']); ?>">

                    </div>

                    <div class="col-4">

                        <label class="form-label">

                            Width

                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="width"
                            class="form-control"
                            value="<?= sanitize($_POST['width'] ?? $productData['width']); ?>">

                    </div>

                    <div class="col-4">

                        <label class="form-label">

                            Height

                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="height"
                            class="form-control"
                            value="<?= sanitize($_POST['height'] ?? $productData['height']); ?>">

                    </div>

                </div>

            </div>

            <div class="admin-card">

                <div class="form-check form-switch mt-3">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="featured"
                        value="1"
                        <?= (($_POST['featured'] ?? $productData['featured']) == 1) ? 'checked' : ''; ?>>

                    <label class="form-check-label">

                        Featured Product

                    </label>

                </div>

                <br>

                <div class="d-grid gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary custom-btn">

                        <i data-lucide="save"></i>

                        Update Product

                    </button>

                </div>

            </div>

        </div>

    </div>

</form>

<?php

require_once __DIR__ . '/includes/footer.php';

?>