<?php include 'db.php';

// handling adding an event
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_event'])) {
    $sql = "INSERT INTO Event (Title, Description, StartTime, EndTime, Status, Capacity, CreatorUserID, DepartmentID, LocationID) 
            VALUES (?, ?, ?, ?, 'Proposed', ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['title'], $_POST['desc'], $_POST['start'], $_POST['end'], $_POST['cap'], $_SESSION['user_id'], 1, 1]);
    $success = "Event successfully proposed!";
}

// handling the approval mechanism
if (isset($_GET['approve_id'])) {
    $stmt = $pdo->prepare("UPDATE Event SET Status = 'Approved' WHERE EventID = ?");
    $stmt->execute([$_GET['approve_id']]);
}

$proposed = $pdo->query("SELECT * FROM Event WHERE Status = 'Proposed'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Inter', sans-serif; }
        .dashboard-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 2rem;
            border: none;
        }
        .form-control {
            border-radius: 10px;
            padding: 0.8rem;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }
        .form-control:focus {
            background-color: white;
            border-color: #8C1D40;
            box-shadow: 0 0 0 3px rgba(140, 29, 64, 0.1);
        }
        .btn-primary {
            background-color: #8C1D40;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-primary:hover { background-color: #6a1630; }
        .list-group-item {
            border: none;
            margin-bottom: 10px;
            background: #fff;
            border-radius: 12px !important;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold text-dark">Admin Dashboard</h2>
                <p class="text-muted">Manage events and approvals</p>
            </div>
            <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i> Back to Hub
            </a>
        </div>

        <?php if(isset($success)) echo "<div class='alert alert-success rounded-pill px-4'>$success</div>"; ?>

        <div class="row g-5">
            <div class="col-lg-7">
                <div class="dashboard-card h-100">
                    <h4 class="fw-bold mb-4 text-secondary"><i class="bi bi-plus-circle-dotted me-2"></i>Propose New Event</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-uppercase small fw-bold text-muted">Event Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Intro to Data Science" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-uppercase small fw-bold text-muted">Description</label>
                            <textarea name="desc" class="form-control" rows="3" placeholder="Describe the event..."></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-uppercase small fw-bold text-muted">Start Time</label>
                                <input type="datetime-local" name="start" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-uppercase small fw-bold text-muted">End Time</label>
                                <input type="datetime-local" name="end" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-uppercase small fw-bold text-muted">Capacity</label>
                            <input type="number" name="cap" class="form-control" value="50">
                        </div>
                        <button type="submit" name="add_event" class="btn btn-primary w-100">
                            Create Proposal
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="dashboard-card h-100" style="background-color: #eef2f6;">
                    <h4 class="fw-bold mb-4 text-dark"><i class="bi bi-check2-circle me-2"></i>Pending Approvals</h4>
                    
                    <?php if(count($proposed) == 0): ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-clipboard-check display-4"></i>
                            <p class="mt-3">All caught up! No pending events.</p>
                        </div>
                    <?php else: ?>
                        <ul class="list-group bg-transparent">
                            <?php foreach ($proposed as $p): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($p['title']) ?></div>
                                        <small class="text-muted"><?= date("M j", strtotime($p['starttime'])) ?></small>
                                    </div>
                                    <a href="?approve_id=<?= $p['eventid'] ?>" class="btn btn-success btn-sm rounded-pill px-3">
                                        Approve
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>