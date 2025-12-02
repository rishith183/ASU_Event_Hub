<?php include 'db.php'; 

// mock login handling
if (isset($_GET['login_as'])) {
    $_SESSION['user_id'] = $_GET['login_as'];
    $_SESSION['role'] = ($_GET['login_as'] == 1) ? 'Admin' : 'Student';
}

// deleting events that onyl admin can do
if (isset($_GET['delete_event']) && isset($_SESSION['role']) && $_SESSION['role'] == 'Admin') {
    $stmt = $pdo->prepare("DELETE FROM Event WHERE EventID = ?");
    $stmt->execute([$_GET['delete_event']]);
    header("Location: index.php");
    exit();
}

// fetching the  approved events
$stmt = $pdo->query("SELECT e.*, d.Name as DeptName, l.CampusName 
                     FROM Event e 
                     JOIN Department d ON e.DepartmentID = d.DepartmentID
                     JOIN Location l ON e.LocationID = l.LocationID
                     WHERE e.Status = 'Approved'");
$events = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASU Event Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #8C1D40 0%, #B33D5B 100%);
            --bg-color: #f8f9fa;
            --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
            --hover-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-color); color: #2d3748; }
        .hero { background: var(--primary-gradient); color: white; padding: 4rem 0; margin-bottom: 2rem; border-radius: 0 0 30px 30px; }
        .hero h1 { font-weight: 800; letter-spacing: -1px; }
        .navbar-custom { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 1rem 2rem; }
        .event-card { border: none; border-radius: 20px; background: white; box-shadow: var(--card-shadow); transition: all 0.3s ease; height: 100%; overflow: hidden; position: relative; }
        .event-card:hover { transform: translateY(-5px); box-shadow: var(--hover-shadow); }
        .card-body { padding: 2rem; }
        .badge-custom { background: #FFC627; color: #8C1D40; font-weight: 600; padding: 0.5em 1em; border-radius: 50px; }
        .meta-text { font-size: 0.9rem; color: #718096; display: flex; align-items: center; gap: 0.5rem; }
        .btn-register { background: #8C1D40; color: white; border: none; border-radius: 12px; padding: 0.8rem 1.5rem; font-weight: 600; width: 100%; transition: background 0.2s; }
        .btn-register:hover { background: #6a1630; color: white; }
        .role-switcher a { text-decoration: none; font-weight: 600; font-size: 0.9rem; margin-left: 10px; padding: 8px 16px; border-radius: 8px; transition: all 0.2s; }
        .role-admin { background-color: #e2e8f0; color: #2d3748; }
        .role-student { background-color: #ebf8ff; color: #3182ce; }
        .role-admin:hover { background-color: #cbd5e0; }
        .role-student:hover { background-color: #bee3f8; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php" style="color: #8C1D40;">
                <i class="bi bi-calendar-event-fill me-2"></i>ASU Event Hub
            </a>
            <div class="d-flex align-items-center">
                <span class="text-muted small me-3 d-none d-md-block">Quick Role Switch:</span>
                <div class="role-switcher">
                    <a href="?login_as=1" class="role-admin"><i class="bi bi-shield-lock me-1"></i> Admin</a>
                    <a href="?login_as=2" class="role-student"><i class="bi bi-mortarboard me-1"></i> Student</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero text-center">
        <div class="container">
            <h1 class="display-4 mb-3">Discover Campus Life</h1>
            <p class="lead opacity-75">Your one-stop platform for all events across ASU campuses.</p>
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="mt-4 bg-white text-dark d-inline-block px-4 py-2 rounded-pill shadow-sm">
                    <span class="fw-bold text-uppercase small text-muted">Currently Logged in as:</span>
                    <strong style="color: #8C1D40;"><?= $_SESSION['role'] ?></strong> 
                    <span class="mx-2">|</span>
                    <?php if($_SESSION['role'] == 'Admin'): ?>
                        <a href="admin.php" class="text-decoration-none fw-bold">Go to Dashboard &rarr;</a>
                    <?php else: ?>
                        <a href="my_events.php" class="text-decoration-none fw-bold">My Registrations &rarr;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h3 class="fw-bold mb-0">Upcoming Events</h3>
            <span class="text-muted">Showing <?= count($events) ?> approved events</span>
        </div>

        <div class="row g-4">
            <?php foreach ($events as $event): ?>
            <div class="col-lg-4 col-md-6">
                <div class="event-card h-100 d-flex flex-column">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge-custom"><?= htmlspecialchars($event['campusname']) ?></span>
                            
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'Admin'): ?>
                                <a href="?delete_event=<?= $event['eventid'] ?>" 
                                   class="btn btn-outline-danger btn-sm rounded-circle" 
                                   onclick="return confirm('Are you sure you want to delete this event?');"
                                   title="Delete Event">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php endif; ?>
                        </div>

                        <h5 class="card-title mb-2"><?= htmlspecialchars($event['title']) ?></h5>
                        <h6 class="text-muted mb-3 small fw-bold text-uppercase">
                            <?= htmlspecialchars($event['deptname']) ?>
                        </h6>
                        <p class="card-text text-secondary flex-grow-1">
                            <?= substr(htmlspecialchars($event['description']), 0, 100) ?>...
                        </p>
                        
                        <hr class="text-muted opacity-25 my-4">
                        
                        <div class="meta-text mb-4">
                            <i class="bi bi-clock"></i> 
                            <?= date("M j, g:i A", strtotime($event['starttime'])) ?>
                        </div>

                        <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'Student'): ?>
                            <form action="register.php" method="POST" class="mt-auto">
                                <input type="hidden" name="event_id" value="<?= $event['eventid'] ?>">
                                <button type="submit" class="btn-register">Register Now</button>
                            </form>
                        <?php elseif(!isset($_SESSION['user_id'])): ?>
                            <div class="mt-auto text-center p-2 bg-light rounded text-muted small">
                                Login to register
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <footer class="bg-white border-top py-3 mt-5">
        <div class="container d-flex justify-content-between align-items-center">
            <small class="text-muted">&copy; 2025 ASU Event Hub - Group 14</small>
            <div>
                <span class="badge bg-success rounded-pill px-3 py-2">
                    <i class="bi bi-database-fill-check me-2"></i>PostgreSQL Connected
                </span>
                <small class="text-muted ms-2">Host: 127.0.0.1</small>
            </div>
        </div>
    </footer>
</body>
</html>