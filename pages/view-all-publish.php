<?PHP
$tableName = 'medpro-blogger';
$result = $dynamoDb->scan([
    'TableName' => $tableName,
]);
?>

<div class="card shadow">
    <div class="card-header background-primary fw-bold">
        View All
    </div>
    <div class="card-body">
        <div class="row mt-3">
            <table class="table table-striped" id="viewUpdatesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Recipient</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $a = 1;
                    $items = $result['Items'];

                    usort($items, function ($a, $b) {
                        $aPinStatus = isset($a['pinStatus']) ? $a['pinStatus']['S'] : null;
                        $bPinStatus = isset($b['pinStatus']) ? $b['pinStatus']['S'] : null;
                    
                        if ($aPinStatus === 'YES' && $bPinStatus !== 'YES') {
                            return -1;
                        } elseif ($aPinStatus !== 'YES' && $bPinStatus === 'YES') {
                            return 1;
                        }
                        return 0; 
                    });
                    
                    foreach ($items as $item) {

                        $id = $item['id']['S'];
                        $title = $item['title']['S'];
                        $body = $item['body']['S'];
                        $date = $item['date']['S'];
                        $dateWithoutTime = date('d-m-Y', strtotime($date));
                        $category = $item['category']['S'];
                        $pinStatus = $item['pinStatus']['S'];

                        $step1 = str_replace(['[', ']'], '', $category);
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
                                    $content = "$test <strong style='font-size:14px;'></strong>";
                                }

                                echo '<tr>';
                                echo '<td>' .  $a++ . '</td>';
                                echo '<td>' . $dateWithoutTime . '</td>';
                                if ($pinStatus == 'YES') {
                                    echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
                                } else {
                                    echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
                                }
                                echo '<td>Updates</td>';
                                echo '<td>' . $recipient . '</td>';
                                echo "<td>";
                                echo "<div class='dropdown'>
                            <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                Action
                            </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item ' href='index.php?page=blogger-edit&id=$id'>Edit</a></li>";
                                echo "<li><a class='dropdown-item ' href='index.php?page=banner-change&id=$id'>Change Banner</a></li>";
                                echo "<li><a class='dropdown-item btnDeletearticle' id=$id href='#'>Delete</a></li>";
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
                                $content = "$test <strong style='font-size:14px;'></strong>";
                            }

                            echo '<tr>';
                            echo '<td>' .  $a++ . '</td>';
                            echo '<td>' . $item['date']['S'] . '</td>';
                            if ($pinStatus == 'YES') {
                                echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
                            } else {
                                echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
                            }
                            echo '<td>Updates</td>';
                            echo '<td>' . $recipient . '</td>';
                            echo "<td>";
                            echo "<div class='dropdown'>
                        <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                            Action
                        </button>";
                            echo "<div class='dropdown-menu'>";
                            echo " <li><a class='dropdown-item ' href='index.php?page=blogger-edit&id=$id'>Edit</a></li>";
                            echo "<li><a class='dropdown-item ' href='index.php?page=banner-change&id=$id'>Change Banner</a></li>";
                            echo "<li><a class='dropdown-item btnDeletearticle' id=$id href='#'>Delete</a></li>";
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
                    ?>
                    <?php
                    $tableName = 'medpro-articles';
                    $articleResult = $dynamoDb->scan([
                        'TableName' => $tableName,
                    ]);
                    $itemsArt = $articleResult['Items'];

                    usort($itemsArt, function ($a, $b) {
                        $aPinStatus = isset($a['pinStatus']) ? $a['pinStatus']['S'] : null;
                        $bPinStatus = isset($b['pinStatus']) ? $b['pinStatus']['S'] : null;
                    
                        if ($aPinStatus === 'YES' && $bPinStatus !== 'YES') {
                            return -1;
                        } elseif ($aPinStatus !== 'YES' && $bPinStatus === 'YES') {
                            return 1;
                        }
                        return 0; 
                    });
                    foreach ($itemsArt as $item) {

                        $id = $item['id']['S'];
                        $title = $item['title']['S'];
                        $body = $item['body']['S'];
                        $date = $item['date']['S'];
                        $dateWithoutTime = date('d-m-Y', strtotime($date));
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
                                    $content = "$test <strong style='font-size:14px;'></strong>";
                                }

                                echo '<tr>';
                                echo '<td>' .  $a++ . '</td>';
                                echo '<td>' . $dateWithoutTime . '</td>';
                                if ($pinStatus == 'YES') {
                                    echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
                                } else {
                                    echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
                                }
                                echo '<td>Articles</td>';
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
                                $content = "$test <strong style='font-size:14px;'></strong>";
                            }

                            echo '<tr>';
                            echo '<td>' .  $a++ . '</td>';
                            echo '<td>' . $item['date']['S'] . '</td>';
                            if ($pinStatus == 'YES') {
                                echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
                            } else {
                                echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
                            }
                            echo '<td>Articles</td>';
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
                    ?>
                    <?php
                    $tableName = 'medpro-sponsor-article';
                    $sponsorArticleResult = $dynamoDb->scan([
                        'TableName' => $tableName,
                    ]);
                    $itemsSpon = $sponsorArticleResult['Items'];

                    usort($itemsSpon, function ($a, $b) {
                        $aPinStatus = isset($a['pinStatus']) ? $a['pinStatus']['S'] : null;
                        $bPinStatus = isset($b['pinStatus']) ? $b['pinStatus']['S'] : null;
                    
                        if ($aPinStatus === 'YES' && $bPinStatus !== 'YES') {
                            return -1;
                        } elseif ($aPinStatus !== 'YES' && $bPinStatus === 'YES') {
                            return 1;
                        }
                        return 0; 
                    });
                    foreach ($itemsSpon as $item) {
                        $id = $item['id']['S'];
                        $title = $item['title']['S'];
                        $body = $item['body']['S'];
                        $date = $item['date']['S'];
                        $dateWithoutTime = date('d-m-Y', strtotime($date));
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
                                    $content = "$test <strong style='font-size:14px;'></strong>";
                                }

                                echo '<tr>';
                                echo '<td>' .  $a++ . '</td>';
                                echo '<td>' . $dateWithoutTime . '</td>';
                                if ($pinStatus == 'YES') {
                                    echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
                                } else {
                                    echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
                                }
                                echo '<td>Sponsor Articles</td>';
                                echo '<td>' . $recipient . '</td>';
                                echo "<td>";
                                echo "<div class='dropdown'>
                                <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                    Action
                                </button>";
                                echo "<div class='dropdown-menu'>";
                                echo " <li><a class='dropdown-item ' href='index.php?page=update-sponsor-article&id=$id'>Edit</a></li>";
                                echo "<li><a class='dropdown-item ' href='index.php?page=sponsor-article-banner&id=$id'>Change Banner</a></li>";
                                echo "<li><a class='dropdown-item ' id='btnDeleteSponsorArticle' data-id=$id href='#'>Delete</a></li>";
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
                                $content = "$test <strong style='font-size:14px;'></strong>";
                            }

                            echo '<tr>';
                            echo '<td>' .  $a++ . '</td>';
                            echo '<td>' . $item['date']['S'] . '</td>';
                            if ($pinStatus == 'YES') {
                                echo '<td><strong><i class="fas fa-thumbtack" style="color:#db5e5e"></i> ' . $item['title']['S'] . '</strong></td>';
                            } else {
                                echo '<td><strong>' . $item['title']['S'] . '</strong></td>';
                            }
                            echo '<td>Sponsor Articles</td>';
                            echo '<td>' . $recipient . '</td>';
                            echo "<td>";
                            echo "<div class='dropdown'>
                            <button class='btn btn-primary btn-sm  dropdown-toggle' type='button' id='dropdownMenuButton1' data-bs-toggle='dropdown' aria-expanded='false'>
                                Action
                            </button>";
                            echo "<div class='dropdown-menu'>";
                            echo " <li><a class='dropdown-item ' href='index.php?page=update-sponsor-article&id=$id'>Edit</a></li>";
                            echo "<li><a class='dropdown-item ' href='index.php?page=sponsor-article-banner&id=$id'>Change Banner</a></li>";
                            echo "<li><a class='dropdown-item ' id='btnDeleteSponsorArticle' data-id=$id href='#'>Delete</a></li>";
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
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



<script src='js/custom/manage-publish.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/blogger-tools.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/blogger-tools-edit.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/sponsor-article.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/sponsor-article-update.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/article-delete.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/sponsor-article-delete.js?v=<?= $cashClear ?>'></script>