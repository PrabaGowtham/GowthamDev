<?php

// Sanitize GET values
$cid   = filter_input(INPUT_GET, 'id',    FILTER_VALIDATE_INT);
$cname = filter_input(INPUT_GET, 'cname', FILTER_SANITIZE_SPECIAL_CHARS);
$icon  = filter_input(INPUT_GET, 'icon',  FILTER_SANITIZE_SPECIAL_CHARS);

// Fetch all categories
$stmt = $db->query("SELECT id, catName, faIcon FROM tbl_categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Font-awesome options
$iconOptions = [
    'fa-solid fa-user'     => '&#xf007',
    'fa-solid fa-image'    => '&#xf03e',
    'fa-solid fa-envelope' => '&#xf0e0',
    'fa-solid fa-file'     => '&#xf15b'
];
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card card-raised shadow-10 mt-5 mb-5">
                <div class="card-body p-5">
                    <h5 class="mb-4">Edit Category</h5>

                    <div class="mb-3 row">
                        <label class="col-5 col-form-label">Category Name</label>
                        <div class="col-7">
                            <input type="text" id="categoryname" class="form-control"
                                   value="<?= htmlspecialchars($cname) ?>">
                            <input type="hidden" id="catid" value="<?= htmlspecialchars($cid) ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-5 col-form-label">Select Icon</label>
                        <div class="col-7">
                            <select class="form-select fa" id="icons">
                                <option value="">-- Select --</option>
                                <?php foreach ($iconOptions as $val => $unicode): ?>
                                    <option class="fa" value="<?= $val ?>"
                                        <?= $icon === $val ? 'selected' : '' ?>>
                                        <?= $unicode ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="text-center pt-3">
                        <button id="<?= htmlspecialchars($cid) ?>" class="btn btn-primary updatecat">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category List -->
    <div class="row">
        <?php foreach ($categories as $cat): ?>
            <div class="col-md-6 mb-3">
                <div class="card card-raised shadow-10">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between">
                            <strong><?= htmlspecialchars($cat['catName']) ?></strong>
                            <i class="<?= htmlspecialchars($cat['faIcon']) ?> fa" style="font-size:30px"></i>
                        </div>

                        <div class="mt-3 d-flex justify-content-end gap-2">
                            <a href="index.php?page=category-edit
                                    &icon=<?= urlencode($cat['faIcon']) ?>
                                    &id=<?= $cat['id'] ?>
                                    &cname=<?= urlencode($cat['catName']) ?>"
                               class="btn btn-sm btn-secondary">
                               <i class="fas fa-edit"></i>
                            </a>

                            <button class="btn btn-sm btn-danger deletecat"
                                    data-id="<?= $cat['id'] ?>">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Custom JS -->
<script src="js/custom/manage-category.js?v=<?= $cashClear ?>"></script>
