<div class="card shadow">
    <div class="card-header">
        <i class="fa fa-wrench" aria-hidden="true"></i> Add Services
    </div>
    <div class="card-body">
        <br>
        <div class="row">
            <div class="col">
                Services Name
            </div>
            <div class="col">
                <input type="text" class="form-control" placeholder="Services Name" id="servicename">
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
                        echo "<option value='$cat'>$cat</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <br>
        <div class="row-3 d-flex justify-content-center">
            <button class="btn btn-primary" id="addservicebtn">Add Service</button>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/manage-services.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->