<?php
$id = $_GET['id'];
try {
    $sql = "SELECT * FROM tbl_services WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo $e->getMessage();
    $userData = array();
}
$servicename = $userData['serviceName'];
$category = $userData['category'];

$category = json_decode($category, true);
?>
<div class="card shadow">
    <div class="card-header">
        <i class="fa fa-wrench" aria-hidden="true"></i> Update Services
    </div>
    <div class="card-body">
        <input type="hidden" value="<?php echo $id; ?>" id="serviceid">
        <br>
        <div class="row">
            <div class="col">
                Services Name
            </div>
            <div class="col">
                <input type="text" class="form-control" placeholder="Services Name" id="servicename" value="<?php echo $servicename; ?>">
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col">
                <label for="">Assign To Category</label>
            </div>
            <div class="col">

                <select name="" id="select_cat" class="form-control" multiple="multiple">
                    <option value="">--select--</option>
                      <?php
                    $sql = "SELECT * FROM tbl_categories";
                    $stmt = $db->prepare($sql);
                    $stmt->execute();
                    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($result as $item) {
                        $cat = $item['catName'];
                        $catid = $item['catId'];
                         foreach ($category as $cats) {
                            if ($cats == $cat) {
                                echo "<option value='$cats' selected>$cats</option>";
                            }
                         }
                        echo "<option value='$cat'>$cat</option>";
                    }
                    ?>
                  
                </select>
            </div>
        </div>

        <br>
        <div class="row-3 d-flex justify-content-center">
            <button class="btn btn-primary" id="Updateservicebtn">Update Service</button>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/manage-services.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->