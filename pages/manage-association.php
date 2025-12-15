<div class="card shadow">
    <div class="card-body">
        <br>
        <a href="index.php?page=create-association">
            <button type="button" class="btn btn-primary btn-sm">
                <i class="fa fa-plus" aria-hidden="true"></i> Association
            </button>
        </a>
        <a href="index.php?page=create-region">
            <button type="button" class="btn btn-primary btn-sm">
                <i class="fa fa-plus" aria-hidden="true"></i> Region
            </button>
        </a>
        <a href="index.php?page=create-chapter">
            <button type="button" class="btn btn-primary btn-sm">
                <i class="fa fa-plus" aria-hidden="true"></i> Chapter
            </button>
        </a>
        <a href="index.php?page=create-society">
            <button type="button" class="btn btn-primary btn-sm">
                <i class="fa fa-plus" aria-hidden="true"></i> Society
            </button>
        </a>

        <div class="row">
            <div class="col">
                <br>
                <div class="row">
                    <table class="table table-striped ver-center-table" id='assosiation'>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Country</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $a = 1;

                            // Fetch all associations
                            $stmt = $db->prepare("SELECT id, country, associationName,  status FROM tbl_associations");
                            $stmt->execute();
                            $associations = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($associations as $item) {
                                $id = $item['id'];
                                $country = $item['country'];
                                $associationName = $item['associationName'];
                                $status = $item['status'];

                                echo '<tr>';
                                echo "<td>$a</td>";
                                echo "<td><strong>🏢 $associationName</strong></td>";
                                echo "<td>$country</td>";
                                echo "<td>";
                                echo "<button type='button' class='btn btn-primary dropdown-toggle btn-sm' data-bs-toggle='dropdown' aria-expanded='false'>Action</button>";
                                echo "<ul class='dropdown-menu'>";
                                echo "<li><a class='dropdown-item' href='index.php?page=association-edit&id=$id&country=$country&associationName=$associationName'>Edit</a></li>";
                                echo "<li><a class='dropdown-item btn deleteassociate' id='$id' country='$country'>Delete</a></li>";
                                if ($status == 0) {
                                    echo "<li><a class='dropdown-item' href='index.php?page=ass-create-account&associationName=$associationName&id=$id'>Send Invitation</a></li>";
                                }
                                echo "<li><a class='dropdown-item btn categoryasignbtn' data-bs-toggle='modal' data-bs-target='#asign_remove' id='$id'>Association Type</a></li>";
                                echo "</ul>";
                                echo "</td>";
                                echo '</tr>';

                                // Fetch all regions under this association
                                $stmt_region = $db->prepare("SELECT * FROM tbl_regions WHERE association = ?");
                                $stmt_region->execute([$id]);
                                $regions = $stmt_region->fetchAll(PDO::FETCH_ASSOC);

                                if (count($regions) > 0) {
                                    foreach ($regions as $region) {
                                        $regionId = $region['id'];
                                        $regionName = $region['region'];
                                        $regionCountry = $region['country'];

                                        echo "<tr>";
                                        echo "<td></td>";
                                        echo "<td colspan='3' style='padding-left:25px; background-color:#f8f9fa;'><strong>🌍 $regionName (Region)</strong></td>";
                                        echo "</tr>";

                                        // Region Actions (optional)
                                        echo "<tr>";
                                        echo "<td></td>";
                                        echo "<td colspan='3' style='padding-left:40px;'>";
                                        echo "<button type='button' class='btn btn-secondary btn-sm dropdown-toggle' data-bs-toggle='dropdown'>Region Actions</button>";
                                        echo "<ul class='dropdown-menu'>";
                                        echo "<li><a class='dropdown-item' href='index.php?page=region-edit&id=$regionId'>Edit Region</a></li>";
                                        echo "<li><a class='dropdown-item btn deleteregion' id='$regionId'>Delete Region</a></li>";
                                        echo "</ul>";
                                        echo "</td>";
                                        echo "</tr>";

                                        // Fetch chapters under this region
                                        $stmt_chap = $db->prepare("SELECT * FROM tbl_chapters WHERE associationId = ? AND regionname = ? AND country = ?");
                                        $stmt_chap->execute([$id, $regionId, $regionCountry]);
                                        $chapters = $stmt_chap->fetchAll(PDO::FETCH_ASSOC);

                                        if (count($chapters) > 0) {
                                            foreach ($chapters as $chapter) {
                                                $chapterid = $chapter['id'];
                                                $chaptername = $chapter['chapterName'];
                                                $personName = $chapter['personName'];
                                                $address = $chapter['address'];
                                                $contactphonenumber = $chapter['contactPhoneNumber'];
                                                $country = $chapter['country'];
                                                $email = $chapter['email'];
                                                $associationid = $chapter['associationId'];
                                                $accountstatus = $chapter['accountStatus'];
                                                $accountemail = $chapter['accountEmail'];


                                                echo "<tr>";
                                                echo "<td></td>";
                                                echo "<td style='padding-left:60px;'>🏛 $chaptername</td>";
                                                echo "<td></td>";
                                                echo "<td>";
                                                echo "<button type='button' class='btn btn-secondary dropdown-toggle btn-sm' data-bs-toggle='dropdown' aria-expanded='false'>Action</button>";
                                                echo "<ul class='dropdown-menu'>";
                                                if ($accountstatus == '0') {
                                                    echo "<li><a class='dropdown-item' href='index.php?page=create-chapter-user&id=$chapterid'>Create Account</a></li>";
                                                }
                                                echo "<li><a class='dropdown-item' href='index.php?page=chapter-edit-association&chapterid=$chapterid&chaptername=$chaptername&personName=$personName&address=$address&contactphonenumber=$contactphonenumber&country=$country&email=$email&associationid=$associationid'>Edit</a></li>";
                                                echo "<li><a class='dropdown-item btn deletechapter' id='$chapterid' email='$email'>Delete</a></li>";
                                                if ($accountstatus == '1') {
                                                    echo "<li><a class='dropdown-item btn resetview' data-bs-toggle='modal' data-bs-target='#resetpasswordmodal' accountemail='$accountemail'>Reset Password</a></li>";
                                                }
                                                echo "</ul>";
                                                echo "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td></td><td colspan='3' style='color:gray; padding-left:60px;'>No chapters found for this region.</td></tr>";
                                        }

                                        // Fetch societies under this association
                                        $stmt_society = $db->prepare("SELECT * FROM tbl_society WHERE associationId = ?");
                                        $stmt_society->execute([$id]);
                                        $societies = $stmt_society->fetchAll(PDO::FETCH_ASSOC);

                                        if (count($societies) > 0) {
                                            foreach ($societies as $society) {
                                                $societyid = $society['id'];
                                                $societyName = $society['societyName'];
                                                $personName = $society['personName'];
                                                $address = $society['address'];
                                                $contactPhoneNumber = $society['contactPhoneNumber'];
                                                $country = $society['country'];
                                                $email = $society['email'];
                                                $associationId = $society['associationId'];
                                                $accountStatus = $society['accountStatus'];
                                                $accountEmail = $society['accountEmail'];
                                                $region = $society['region'];

                                                echo "<tr>";
                                                echo "<td></td>";
                                                echo "<td style='padding-left:60px;'>🏫 $societyName (Society)</td>";
                                                echo "<td>$country</td>";
                                                echo "<td>";
                                                echo "<button type='button' class='btn btn-secondary dropdown-toggle btn-sm' data-bs-toggle='dropdown' aria-expanded='false'>Action</button>";
                                                echo "<ul class='dropdown-menu'>";

                                                // Create account if not active
                                                if ($accountStatus == '0') {
                                                    echo "<li><a class='dropdown-item' href='index.php?page=create-society-user&id=$societyid'>Create Account</a></li>";
                                                }

                                                // Edit Society
                                                echo "<li><a class='dropdown-item' href='index.php?page=society-edit&societyid=$societyid&societyName=$societyName&personName=$personName&address=$address&contactPhoneNumber=$contactPhoneNumber&country=$country&email=$email&associationId=$associationId&region=$region'>Edit</a></li>";

                                                // Delete Society
                                                echo "<li><a class='dropdown-item btn deletesociety' id='$societyid' email='$email'>Delete</a></li>";

                                                // Reset password (only if account active)
                                                if ($accountStatus == '1') {
                                                    echo "<li><a class='dropdown-item btn resetview' data-bs-toggle='modal' data-bs-target='#resetpasswordmodal' accountemail='$accountEmail'>Reset Password</a></li>";
                                                }

                                                echo "</ul>";
                                                echo "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td></td><td colspan='3' style='color:gray; padding-left:60px;'>No societies found for this association.</td></tr>";
                                        }
                                    }
                                } else {
                                    echo "<tr><td></td><td colspan='3' style='color:gray; padding-left:40px;'>No regions found for this association.</td></tr>";
                                }

                                $a++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetpasswordmodal" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="accountemail">
                <div class="mb-3">
                    <label>Current Password</label>
                    <div class="input-group">
                        <input type="password" id="currentpassword" class="form-control" placeholder="Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#currentpassword'><i class="fas fa-eye-slash"></i></span>
                    </div>
                </div>
                <div class="mb-3">
                    <label>New Password</label>
                    <div class="input-group">
                        <input type="password" id="newpassword" class="form-control" placeholder="New Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#newpassword'><i class="fas fa-eye-slash"></i></span>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Re-Type Password</label>
                    <div class="input-group">
                        <input type="password" id="retypepassword" class="form-control" placeholder="Re-type Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#retypepassword'><i class="fas fa-eye-slash"></i></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="userresetpassword" class="btn btn-primary">Reset Password</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Assign / Remove Modal -->
<div class="modal fade" id="asign_remove" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign / Remove</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="assID">
                <div class="row mb-3">
                    <div class="col-10">
                        <select id="asign_cat" class="form-control">
                            <option value="">--select--</option>
                            <?php
                            $stmt_cat = $db->prepare("SELECT catName, catId FROM categories");
                            $stmt_cat->execute();
                            $categories = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($categories as $item) {
                                echo "<option value='{$item['catName']}'>{$item['catName']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-2">
                        <button class="btn btn-primary add_asigncat">Add</button>
                    </div>
                </div>
                <div class="test"></div>
            </div>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/manage-association.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script>