<div class="card shadow">
    <div class="card-header background-primary fw-bold">
        <i class="fa fa-wrench" ></i> All Services
    </div>
    <div class="card-body pt-3">
        <div class="d-flex justify-content-end">
            <a href="index.php?page=manage-services">
                <button class="btn btn-primary btn-theme btn-sm"><i class="fa fa-plus"></i> Create Service</button>
            </a>
        </div>
        <br>
        <table class="table table-striped ver-center-table" id="usermanage">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Service Name</th>
                    <th>Category</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $a = 1;
                $sql = "SELECT * FROM tbl_services";
                $stmt = $db->prepare($sql);
                $stmt->execute();
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($result as $item) {
                    $serviceName = $item['serviceName'];
                    $category = $item['category'];
                    $updatecat = $item['category'];
                    $id = $item['id'];
                    $category = json_decode($category);
                    echo '<tr>';
                    echo "<td>$a</td>";
                    echo "<td>$serviceName</td>";
                    echo "<td>";
                    foreach ($category as $cat) {
                        echo $cat;
                        echo "<br>";
                    }
                    echo "</td>";

                    echo "<td>";
                    echo "<div class='dropdown'>
        <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
            Action
        </button>";
                    echo "<div class='dropdown-menu'>";
                    echo " <li><a class='dropdown-item ' href='index.php?page=update-service&id=$id'>Edit</a></li>";
                    echo "<li><a class='dropdown-item deleteservice' id=$id>Delete</a></li>";
                    echo '</div>';
                    echo '</div>';
                    echo "</td>";
                    echo "</tr>";
                    $a++;
                }

                ?>
            </tbody>
        </table>
    </div>
</div>






<!-- Custom JS -->
<script src='js/custom/manage-services.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->