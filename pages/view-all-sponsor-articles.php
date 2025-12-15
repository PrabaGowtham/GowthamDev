<div class="row mt-3">
    <h4 class="heder-text fw-bold">Sponsor Articles</h4>
</div>
<div class="row mt-3">
    <?php
    $result = $dynamoDb->scan([
        'TableName' => 'medpro-sponsor-article',
    ]);
    $items = $result['Items'];
    foreach ($items as $getData) {
        $id = $getData['id']['S'];
        $name = $getData['title']['S'];
        $bloggerImg = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/sponsor-articles/$id.png";
        $date = $getData['date']['S'];

        // Check if the image exists, otherwise, use a default image
        $file_headers = @get_headers($bloggerImg);
        if ($file_headers[0] == 'HTTP/1.1 404 Not Found' || $file_headers[0] == 'HTTP/1.1 403 Forbidden') {
            $bloggerImg = "images/artical.jpg";
        }

        echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-2 pt-2">';
        echo "<a href='index.php?page=view-sponsor-article&id=$id' class='no-decoration'>";
        echo '<div class="card shadow-sm h-100 artical-card">';
        echo "<img src='$bloggerImg' class='card-img-top h-50' alt='Artical'>";
        echo '<div class="card-body d-flex flex-column">';
        echo "<h5 class='card-title card-title-align'>$name</h5>";
        echo '</div>';
        echo '</div>';
        echo "</a>";
        echo '</div>';
    }
    ?>
</div>