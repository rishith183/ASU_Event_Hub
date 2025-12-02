<?php include 'db.php';

// handling cancellations
if (isset($_GET['cancel_id'])) {
    $stmt = $pdo->prepare("DELETE FROM Registration WHERE RegistrationID = ?");
    $stmt->execute([$_GET['cancel_id']]);
}

$stmt = $pdo->prepare("SELECT r.RegistrationID, e.Title, e.StartTime, l.CampusName 
                       FROM Registration r 
                       JOIN Event e ON r.EventID = e.EventID 
                       JOIN Location l ON e.LocationID = l.LocationID
                       WHERE r.UserID = ?");
$stmt->execute([$_SESSION['user_id']]);
$regs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Registrations</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .page-header {
            background: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-bottom: 1px solid #eaecf0;
        }
        .reg-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid #eaecf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            transition: transform 0.2s;
        }
        .reg-card:hover {
            border-color: #8C1D40;
            transform: scale(1.01);
        }
        .date-box {
            background: #fdf2f8;
            color: #8C1D40;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-align: center;
            margin-right: 1.5rem;
            min-width: 80px;
        }
        .date-box .day { font-size: 1.2rem; font-weight: 800; line-height: 1; }
        .date-box .month { font-size: 0.8rem; text-transform: uppercase; font-weight: 600; }
    </style>
</head>
<body>

    <div class="page-header text-center">
        <div class="container">
            <h1 class="fw-bold mb-2">My Schedule</h1>
            <p class="text-muted">Manage your upcoming event registrations</p>
            <a href="index.php" class="btn btn-outline-dark rounded-pill px-4 mt-2">
                <i class="bi bi-arrow-left me-2"></i> Back to Events
            </a>
        </div>
    </div>

    <div class="container pb-5" style="max-width: 800px;">
        <?php if(count($regs) == 0): ?>
            <div class="text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="100" class="mb-3 opacity-50" alt="empty">
                <h4 class="text-muted">No registrations yet</h4>
                <a href="index.php" class="btn btn-primary mt-3">Browse Events</a>
            </div>
        <?php else: ?>
            <?php foreach ($regs as $r): 
                $time = strtotime($r['starttime']);
            ?>
                <div class="reg-card">
                    <div class="d-flex align-items-center">
                        <div class="date-box">
                            <div class="month"><?= date("M", $time) ?></div>
                            <div class="day"><?= date("d", $time) ?></div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($r['title']) ?></h5>
                            <div class="text-muted small">
                                <i class="bi bi-geo-alt me-1"></i> <?= htmlspecialchars($r['CampusName']) ?? 'Campus' ?> 
                                <span class="mx-2">•</span> 
                                <i class="bi bi-clock me-1"></i> <?= date("g:i A", $time) ?>
                            </div>
                        </div>
                    </div>
                    <a href="?cancel_id=<?= $r['registrationid'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Are you sure?');">
                        Cancel
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>