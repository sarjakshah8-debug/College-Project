
<?php

session_start();

require_once "config/database.php";
require_once "includes/functions.php";

$database = new Database();
$conn = $database->connect();

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$visitorType = $_POST["visitor_type"] ?? "";


// ====================================
// NEW VISITOR REGISTRATION
// ====================================

if ($visitorType === "new") {

    $name = trim($_POST["visitor_name"] ?? "");

    $consent = isset($_POST["consent"]);

    if ($name === "" || strlen($name) > 100) {
        die("Please enter a valid name.");
    }

    if (!$consent) {
        die("Photo display consent is required.");
    }

    try {

        $conn->beginTransaction();

        // Generate visitor code
        $visitorCode = generateVisitorCode($conn);

        // Save visitor details
        $stmt = $conn->prepare(
            "INSERT INTO visitors (name, visitor_code)
             VALUES (?, ?)"
        );

        $stmt->execute([$name, $visitorCode]);

        $visitorId = $conn->lastInsertId();

        // Save consent
        $stmt = $conn->prepare(
            "INSERT INTO consents
             (visitor_id, consent_given, consent_text_version)
             VALUES (?, 1, ?)"
        );

        $stmt->execute([$visitorId, "v1"]);

        $conn->commit();

        // Create visitor session
        session_regenerate_id(true);

        $_SESSION["visitor_id"] = $visitorId;
        $_SESSION["visitor_name"] = $name;

        $_SESSION["visitor_code"] = $visitorCode;

        header("Location: visitor/dashboard.php");
        exit;

    } catch (Exception $e) {

        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        error_log($e->getMessage());

        die("Registration failed. Please try again.");

    }

}


// ====================================
// RETURNING VISITOR LOGIN
// ====================================

elseif ($visitorType === "returning") {

    $visitorCode = strtoupper(
        trim($_POST["visitor_code"] ?? "")
    );

    if ($visitorCode === "") {
        die("Please enter your visitor code.");
    }

    $stmt = $conn->prepare(
        "SELECT v.id, v.name, v.visitor_code
         FROM visitors v
         INNER JOIN consents c
         ON v.id = c.visitor_id
         WHERE v.visitor_code = ?
         AND c.consent_given = 1
         AND c.revoked_at IS NULL
         LIMIT 1"
    );

    $stmt->execute([$visitorCode]);

    $visitor = $stmt->fetch();

    if ($visitor) {

        session_regenerate_id(true);

        $_SESSION["visitor_id"] = $visitor["id"];
        $_SESSION["visitor_name"] = $visitor["name"];
        $_SESSION["visitor_code"] = $visitor["visitor_code"];

        header("Location: visitor/dashboard.php");
        exit;

    } else {

        die("Invalid visitor code or photo display consent is no longer active.");

    }

}

else {

    die("Invalid visitor request.");

}

?>
