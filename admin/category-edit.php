<?php
$pageTitle = 'Edit Category';

require_once __DIR__ . '/includes/header.php';

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/admin-auth.php';



$pageStyles = [

    'assets/css/admin.css'

];

$category = new Category();

$id = (int) ($_GET['id'] ?? 0);

$item = $category->find($id);

if (!$item) {

    Session::flash(
        'error',
        'Category not found.'
    );

    redirect(BASE_URL . 'admin/categories.php');
}

$validator = new Validator();

$upload = new Upload();

$errors = Session::flash('errors') ?? [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($category->update($id, $_POST, $_FILES['image'])) {

        Session::flash(
            'success',
            'Category updated successfully.'
        );

        redirect(BASE_URL . 'admin/categories.php');
    }
}

?>

<div class="admin-content">

    <div class="container-fluid">

        <div class="page-header mb-4">

            <h2>

                Create Category

            </h2>

            <p>

                Create a new product category.

            </p>

        </div>

        <?php if (Session::flash('success')) : ?>

            <div class="alert alert-success">

                <?= Session::flash('success'); ?>

            </div>

        <?php endif; ?>

        <?php if (!empty($errors)) : ?>

            <div class="alert alert-danger">

                <ul class="mb-0">

                    <?php foreach ($errors as $error) : ?>

                        <?php if (is_array($error)) : ?>

                            <?php foreach ($error as $message) : ?>

                                <li><?= $message; ?></li>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <li><?= $error; ?></li>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <div class="admin-card shadow-sm">

            <div class="card-body">

                <form

                    method="POST"

                    enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-lg-8">

                            <div class="mb-4">

                                <label class="form-label">

                                    Category Name

                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="<?= sanitize($item['name']); ?>"">

                            </div>

                            <div class=" mb-4">

                                <label class="form-label">

                                    Description

                                </label>

                                <textarea
                                    name="description"
                                    rows="6"
                                    class="form-control"><?= sanitize($item['description']); ?></textarea>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    SEO Title

                                </label>

                                <input
                                    type="text"
                                    name="seo_title"
                                    class="form-control"
                                    value="<?= sanitize($item['seo_title']); ?>">

                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    Meta Description

                                </label>

                                <textarea
                                    name="meta_description"
                                    rows="4"
                                    class="form-control"><?= sanitize($item['meta_description']); ?></textarea>

                            </div>

                        </div>

                        <div class="col-lg-4">

                            <div class="card border-0 shadow-sm mb-4">

                                <div class="card-header">

                                    Publish

                                </div>

                                <div class="card-body">

                                    <div class="mb-3">

                                        <label class="form-label">

                                            Status

                                        </label>

                                        <select
                                            name="status"
                                            class="form-select">

                                            <option
                                                value="active"
                                                <?= $item['status'] == 'active' ? 'selected' : ''; ?>>

                                                Active

                                            </option>

                                            <option
                                                value="inactive"
                                                <?= $item['status'] == 'inactive' ? 'selected' : ''; ?>>

                                                Hidden

                                            </option>

                                        </select>

                                    </div>

                                    <?php if (!empty($item['image'])) : ?>

                                        <div class="mb-3">

                                            <img

                                                src="<?= BASE_URL ?>uploads/categories/<?= $item['image']; ?>"

                                                class="img-thumbnail"

                                                style="max-width:180px;">

                                        </div>

                                    <?php endif; ?>
                                    <div class="mb-3">

                                        <label class="form-label">

                                            Category Image

                                        </label>

                                        <input
                                            type="file"
                                            name="image"
                                            class="form-control">

                                        <small class="text-muted">

                                            JPG, PNG or WEBP. Maximum 5MB.

                                        </small>

                                    </div>

                                    <hr>

                                    <button
                                        type="submit"
                                        class="btn btn-dark w-100">

                                        <i class="fa-solid fa-folder-plus me-2"></i>

                                        Update Category

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php require_once __DIR__ . '/includes/scripts.php'; ?>