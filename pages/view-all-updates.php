<div class="row mt-3">
    <h4 class="heder-text fw-bold">Updates</h4>
</div>
<div class="row mt-3">
    <?php
    $result = $dynamoDb->scan([
        'TableName' => 'medpro-blogger',
    ]);
    $items = $result['Items'];
    foreach ($items as $getData) {
        $id = $getData['id']['S'];
        $name = $getData['title']['S'];
        $bloggerImg = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/blog-updates/$id.png";
        $bloggerImgAr = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/articles/$id.png";
        $date = $getData['date']['S'];

        // Check if the image exists, otherwise, use a default image
        $file_headers = @get_headers($bloggerImg);
        if ($file_headers[0] == 'HTTP/1.1 404 Not Found' || $file_headers[0] == 'HTTP/1.1 403 Forbidden') {
            $file_headersAr = @get_headers($bloggerImgAr);
            if ($file_headersAr[0] == 'HTTP/1.1 404 Not Found' || $file_headersAr[0] == 'HTTP/1.1 403 Forbidden') {
                $blogImg = "images/artical.jpg";
            } else {
                $blogImg = $bloggerImgAr;
            }
        }else{
            $blogImg = $bloggerImg;
        }

        echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-2 pt-2">';
        echo "<a href='index.php?page=view-update&id=$id' class='no-decoration'>";
        echo '<div class="card shadow-sm h-100 artical-card">';
        echo "<img src='$blogImg' class='card-img-top h-50' alt='Artical'>";
        echo '<div class="card-body d-flex flex-column">';
        echo "<h5 class='card-title card-title-align'>$name</h5>";
        echo '</div>';
        echo '</div>';
        echo "</a>";
        echo '</div>';
    }
    ?>
</div>