<?php

function fetchSettings($conn) {
    try {
        $sql = "SELECT * FROM settings LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            return false;
        }
    } catch (PDOException $e) {
        error_log("Error fetching settings: " . $e->getMessage());
        return false;
    }
}

function updateSettings($conn, $data) {
    try {
        $sql = "UPDATE settings SET 
                    website_title = :website_title,
                    website_url = :website_url,
                    website_logo = :website_logo,
                    website_favicon = :website_favicon,
                    website_keyword = :website_keyword,
                    website_description = :website_description,
                    facebook = :facebook,
                    instagram = :instagram,
                    twitter = :twitter,
                    smtp_host = :smtp_host,
                    smtp_port = :smtp_port,
                    smtp_username = :smtp_username,
                    smtp_password = :smtp_password
                WHERE id = 1";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':website_title' => $data['website_title'],
            ':website_url' => $data['website_url'],
            ':website_logo' => $data['website_logo'],
            ':website_favicon' => $data['website_favicon'],
            ':website_keyword' => $data['website_keyword'],
            ':website_description' => $data['website_description'],
            ':facebook' => $data['facebook'],
            ':instagram' => $data['instagram'],
            ':twitter' => $data['twitter'],
            ':smtp_host' => $data['smtp_host'],
            ':smtp_port' => $data['smtp_port'],
            ':smtp_username' => $data['smtp_username'],
            ':smtp_password' => $data['smtp_password']
        ]);

        return true;
    } catch (PDOException $e) {
        error_log("Error updating settings: " . $e->getMessage());
        return false;
    }
}

function fetchSMTPSettings($conn) {
    $sql = "SELECT smtp_host, smtp_port, smtp_username, smtp_password FROM settings WHERE id = 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>