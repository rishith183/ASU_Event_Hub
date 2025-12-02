<?php include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO Registration (UserID, EventID) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $_POST['event_id']]);
        header("Location: my_events.php");
    } catch (Exception $e) {
        echo "Error: You might already be registered.";
    }
}
?>