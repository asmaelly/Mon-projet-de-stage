<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-building"></i>
            <h2>MA DOMICILIATION</h2>
        </div>
        
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active">
                <i class="fas fa-home"></i>
                <span>Tableau de bord</span>
            </a>
            <a href="client/list_clients.php" class="nav-item">
                <i class="fas fa-building"></i>
                <span>Entreprises</span>
            </a>
            <a href="service/list_service.php" class="nav-item">
                <i class="fas fa-concierge-bell"></i>
                <span>Services</span>
            </a>
            <a href="contact/list_contacts.php" class="nav-item">
                <i class="fas fa-address-book"></i>
                <span>Contacts</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div>
                    <p class="user-name"><?php echo $_SESSION["admin"]; ?></p>
                    <p class="user-role">Administrateur</p>
                </div>
            </div>
            <a href="logout.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <div class="welcome-section">
                <h1>Tableau de bord</h1>
                <p>Bienvenue sur votre espace d'administration</p>
            </div>
        </header>

        <!-- Stats Cards -->
        <section class="stats-section">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Entreprises</p>
                    <h3 class="stat-value">
                        <?php
                        include "connexion.php";
                        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM clients");
                        $row = mysqli_fetch_assoc($result);
                        echo $row['count'];
                        ?>
                    </h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Services</p>
                    <h3 class="stat-value">
                        <?php
                        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM services");
                        $row = mysqli_fetch_assoc($result);
                        echo $row['count'];
                        ?>
                    </h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Contacts</p>
                    <h3 class="stat-value">
                        <?php
                        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM contacts");
                        $row = mysqli_fetch_assoc($result);
                        echo $row['count'];
                        ?>
                    </h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Actifs</p>
                    <h3 class="stat-value">
                        <?php
                        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM services WHERE status='actif'");
                        $row = mysqli_fetch_assoc($result);
                        echo $row['count'];
                        ?>
                    </h3>
                </div>
            </div>
        </section>

                 

        <!-- Quick Links Section -->
        <section class="quick-links">
            <h3 class="section-title">Accès rapides</h3>
            <div class="links-grid">
                <a href="client/add_client.php" class="quick-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Nouvelle entreprise</span>
                </a>
                <a href="service/add_service.php" class="quick-link">
                    <i class="fas fa-briefcase"></i>
                    <span>Nouveau service</span>
                </a>
                <a href="contact/add_contacts.php" class="quick-link">
                    <i class="fas fa-user-plus"></i>
                    <span>Nouveau contact</span>
                </a>
            </div>
        </section>
    </main>

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: "Poppins", sans-serif;
        background: #f0f2f5;
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
        width: 280px;
        background: linear-gradient(180deg, #1e3a5f 0%, #0d1b2a 100%);
        color: #fff;
        display: flex;
        flex-direction: column;
        position: fixed;
        height: 100vh;
        left: 0;
        top: 0;
        box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        z-index: 1000;
    }

    .sidebar-header {
        padding: 30px 25px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .sidebar-header i {
        font-size: 32px;
        color: #4dabf7;
    }

    .sidebar-header h2 {
        font-size: 18px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .sidebar-nav {
        flex: 1;
        padding: 20px 0;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 25px;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .nav-item i {
        font-size: 18px;
        width: 24px;
    }

    .nav-item:hover {
        background: rgba(77, 171, 247, 0.1);
        color: #4dabf7;
        border-left-color: #4dabf7;
    }

    .nav-item.active {
        background: rgba(77, 171, 247, 0.15);
        color: #4dabf7;
        border-left-color: #4dabf7;
        font-weight: 500;
    }

    .sidebar-footer {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding: 20px 25px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .user-info i {
        font-size: 40px;
        color: #4dabf7;
    }

    .user-name {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 2px;
    }

    .user-role {
        font-size: 12px;
        color: #94a3b8;
    }

    .logout-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        background: rgba(230, 57, 70, 0.1);
        border-radius: 8px;
        color: #e63946;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .logout-link:hover {
        background: #e63946;
        color: #fff;
    }

    /* Main Content */
    .main-content {
        flex: 1;
        margin-left: 280px;
        padding: 30px 40px;
        background: #f0f2f5;
    }

    /* Top Bar */
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .welcome-section h1 {
        font-size: 32px;
        color: #1e293b;
        margin-bottom: 5px;
        font-weight: 700;
    }

    .welcome-section p {
        color: #64748b;
        font-size: 14px;
    }

    .top-actions {
        display: flex;
        gap: 15px;
    }

    .icon-btn {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        border: none;
        background: #fff;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .icon-btn:hover {
        background: #4dabf7;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(77, 171, 247, 0.3);
    }

    .icon-btn .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #e63946;
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Stats Section */
    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: #fff;
        padding: 25px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #fff;
    }

    .stat-icon.blue { background: linear-gradient(135deg, #4dabf7 0%, #3b99e8 100%); }
    .stat-icon.green { background: linear-gradient(135deg, #5deb8b 0%, #3dd16e 100%); }
    .stat-icon.orange { background: linear-gradient(135deg, #ff9f40 0%, #ff7b00 100%); }
    .stat-icon.purple { background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%); }

    .stat-label {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
    }

    /* Actions Grid */
    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .module-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .module-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .module-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .module-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #fff;
    }

    .module-header h3 {
        font-size: 18px;
        color: #1e293b;
        font-weight: 600;
    }

    .module-description {
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .module-actions {
        display: flex;
        gap: 12px;
    }

    .action-btn {
        flex: 1;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .action-btn.primary {
        background: linear-gradient(135deg, #4dabf7 0%, #3b99e8 100%);
        color: #fff;
    }

    .action-btn.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(77, 171, 247, 0.4);
    }

    .action-btn.secondary {
        background: #f1f5f9;
        color: #475569;
    }

    .action-btn.secondary:hover {
        background: #e2e8f0;
    }

    /* Quick Links */
    .quick-links {
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 20px;
        color: #1e293b;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .links-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .quick-link {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
        color: #475569;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .quick-link i {
        font-size: 20px;
        color: #4dabf7;
    }

    .quick-link:hover {
        background: #4dabf7;
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(77, 171, 247, 0.3);
    }

    .quick-link:hover i {
        color: #fff;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .sidebar {
            width: 70px;
        }

        .sidebar-header h2,
        .nav-item span,
        .user-info div,
        .logout-link span {
            display: none;
        }

        .sidebar-header {
            justify-content: center;
        }

        .nav-item {
            justify-content: center;
        }

        .main-content {
            margin-left: 70px;
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            display: none;
        }

        .main-content {
            margin-left: 0;
            padding: 20px;
        }

        .top-bar {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .welcome-section h1 {
            font-size: 24px;
        }
    }
    </style>

</body>
</html>