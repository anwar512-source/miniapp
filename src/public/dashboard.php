<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit;
}

$admin = htmlspecialchars($_SESSION['user_email']);

// ── Traitement du formulaire d'ajout ──
$form_success = false;
$form_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_reclamation') {
    $new_etudiant = trim($_POST['etudiant'] ?? '');
    $new_filiere  = trim($_POST['filiere']  ?? '');
    $new_objet    = trim($_POST['objet']    ?? '');
    $new_type     = $_POST['type']          ?? 'Note';
    $new_priorite = $_POST['priorite']      ?? 'Moyenne';

    if ($new_etudiant === '' || $new_objet === '') {
        $form_error = 'Les champs Étudiant et Objet sont obligatoires.';
    } else {
        if (!isset($_SESSION['reclamations'])) {
            $_SESSION['reclamations'] = [];
        }
        $next_num = count($_SESSION['reclamations']) + 8; // après les 7 hardcodées
        $_SESSION['reclamations'][] = [
            'id'       => 'REC-2024-' . str_pad($next_num, 3, '0', STR_PAD_LEFT),
            'etudiant' => $new_etudiant,
            'filiere'  => $new_filiere ?: '—',
            'objet'    => $new_objet,
            'type'     => $new_type,
            'statut'   => 'En attente',
            'priorite' => $new_priorite,
            'date'     => date('d M. Y'),
        ];
        $form_success = true;
    }
}

// ── Données factices : réclamations étudiantes ──
$reclamations = [
    [
        'id'         => 'REC-2024-001',
        'etudiant'   => 'Amina Belhaj',
        'filiere'    => 'Informatique – L3',
        'objet'      => 'Erreur de note en Algorithmique',
        'type'       => 'Note',
        'statut'     => 'Résolue',
        'priorite'   => 'Haute',
        'date'       => '12 avr. 2026',
    ],
    [
        'id'         => 'REC-2024-002',
        'etudiant'   => 'Karim Ouali',
        'filiere'    => 'Génie Civil – M1',
        'objet'      => 'Absence injustifiée portée sur le relevé',
        'type'       => 'Présence',
        'statut'     => 'En cours',
        'priorite'   => 'Moyenne',
        'date'       => '14 avr. 2026',
    ],
    [
        'id'         => 'REC-2024-003',
        'etudiant'   => 'Sara Mansouri',
        'filiere'    => 'Droit – L2',
        'objet'      => 'Copie d\'examen non corrigée',
        'type'       => 'Examen',
        'statut'     => 'En attente',
        'priorite'   => 'Haute',
        'date'       => '15 avr. 2026',
    ],
    [
        'id'         => 'REC-2024-004',
        'etudiant'   => 'Yacine Ferhat',
        'filiere'    => 'Économie – L1',
        'objet'      => 'Diplôme non reçu après validation',
        'type'       => 'Administratif',
        'statut'     => 'En cours',
        'priorite'   => 'Haute',
        'date'       => '17 avr. 2026',
    ],
    [
        'id'         => 'REC-2024-005',
        'etudiant'   => 'Imane Chaoui',
        'filiere'    => 'Biologie – M2',
        'objet'      => 'Note de TP non comptabilisée',
        'type'       => 'Note',
        'statut'     => 'Résolue',
        'priorite'   => 'Basse',
        'date'       => '18 avr. 2026',
    ],
    [
        'id'         => 'REC-2024-006',
        'etudiant'   => 'Omar Tlemçani',
        'filiere'    => 'Physique – L3',
        'objet'      => 'Erreur sur le relevé de notes final',
        'type'       => 'Note',
        'statut'     => 'En attente',
        'priorite'   => 'Moyenne',
        'date'       => '20 avr. 2026',
    ],
    [
        'id'         => 'REC-2024-007',
        'etudiant'   => 'Leila Ait Ahmed',
        'filiere'    => 'Informatique – M1',
        'objet'      => 'Problème d\'inscription pédagogique',
        'type'       => 'Administratif',
        'statut'     => 'Rejetée',
        'priorite'   => 'Basse',
        'date'       => '21 avr. 2026',
    ],
];

// Fusionner avec les réclamations ajoutées via le formulaire (session)
if (!empty($_SESSION['reclamations'])) {
    $reclamations = array_merge($reclamations, $_SESSION['reclamations']);
}

$total    = count($reclamations);
$resolues = count(array_filter($reclamations, fn($r) => $r['statut'] === 'Résolue'));
$encours  = count(array_filter($reclamations, fn($r) => $r['statut'] === 'En cours'));
$attente  = count(array_filter($reclamations, fn($r) => $r['statut'] === 'En attente'));
$rejetees = count(array_filter($reclamations, fn($r) => $r['statut'] === 'Rejetée'));

$statut_cfg = [
    'Résolue'    => ['bg' => '#dcfce7', 'color' => '#16a34a', 'dot' => '#22c55e'],
    'En cours'   => ['bg' => '#fef9c3', 'color' => '#a16207', 'dot' => '#eab308'],
    'En attente' => ['bg' => '#f1f5f9', 'color' => '#475569', 'dot' => '#94a3b8'],
    'Rejetée'    => ['bg' => '#fef2f2', 'color' => '#dc2626', 'dot' => '#ef4444'],
];

$prio_cfg = [
    'Haute'   => ['color' => '#dc2626'],
    'Moyenne' => ['color' => '#d97706'],
    'Basse'   => ['color' => '#6366f1'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord — ReclamApp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 240px;
            height: 100vh;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            padding: 0;
            z-index: 100;
            border-right: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 1.4rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-brand .icon {
            width: 34px; height: 34px;
            background: #6366f1;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }

        .sidebar-brand .name {
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .sidebar-section {
            padding: 1.5rem 1rem 0.5rem;
            font-size: 0.65rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .sidebar-nav { flex: 1; padding: 0 0.75rem; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.6rem 0.75rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #94a3b8;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
            text-decoration: none;
        }

        .nav-item:hover    { background: rgba(255,255,255,0.05); color: #e2e8f0; }
        .nav-item.active   { background: rgba(99,102,241,0.15); color: #a5b4fc; }
        .nav-item i        { font-size: 1rem; width: 18px; text-align: center; }

        .nav-badge {
            margin-left: auto;
            background: rgba(99,102,241,0.2);
            color: #a5b4fc;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 1px 8px;
        }

        .sidebar-footer {
            padding: 1.2rem 1rem;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .user-block {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.75rem;
            border-radius: 8px;
            background: rgba(255,255,255,0.04);
        }

        .user-avatar {
            width: 32px; height: 32px;
            background: #6366f1;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-info .name  { font-size: 0.8rem; font-weight: 600; color: #e2e8f0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 110px; }
        .user-info .role  { font-size: 0.7rem; color: #64748b; }

        .btn-logout-side {
            margin-left: auto;
            color: #475569;
            font-size: 1rem;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            transition: color 0.15s;
            text-decoration: none;
        }

        .btn-logout-side:hover { color: #ef4444; }

        /* ── Main content ── */
        .main {
            margin-left: 240px;
            min-height: 100vh;
        }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 2rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h1 {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .topbar-date {
            font-size: 0.8rem;
            color: #94a3b8;
        }

        .btn-new {
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.45rem 1rem;
            font-size: 0.82rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: background 0.15s;
        }

        .btn-new:hover { background: #1e293b; }

        /* ── Page content ── */
        .content { padding: 2rem; }

        .page-header { margin-bottom: 1.75rem; }
        .page-header h2 { font-size: 1.2rem; font-weight: 700; color: #0f172a; letter-spacing: -0.025em; }
        .page-header p  { font-size: 0.85rem; color: #64748b; margin-top: 2px; }

        /* ── Stat cards ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem 1.4rem;
            transition: box-shadow 0.2s;
        }

        .stat-card:hover { box-shadow: 0 4px 16px rgba(15,23,42,0.08); }

        .stat-card .label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.04em;
            line-height: 1;
        }

        .stat-card .delta {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 0.4rem;
        }

        /* ── Table card ── */
        .table-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-card-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card-header h3 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #0f172a;
        }

        .table-card-header .count {
            font-size: 0.78rem;
            color: #64748b;
            background: #f1f5f9;
            border-radius: 6px;
            padding: 3px 10px;
        }

        table { width: 100%; border-collapse: collapse; }

        thead th {
            background: #f8fafc;
            padding: 0.7rem 1.25rem;
            font-size: 0.72rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid #f1f5f9;
            white-space: nowrap;
        }

        tbody td {
            padding: 0.95rem 1.25rem;
            font-size: 0.855rem;
            color: #334155;
            border-bottom: 1px solid #f8fafc;
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }

        .id-cell {
            font-size: 0.76rem;
            font-family: 'SF Mono', 'Fira Code', monospace;
            color: #94a3b8;
        }

        .etudiant-name { font-weight: 600; color: #0f172a; }
        .etudiant-filiere { font-size: 0.75rem; color: #94a3b8; margin-top: 1px; }

        .objet-cell { max-width: 260px; }

        .badge-type {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f1f5f9;
            color: #475569;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 0.75rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge-statut {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-statut .dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .prio-dot {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .btn-action {
            background: none;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 0.75rem;
            color: #475569;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.15s, border-color 0.15s;
        }

        .btn-action:hover { background: #f1f5f9; border-color: #cbd5e1; }

        @media (max-width: 1024px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
            .stat-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<!-- ══════════════════ SIDEBAR ══════════════════ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="icon">📋</div>
        <span class="name">ReclamApp</span>
    </div>

    <nav class="sidebar-nav" style="padding-top:1rem;">
        <a href="dashboard.php" class="nav-item active">
            <i class="bi bi-grid-1x2"></i> Tableau de bord
            <span class="nav-badge"><?php echo $total; ?></span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-block">
            <div class="user-avatar"><?php echo strtoupper(substr($admin, 0, 1)); ?></div>
            <div class="user-info">
                <div class="name"><?php echo $admin; ?></div>
                <div class="role">Administrateur</div>
            </div>
            <a href="logout.php" class="btn-logout-side" title="Se déconnecter">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</aside>

<!-- ══════════════════ MAIN ══════════════════ -->
<div class="main">

    <!-- Topbar -->
    <header class="topbar">
        <h1>Gestion des réclamations</h1>
        <div class="topbar-right">
            <span class="topbar-date">
                <i class="bi bi-calendar3 me-1"></i>
                <?php echo date('d M Y'); ?>
            </span>
            <button class="btn-new" data-bs-toggle="modal" data-bs-target="#modalReclamation">
                <i class="bi bi-plus-lg"></i> Nouvelle réclamation
            </button>
        </div>
    </header>

    <!-- Content -->
    <div class="content">

        <!-- Page header -->
        <div class="page-header">
            <h2>Bonjour, <?php echo $admin; ?> 👋</h2>
            <p>Voici un aperçu des réclamations étudiantes en cours.</p>
        </div>

        <?php if ($form_success): ?>
        <div class="alert-success-bar">
            <i class="bi bi-check-circle-fill"></i>
            Réclamation ajoutée avec succès et placée <strong>En attente</strong>.
        </div>
        <?php elseif ($form_error !== ''): ?>
        <div class="alert-error-bar">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?php echo htmlspecialchars($form_error); ?>
        </div>
        <?php endif; ?>

        <!-- Stat cards -->
        <div class="stat-grid">
            <div class="stat-card">
                <div class="label"><i class="bi bi-inbox" style="color:#6366f1;"></i> Total</div>
                <div class="value"><?php echo $total; ?></div>
                <div class="delta">Toutes réclamations</div>
            </div>
            <div class="stat-card">
                <div class="label"><i class="bi bi-check-circle" style="color:#16a34a;"></i> Résolues</div>
                <div class="value" style="color:#16a34a;"><?php echo $resolues; ?></div>
                <div class="delta"><?php echo round($resolues/$total*100); ?>% du total</div>
            </div>
            <div class="stat-card">
                <div class="label"><i class="bi bi-arrow-repeat" style="color:#d97706;"></i> En cours</div>
                <div class="value" style="color:#d97706;"><?php echo $encours; ?></div>
                <div class="delta">Traitement en cours</div>
            </div>
            <div class="stat-card">
                <div class="label"><i class="bi bi-clock" style="color:#94a3b8;"></i> En attente</div>
                <div class="value" style="color:#64748b;"><?php echo $attente; ?></div>
                <div class="delta">Nécessitent une action</div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-card-header">
                <h3><i class="bi bi-table me-2" style="color:#6366f1;"></i>Liste des réclamations</h3>
                <span class="count"><?php echo $total; ?> enregistrement<?php echo $total > 1 ? 's' : ''; ?></span>
            </div>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Étudiant</th>
                            <th>Objet</th>
                            <th>Type</th>
                            <th>Priorité</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reclamations as $r): ?>
                        <?php
                            $sc = $statut_cfg[$r['statut']] ?? ['bg'=>'#f1f5f9','color'=>'#475569','dot'=>'#94a3b8'];
                            $pc = $prio_cfg[$r['priorite']] ?? ['color'=>'#64748b'];
                        ?>
                        <tr>
                            <td class="id-cell"><?php echo $r['id']; ?></td>
                            <td>
                                <div class="etudiant-name"><?php echo htmlspecialchars($r['etudiant']); ?></div>
                                <div class="etudiant-filiere"><?php echo htmlspecialchars($r['filiere']); ?></div>
                            </td>
                            <td class="objet-cell"><?php echo htmlspecialchars($r['objet']); ?></td>
                            <td>
                                <span class="badge-type">
                                    <?php echo htmlspecialchars($r['type']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="prio-dot" style="color:<?php echo $pc['color']; ?>;">
                                    <i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>
                                    <?php echo $r['priorite']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-statut"
                                      style="background:<?php echo $sc['bg']; ?>;color:<?php echo $sc['color']; ?>;">
                                    <span class="dot" style="background:<?php echo $sc['dot']; ?>;"></span>
                                    <?php echo $r['statut']; ?>
                                </span>
                            </td>
                            <td style="color:#94a3b8;font-size:0.8rem;"><?php echo $r['date']; ?></td>
                            <td>
                                <button class="btn-action">Voir</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /main -->

<!-- ══════════ MODAL : Nouvelle réclamation ══════════ -->
<div class="modal fade" id="modalReclamation" tabindex="-1" aria-labelledby="modalReclamationLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:1px solid #e2e8f0;border-radius:14px;font-family:'Inter',sans-serif;">

            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;padding:1.25rem 1.5rem;">
                <div style="display:flex;align-items:center;gap:0.65rem;">
                    <div style="width:32px;height:32px;background:#6366f1;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.9rem;">📋</div>
                    <h5 class="modal-title" id="modalReclamationLabel"
                        style="font-size:0.95rem;font-weight:700;color:#0f172a;margin:0;">
                        Nouvelle réclamation
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <form method="POST" action="dashboard.php" novalidate>
                <input type="hidden" name="action" value="add_reclamation">

                <div class="modal-body" style="padding:1.5rem;display:flex;flex-direction:column;gap:1rem;">

                    <div>
                        <label class="modal-label" for="m_etudiant">Nom de l'étudiant <span style="color:#ef4444;">*</span></label>
                        <input type="text" id="m_etudiant" name="etudiant" class="modal-input"
                               placeholder="Ex : Mohamed Amine Bensalem" required>
                    </div>

                    <div>
                        <label class="modal-label" for="m_filiere">Filière / Niveau</label>
                        <input type="text" id="m_filiere" name="filiere" class="modal-input"
                               placeholder="Ex : Informatique – L3">
                    </div>

                    <div>
                        <label class="modal-label" for="m_objet">Objet de la réclamation <span style="color:#ef4444;">*</span></label>
                        <textarea id="m_objet" name="objet" class="modal-input" rows="3"
                                  placeholder="Décrivez brièvement la réclamation…" required
                                  style="resize:vertical;"></textarea>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div>
                            <label class="modal-label" for="m_type">Type</label>
                            <select id="m_type" name="type" class="modal-input">
                                <option value="Note">Note</option>
                                <option value="Examen">Examen</option>
                                <option value="Présence">Présence</option>
                                <option value="Administratif">Administratif</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div>
                            <label class="modal-label" for="m_priorite">Priorité</label>
                            <select id="m_priorite" name="priorite" class="modal-input">
                                <option value="Haute">🔴 Haute</option>
                                <option value="Moyenne" selected>🟡 Moyenne</option>
                                <option value="Basse">🔵 Basse</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="modal-footer" style="border-top:1px solid #f1f5f9;padding:1rem 1.5rem;gap:0.75rem;">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-modal-submit">
                        <i class="bi bi-plus-lg"></i> Soumettre la réclamation
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<style>
    /* ── Alertes inline ── */
    .alert-success-bar {
        background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;
        border-radius:10px;padding:0.75rem 1rem;font-size:0.85rem;
        display:flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem;
    }
    .alert-error-bar {
        background:#fef2f2;border:1px solid #fecaca;color:#dc2626;
        border-radius:10px;padding:0.75rem 1rem;font-size:0.85rem;
        display:flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem;
    }

    /* ── Modal form controls ── */
    .modal-label {
        display:block;font-size:0.78rem;font-weight:600;
        color:#374151;margin-bottom:0.35rem;
    }
    .modal-input {
        width:100%;border:1.5px solid #e2e8f0;border-radius:9px;
        padding:0.6rem 0.85rem;font-size:0.875rem;
        font-family:'Inter',sans-serif;color:#0f172a;
        background:#fff;outline:none;
        transition:border-color 0.18s,box-shadow 0.18s;
    }
    .modal-input::placeholder { color:#cbd5e1; }
    .modal-input:focus {
        border-color:#6366f1;
        box-shadow:0 0 0 3px rgba(99,102,241,0.12);
    }
    .btn-modal-cancel {
        background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:8px;
        padding:0.55rem 1.1rem;font-size:0.85rem;font-weight:600;
        color:#475569;cursor:pointer;font-family:'Inter',sans-serif;
        transition:background 0.15s;
    }
    .btn-modal-cancel:hover { background:#f1f5f9; }
    .btn-modal-submit {
        background:#0f172a;border:none;border-radius:8px;
        padding:0.55rem 1.25rem;font-size:0.85rem;font-weight:600;
        color:#fff;cursor:pointer;font-family:'Inter',sans-serif;
        display:flex;align-items:center;gap:0.4rem;
        transition:background 0.15s;
    }
    .btn-modal-submit:hover { background:#1e293b; }
</style>

<script>
// Rouvrir le modal automatiquement si erreur de validation côté serveur
<?php if ($form_error !== ''): ?>
document.addEventListener('DOMContentLoaded', function () {
    var modal = new bootstrap.Modal(document.getElementById('modalReclamation'));
    modal.show();
});
<?php endif; ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
