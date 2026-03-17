<?php
include_once __DIR__ . '/../config/db.php';
include_once __DIR__ . '/lang.php';
include_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kori ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-box {
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .card-box:hover { transform: translateY(-2px); }
        .navbar-brand { font-weight: bold; font-size: 1.4rem; }
        .sidebar { min-height: calc(100vh - 56px); background: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.05); }
        .sidebar .nav-link { color: #333; padding: 10px 20px; border-radius: 8px; margin: 2px 8px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #198754; color: #fff; }
        .sidebar .nav-link i { margin-right: 8px; }
        .btn-whatsapp { background: #25D366; color: #fff; border: none; }
        .btn-whatsapp:hover { background: #1da851; color: #fff; }
        .table th { background: #198754; color: #fff; }
        @media print {
            .no-print { display: none !important; }
            .navbar, .sidebar { display: none !important; }
        }
        @media (max-width: 768px) {
            .sidebar { min-height: auto; }
            .main-content { padding: 10px !important; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success no-print">
    <div class="container-fluid">
        <a class="navbar-brand" href="/index.php">
            <i class="bi bi-gem"></i> Kori ERP
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/index.php"><i class="bi bi-speedometer2"></i> <?php echo t('dashboard'); ?></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><?php echo t('master'); ?></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/modules/customers/list.php"><?php echo t('customers'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/products/list.php"><?php echo t('products'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/workers/list.php"><?php echo t('workers'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/vehicles/list.php"><?php echo t('vehicles'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/quarry_locations/list.php"><?php echo t('quarry_locations'); ?></a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/modules/production/list.php"><i class="bi bi-hammer"></i> <?php echo t('production'); ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/modules/sales/list.php"><i class="bi bi-receipt"></i> <?php echo t('sales'); ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/modules/stock/index.php"><i class="bi bi-box-seam"></i> <?php echo t('stock'); ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/modules/expenses/list.php"><i class="bi bi-cash-stack"></i> <?php echo t('expenses'); ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/modules/accounts/receipts.php"><i class="bi bi-wallet2"></i> <?php echo t('receipts'); ?></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-bar-chart"></i> <?php echo t('reports'); ?></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/modules/reports/production.php"><?php echo t('daily_production_report'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/reports/sales.php"><?php echo t('sales_report'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/reports/stock.php"><?php echo t('stock_report'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/reports/expenses.php"><?php echo t('expense_report'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/reports/pending.php"><?php echo t('pending_report'); ?></a></li>
                        <li><a class="dropdown-item" href="/modules/accounts/ledger.php"><?php echo t('customer_ledger'); ?></a></li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a href="?lang=en" class="btn btn-light btn-sm">EN</a>
                <a href="?lang=ml" class="btn btn-warning btn-sm">മല</a>
                <?php if (isLoggedIn()): ?>
                    <span class="text-white me-2"><i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></span>
                    <a href="/logout.php" class="btn btn-outline-light btn-sm"><?php echo t('logout'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div class="container-fluid py-3 main-content">
