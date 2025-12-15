<?php
// Assuming you have a PDO connection in $db
// e.g. $db = new PDO('mysql:host=localhost;dbname=yourdb;charset=utf8', 'username', 'password');

$a = 1;

// Fetch all bloggers
$stmt = $db->prepare("SELECT * FROM tbl_blogger ORDER BY 
    CASE WHEN pinStatus = 'YES' THEN 0 ELSE 1 END, 
    date DESC
");
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo '<div class="d-grid gap-5 d-md-flex justify-content-md-end"></div>';
echo '<br>';
echo "<div class='card shadow'>";
echo "<div class='card-header background-primary fw-bold'>View Updates</div>";
echo "<div class='card-body'>";
echo "<div class='row mt-3'>";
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

foreach ($items as $item) {
    $id = $item['id'];
    $title = $item['title'];
    $body = $item['body'];
    $date = $item['date'];
    $dateWithoutTime = date('d-m-Y', strtotime($date));
    $category = json_decode($item['category'], true); // convert JSON to array
    $pinStatus = $item['pinStatus'];

    // Format recipient
    if (is_array($category)) {
        $recipient = implode('<br>', $category);
    } else {
        $recipient = '-';
    }

    // Prepare content preview
    if (empty(strip_tags($body))) {
        $content = '-';
    } else {
        $remove_tag = strip_tags($body);
        $test = substr($remove_tag, 0, 200);
        $content = "$test <strong style='font-size:14px;'>See More</strong>";
    }

    echo '<tr>';
    echo '<td>' . $a++ . '</td>';
    echo '<td>' . $dateWithoutTime . '</td>';

    if ($pinStatus == 'YES') {
        echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $title . '</strong></td>';
    } else {
        echo '<td><strong>' . $title . '</strong></td>';
    }

    echo '<td>' . $recipient . '</td>';

    // Action dropdown
    echo "<td>
        <div class='dropdown'>
            <button class='btn btn-primary btn-sm dropdown-toggle' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
                Action
            </button>
            <div class='dropdown-menu'>
                <li><a class='dropdown-item' href='index.php?page=blogger-edit&id=$id'>Edit</a></li>
                <li><a class='dropdown-item' href='index.php?page=banner-change&id=$id'>Change Banner</a></li>
                <li><a class='dropdown-item btnDeletearticle' id='$id' href='#'>Delete</a></li>";

    if ($pinStatus == 'YES') {
        echo "<li><a class='dropdown-item btnupdateunpin' href='#' id='$id'>Unpin</a></li>";
    } else {
        echo "<li><a class='dropdown-item btnupdatepin' href='#' id='$id' category='" . htmlspecialchars($item['category'], ENT_QUOTES) . "' title='$title'>Pin</a></li>";
    }

    echo "    </div>
        </div>
    </td>";
    echo '</tr>';
}

echo '</tbody>';
echo '</table>';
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
<script src='js/custom/blogger-tools.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/blogger-tools-edit.js?v=<?= $cashClear ?>'></script>
