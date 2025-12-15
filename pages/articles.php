<?php
// Specify the name of the DynamoDB table to read from
$tableName = 'medpro-articles';
$a = 1;
// $idnew = filter_var($_POST['id'], FILTER_DEFAULT);
// Scan the table to retrieve all records
$result = $dynamoDb->scan([
    'TableName' => $tableName,
]);

//Output the records in a table format using Bootstrap 5

echo '<div class="d-grid gap-5 d-md-flex justify-content-md-end">';
echo '</div>';
echo '</a>';

// echo '<div class="d-grid gap-5 d-md-flex justify-content-md-end">';
// echo '<a href="index.php?page=create-article">';
// echo  '<button class="btn btn-primary me-md-2" type="button"><i class="fa fa-plus" style="font-size:18px"></i> Add</button>';
// echo '</div>';
// echo '</a>';

echo '</br>';
echo "<div class='card shadow'>";
echo "<div class='card-header background-primary fw-bold'>";
echo "View All Articles";
echo "</div>";
echo "<div class='card-body'>";
echo "<div class ='row mt-3'>";
echo '<table class="table table-striped" id="viewtable">';
echo '<thead>
         <tr>
         <th>#</th>
         <th>Date</th>
         <th>Title</th>
         <th>Recipient</th>
         <th></th>
         </tr>
     </thead>';
echo '<tbody>';
$items = $result['Items'];
usort($items, function ($a, $b) {
    $aPinStatus = isset($a['pinStatus']) ? $a['pinStatus']['S'] : null;
    $bPinStatus = isset($b['pinStatus']) ? $b['pinStatus']['S'] : null;

    // Prioritize pinned items first
    if ($aPinStatus === 'YES' && $bPinStatus !== 'YES') {
        return -1;
    } elseif ($aPinStatus !== 'YES' && $bPinStatus === 'YES') {
        return 1;
    }

    // Secondary sorting by registerDate in ascending order
    $aRegisterDate = isset($a['date']) ? strtotime($a['date']['S']) : 0;
    $bRegisterDate = isset($b['date']) ? strtotime($b['date']['S']) : 0;

    return $bRegisterDate <=> $aRegisterDate;  
});
foreach ($items as $item) {

    $id = $item['id']['S'];
    $title = $item['title']['S'];
    $body = $item['body']['S'];
    $date = $item['date']['S'];
    $category = $item['category']['S'];
    $pinStatus = $item['pinStatus']['S'];

    $step1 = str_replace(['[', ']'], '', $category);

    // Step 2: Remove double quotes "
    $checkcategory = str_replace('"', '', $step1);

    $finalcategory = str_replace(['0,', '0'], '', $checkcategory);

    $recipient = str_replace(',', '<br>', $finalcategory);

    if (array_key_exists('Type', $item)) {
        $Type = $item['Type']['S'];
        if ($Type == 'association') {
        } else {
            if ($body == '<p></p>') {
                $content = '-';
            } else {
                $remove_tag = strip_tags($body);
                $test = substr($remove_tag, 0, 200);
                $content = "$test ...";
            }
            $formatDate = date('d-m-Y', strtotime($item['date']['S']));

            echo '<tr>';
            echo '<td>' .  $a++ . '</td>';
            echo '<td>' . $formatDate . '</td>';
            if ($pinStatus == 'YES') {
                echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
            } else {
                echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
            }
            echo '<td>' . $recipient . '</td>';
            echo "<td>";
            echo "<div class='dropdown'>
                            <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                Action
                            </button>";
            echo "<div class='dropdown-menu'>";
            echo " <li><a class='dropdown-item ' href='index.php?page=update-article&id=$id'>Edit</a></li>";
            echo "<li><a class='dropdown-item ' href='index.php?page=article-banner&id=$id'>Change Banner</a></li>";
            echo "<li><a class='dropdown-item ' id='btnDeleteArticle' data-id=$id href='#'>Delete</a></li>";
            if ($pinStatus == 'YES') {
                echo "<li><a class='dropdown-item btnupdateunpin' href='#' id=$id>Unpin</a></li>";
            } else {
                echo "<li><a class='dropdown-item btnupdatepin' href='#' id=$id category='$category' title=' $title'>Pin</a></li>";
            }
            echo '</div>';
            echo '
                        </div>';
            echo "</td>";
            echo '</tr>';
        }
    } else {
        if ($body == '<p></p>') {
            $content = '-';
        } else {
            $remove_tag = strip_tags($body);
            $test = substr($remove_tag, 0, 200);
            $content = "$test ...";
        }

        echo '<tr>';
        echo '<td>' .  $a++ . '</td>';
        echo '<td>' . $item['date']['S'] . '</td>';
        if ($pinStatus == 'YES') {
            echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
        } else {
            echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
        }
        echo '<td>' . $recipient . '</td>';
        echo "<td>";
        echo "<div class='dropdown'>
    <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
        Action
    </button>";
        echo "<div class='dropdown-menu'>";
        echo " <li><a class='dropdown-item ' href='index.php?page=update-article&id=$id'>Edit</a></li>";
        echo "<li><a class='dropdown-item ' href='index.php?page=article-banner&id=$id'>Change Banner</a></li>";
        echo "<li><a class='dropdown-item ' id='btnDeleteArticle' data-id=$id href='#'>Delete</a></li>";
        if ($pinStatus == 'YES') {
            echo "<li><a class='dropdown-item btnupdateunpin' href='#' id=$id>Unpin</a></li>";
        } else {
            echo "<li><a class='dropdown-item btnupdatepin' href='#' id=$id category='$category' title=' $title'>Pin</a></li>";
        }
        echo '</div>';
        echo '
</div>';
        echo "</td>";
        echo '</tr>';
    }
}

echo '</tbody>';
echo '</table>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';


?>

<style>
    p {
        text-align: justify;
        text-justify: inter-word;
    }
</style>



<!-- Custom JS -->
<script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/sponsor-article.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/sponsor-article-update.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/article-delete.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->