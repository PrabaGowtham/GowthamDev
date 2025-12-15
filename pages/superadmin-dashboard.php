<div class="row">
    <div class="col">
        <h4 class=" heder-text"> Hello , <?= $SESS_USER_NAME . ' ' . $SESS_USER_LAST_NAME ?>!</h4>
    </div>
    <hr>
</div>

<section class="section dashboard">
    <h3 class="heder-text fw-bold">Dashboard</h3>
    <!-- <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php?page=dashboard"><i class="bi bi-house-door"></i></a></li>
        <li class="breadcrumb-item active">Dashboard</li>
    </ol> -->
    <div class="row">
        <div class="col-xxl-3 col-md-3 col-sm-6">
            <a href="index.php?page=management-dashbord" class="no-decoration">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <img src="../images/manage.png">
                            </div>
                            <div class="col dashboard-decoration-sm">
                                management
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xxl-3 col-md-3 col-sm-6">
            <a href="index.php?page=publish-dashboard" class="no-decoration">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <img src="../images/publisher.png">
                            </div>
                            <div class="col dashboard-decoration">
                                Publishing
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xxl-3 col-md-3 col-sm-6">
            <a href="#" class="no-decoration">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <img src="../images/report.png">
                            </div>
                            <div class="col dashboard-decoration">
                                Reports
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xxl-3 col-md-3 col-sm-6">
            <a href="index.php?page=manage-settings" class="no-decoration">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <img src="../images/settings.png">
                            </div>
                            <div class="col dashboard-decoration">
                                Settings
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <?php

    function fetchItems(PDO $db, string $table, int $limit = 4): array
    {
        $stmt = $db->prepare("SELECT id, title, date FROM {$table} ORDER BY date DESC LIMIT :lim");
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $updates         = fetchItems($db, 'tbl_updates');
    $articles        = fetchItems($db, 'tbl_articles');
    $sponsorArticles = fetchItems($db, 'tbl_sponsor_articles');
    ?>

    <div class="row mt-3">
        <div class="col">
            <h4 class="heder-text fw-bold">Updates</h4>
        </div>
        <div class="col d-flex justify-content-end">
            <?php if ($updates): ?>
                <a href="index.php?page=view-all-updates">View More</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row mt-3">
        <?php if (!$updates): ?>
            <div class="alert alert-warning">No Updates are available</div>
        <?php else: ?>
            <?php foreach ($updates as $u):
                $id   = $u['id'];
                $name = htmlspecialchars($u['title']);
                $img  = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/blog-updates/$id.png";
                $imgAr = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/articles/$id.png";
                $h    = @get_headers($img);
                if (!$h || str_contains($h[0], '404') || str_contains($h[0], '403')) {
                    $h2 = @get_headers($imgAr);
                    $img = (!$h2 || str_contains($h2[0], '404') || str_contains($h2[0], '403')) ?
                        "images/artical.jpg" : $imgAr;
                }
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 pt-2">
                    <a href="index.php?page=view-update&id=<?= $id ?>" class="no-decoration">
                        <div class="card shadow-sm h-100 artical-card">
                            <img src="<?= $img ?>" class="card-img-top h-50" alt="Article">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title card-title-align"><?= $name ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Articles Section -->
    <div class="row mt-3">
        <div class="col">
            <h4 class="heder-text fw-bold">Articles</h4>
        </div>
        <div class="col d-flex justify-content-end">
            <?php if ($articles): ?>
                <a href="index.php?page=view-all-articles">View More</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row mt-3">
        <?php if (!$articles): ?>
            <div class="alert alert-warning">No Articles are available</div>
        <?php else: ?>
            <?php foreach ($articles as $a):
                $id   = $a['id'];
                $name = htmlspecialchars($a['title']);
                $img  = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/articles/$id.png";
                $h    = @get_headers($img);
                if (!$h || str_contains($h[0], '404') || str_contains($h[0], '403')) {
                    $img = "images/artical.jpg";
                }
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 pt-2">
                    <a href="index.php?page=view-article&id=<?= $id ?>" class="no-decoration">
                        <div class="card shadow-sm h-100 artical-card">
                            <img src="<?= $img ?>" class="card-img-top h-50" alt="Article">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title card-title-align"><?= $name ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Sponsor Articles Section -->
    <div class="row mt-3">
        <div class="col">
            <h4 class="heder-text fw-bold">Sponsor Articles</h4>
        </div>
        <div class="col d-flex justify-content-end">
            <?php if ($sponsorArticles): ?>
                <a href="index.php?page=view-all-sponsor-articles">View More</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row mt-3">
        <?php if (!$sponsorArticles): ?>
            <div class="alert alert-warning">No Sponsor Articles are available</div>
        <?php else: ?>
            <?php foreach ($sponsorArticles as $s):
                $id   = $s['id'];
                $name = htmlspecialchars($s['title']);
                $img  = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/sponsor-articles/$id.png";
                $h    = @get_headers($img);
                if (!$h || str_contains($h[0], '404') || str_contains($h[0], '403')) {
                    $img = "images/artical.jpg";
                }
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 pt-2">
                    <a href="index.php?page=view-sponsor-article&id=<?= $id ?>" class="no-decoration">
                        <div class="card shadow-sm h-100 artical-card">
                            <img src="<?= $img ?>" class="card-img-top h-50" alt="Article">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title card-title-align"><?= $name ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>