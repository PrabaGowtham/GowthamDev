<?php

class LMS
{
    private $db;

    public function __construct($database)
    {
        $this->db = $database;
    }

    // Authentication function
    public function authorization($type, $userId, $page)
    {
        try {
            if ($page == 'dashboard') {
                return ['access' => true, 'access-level' => ['Full Access']];
            } else if ($type == 'SuperAdmin') {
                return ['access' => true, 'access-level' => ['Full Access']];
            } else {
                $sql = "SELECT * FROM tbl_permission WHERE staffId = :staffId";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':staffId', $userId, PDO::PARAM_INT);
                $stmt->execute();

                $pageAccess = false;
                $accessLevel = [];
                while ($row = $stmt->fetchObject()) {
                    $accessPages = json_decode($row->accessPages, true);
                    $accessData = json_decode($row->access, true);
                    if (in_array($page, $accessPages)) {
                        $pageAccess = true;
                        foreach ($accessData as $access) {
                            array_push($accessLevel, $access);
                        }
                    }
                }

                return ['access' => $pageAccess, 'access-level' => $accessLevel];
            }
        } catch (PDOException $e) {
            return ['access' => false, 'access-level' => []];
        }
    }
    // Authentication function

    // Azure AD Authentication
    public function adImport($userName, $userEmail)
    {
        $checkCount = $this->db->query("SELECT COUNT(id) FROM tbl_user WHERE userEmail = '$userEmail' AND deleted = 0")->fetchColumn(0);
        if ($checkCount == 0) {
            try {
                $stmt = $this->db->prepare("INSERT INTO tbl_user (userName,userEmail,password,userType,adImport) VALUES(:userName,:userEmail,:password,:userType,:adImport)");
                $stmt->execute(array(
                    ':userName' => $userName,
                    ':userEmail' => $userEmail,
                    ':password' => password_hash('1234', PASSWORD_BCRYPT),
                    ':userType' => 'Staff',
                    ':adImport' => 1
                ));
            } catch (PDOException $ex) {
                return $ex->getMessage();
            }
        }

        try {
            $sql = 'SELECT TOP 1 * FROM tbl_user WHERE userEmail = :userEmail AND active = 1 AND deleted = 0 ORDER BY id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':userEmail', $userEmail, PDO::PARAM_STR);
            $stmt->execute();
            $row = $stmt->fetchall(PDO::FETCH_ASSOC);
            return $row;
        } catch (PDOException $ex) {
            return $ex->getMessage();
        }
    }
    // Azure AD Authentication

    // Log Activity
    public function logActivity($userId, $activityType, $activityName, $activity, $className)
    {
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_activity_log (userId, activityType, activityName, activity, ipAddress , className ,activityFor) VALUES(:userId, :activityType, :activityName, :activity, :ipAddress , :className ,:activityFor)");
            $stmt->execute(array(
                ':userId' => $userId,
                ':activityType' => $activityType,
                ':activityName' => $activityName,
                ':activity' => $activity,
                ':ipAddress' => $_SERVER['REMOTE_ADDR'],
                ':className' => $className,
                ':activityFor' => 'SFF'
            ));
            return ['sucsess' => 'true'];
        } catch (PDOException $ex) {
            return $ex->getMessage();
            return ['sucsess' => 'false', 'message' => $ex->getMessage()];
        }
    }
    // Log Activity


    //email Audit
    public function insertEmailAudit(string $url, string $email, string $token)
    {
        try {
            $sql = "INSERT INTO tbl_email_audit
            (url, email, token, createdAt, ipAddress, isUsed)
            VALUES
            (:url, :email, :token, GETDATE(), :ipAddress, 0)";

            $stmt = $this->db->prepare($sql);

            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;

            $stmt->bindParam(':url', $url, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':token', $token, PDO::PARAM_STR);
            $stmt->bindParam(':ipAddress', $ipAddress, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Failed to insert email audit: " . $e->getMessage());
            return false;
        }
    }


    public function isTokenValid(string $token)
    {
        try {
            $token = trim($token); // Trim whitespace

            $sql = "SELECT TOP 1 * FROM tbl_email_audit
                WHERE token = :token
                  AND isUsed = 0 AND active = 1";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':token', $token, PDO::PARAM_STR);
            $stmt->execute();

            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            return ($record !== false);
        } catch (PDOException $e) {
            error_log("Token validation error: " . $e->getMessage());
            return false;
        }
    }


    public function getNextSDOCNumber()
    {
        try {
            $sqlSelect = "SELECT configValue FROM tbl_sysconfig WHERE configKey = 'SDOC_IDENTIFICATION_NO';";
            $stmtSelect = $this->db->prepare($sqlSelect);
            $stmtSelect->execute();
            $row = $stmtSelect->fetch(PDO::FETCH_ASSOC);

            // Use 'configValue' instead of 'value'
            $currentNumber = $row ? (int)$row['configValue'] : 0;
            return $currentNumber;
        } catch (PDOException $e) {
            error_log("getNextSDOCNumber error: " . $e->getMessage());
            return false;
        }
    }
}
