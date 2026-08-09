<?php

$pageTitle = 'Add Product';

require_once __DIR__ . '/includes/header.php';


$db = (new Database())->connect();

$product = new Product($db);

$category = new Category();

$categories = $category->getAll();

$validator = new Validator();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = array_map('trim', $_POST);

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

    if (empty($_FILES['primary_image']['name'])) {

        $validator->addError(
            'primary_image',
            'Primary image is required.'
        );
    }

    if (
        !empty($data['name']) &&
        $product->nameExists($data['name'])
    ) {

        $validator->addError(
            'name',
            'Product name already exists.'
        );
    }

    if (
        !empty($data['name']) &&
        $product->slugExists(slugify($data['name']))
    ) {

        $validator->addError(
            'name',
            'Another product already uses this slug.'
        );
    }

    if (
        !empty($data['sku']) &&
        $product->skuExists($data['sku'])
    ) {

        $validator->addError(
            'sku',
            'SKU already exists.'
        );
    }

    if (!$validator->fails()) {

        $data['featured'] = isset($_POST['featured']) ? 1 : 0;

        $data['track_inventory'] = isset($_POST['track_inventory']) ? 1 : 0;

        $data['primary_image'] = $_FILES['primary_image'];

        $data['gallery_images'] = $_FILES['gallery_images'];

        try {

            $db->beginTransaction();

            $product->create($data);

            $db->commit();

            Session::flash(
                'success',
                'Product created successfully.'
            );

            redirect(
                BASE_URL . 'admin/products.php'
            );
        } catch (Throwable $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            die('<pre>' .
                $e->getMessage() .
                "\n\n" .
                $e->getTraceAsString() .
                '</pre>');
        }
    }
}

$errors = $validator->errors();
?>

<div class="dashboard-header">

    <div>

        <h2>Add Product</h2>

        <p>

            Create a new product for your store.

        </p>

    </div>

</div>

<form method="post" enctype="multipart/form-data" action="<?= $_SERVER['PHP_SELF'] ?>">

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
                        value="<?= sanitize($_POST['name'] ?? ''); ?>"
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
                            value="<?= sanitize($_POST['sku'] ?? ''); ?>"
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
                            value="<?= isset($_POST['name']) ? slugify($_POST['name']) : ''; ?>"
                            placeholder="Generated Automatically">



                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Short Description

                    </label>

                    <textarea
                        rows="3"
                        name="short_description"
                        class="form-control"><?= sanitize($_POST['short_description'] ?? ''); ?></textarea>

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
                        class="form-control"><?= sanitize($_POST['description'] ?? ''); ?></textarea>

                    <?php if (isset($errors['description'])): ?>

                        <small class="text-danger">

                            <?= $errors['description']; ?>

                        </small>

                    <?php endif; ?>

                </div>

            </div>

            <div class="admin-card mb-4">

                <h3 class="mb-4">

                    Product Images

                </h3>

                <div class="upload-area text-center p-5">

                    <i
                        data-lucide="image-plus"
                        class="mb-3"></i>

                    <h5>

                        Drag & Primary Image

                    </h5>

                    <p>

                        or click to upload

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
                <div class="upload-area text-center p-5">

                    <i
                        data-lucide="image-plus"
                        class="mb-3"></i>

                    <h5>

                        Drag & Drop Images

                    </h5>

                    <p>

                        or click to upload

                    </p>

                    <input
                        name="gallery_images[]"
                        multiple
                        type="file"
                        class="form-control mt-3">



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
                        value="<?= sanitize($_POST['seo_title'] ?? ''); ?>">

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
                        class="form-control"><?= sanitize($_POST['meta_description'] ?? ''); ?></textarea>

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
                        name="price"
                        class="form-control"
                        value="<?= sanitize($_POST['price'] ?? ''); ?>">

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
                        value="<?= sanitize($_POST['quantity'] ?? 0); ?>">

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
                        value="<?= sanitize($_POST['low_stock_level'] ?? 5); ?>">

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
                        <?= isset($_POST['track_inventory']) ? 'checked' : 'checked'; ?>>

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
                                <?= (($_POST['category_id'] ?? '') == $cat['id']) ? 'selected' : ''; ?>>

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
                        value="<?= sanitize($_POST['brand'] ?? ''); ?>"
                        placeholder="Luméra">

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
                            <?= (($_POST['status'] ?? '') == 'active') ? 'selected' : ''; ?>>

                            Active

                        </option>

                        <option
                            value="inactive"
                            <?= (($_POST['status'] ?? '') == 'inactive') ? 'selected' : ''; ?>>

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
                        value="<?= sanitize($_POST['weight'] ?? ''); ?>">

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
                            value="<?= sanitize($_POST['length'] ?? ''); ?>">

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
                            value="<?= sanitize($_POST['width'] ?? ''); ?>">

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
                            value="<?= sanitize($_POST['height'] ?? ''); ?>">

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
                        <?= isset($_POST['featured']) ? 'checked' : ''; ?>>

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

                        Publish Product

                    </button>


                </div>

            </div>

        </div>

    </div>

</form>

<?php

require_once __DIR__ . '/includes/footer.php';

?>