<?php
$pageTitle = 'Create Category';

require_once __DIR__ . '/includes/header.php';

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/admin-auth.php';



$pageStyles = [

    'assets/css/admin.css'

];

$category = new Category();

$validator = new Validator();

$upload = new Upload();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [

        'name' => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'seo_title' => trim($_POST['seo_title'] ?? ''),
        'meta_description' => trim($_POST['meta_description'] ?? ''),
        'status' => trim($_POST['status'] ?? 'active')

    ];

    $validator->validate($data, [

        'name' => 'required|min:3|max:100',

        'description' => 'required|min:10',

        'seo_title' => 'required|max:100',

        'meta_description' => 'required|max:255'

    ]);

    if ($category->nameExists($data['name'])) {

        $validator->addError(

            'name',

            'Category already exists.'

        );
    }

    $image = null;

    if (

        isset($_FILES['image']) &&

        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE

    ) {

        $image = $upload->upload(

            $_FILES['image'],

            ROOT_PATH . '/uploads/categories'

        );

        if (!$image) {

            $validator->addError(

                'image',

                $upload->getError()

            );
        }
    } else {

        $validator->addError(

            'image',

            'Please upload a category image.'

        );
    }

    if (!$validator->fails()) {

        $created = $category->create([

            'name' => $data['name'],

            'slug' => slugify($data['name']),

            'description' => $data['description'],

            'image' => $image,

            'status' => $data['status'],

            'seo_title' => $data['seo_title'],

            'meta_description' => $data['meta_description']

        ]);

        if ($created) {

            Session::flash(

                'success',

                'Category created successfully.'

            );

            redirect(

                BASE_URL . 'admin/categories.php'

            );
        }

        $validator->addError(

            'general',

            'Unable to create category.'

        );
    }

    $errors = $validator->errors();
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
                                    value="<?= old('name'); ?>">

                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    Description

                                </label>

                                <textarea
                                    name="description"
                                    rows="6"
                                    class="form-control"><?= old('description'); ?></textarea>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    SEO Title

                                </label>

                                <input
                                    type="text"
                                    name="seo_title"
                                    class="form-control"
                                    value="<?= old('seo_title'); ?>">

                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    Meta Description

                                </label>

                                <textarea
                                    name="meta_description"
                                    rows="4"
                                    class="form-control"><?= old('meta_description'); ?></textarea>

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
                                                <?= old('status', 'active') === 'active' ? 'selected' : ''; ?>>

                                                Active

                                            </option>

                                            <option
                                                value="inactive"
                                                <?= old('status') === 'inactive' ? 'selected' : ''; ?>>

                                                Inactive

                                            </option>

                                        </select>

                                    </div>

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

                                        Create Category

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