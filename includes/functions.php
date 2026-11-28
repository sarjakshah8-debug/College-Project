
<?php

function generateVisitorCode($conn)
{
    do {
        // Generate a random unique visitor code
        $visitorCode = "VM" . strtoupper(bin2hex(random_bytes(5)));

        $stmt = $conn->prepare(
            "SELECT id FROM visitors WHERE visitor_code = ?"
        );

        $stmt->execute([$visitorCode]);

    } while ($stmt->fetch());

    return $visitorCode;
}

?>
