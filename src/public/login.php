<?php
session_start();

if (isset($_SESSION['user_email'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        require_once __DIR__ . '/../config/database.php';

        $stmt = $pdo->prepare('SELECT password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if ($row && $row['password'] === $password) {
            session_regenerate_id(true);
            $_SESSION['user_email'] = $email;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — ReclamApp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
        }

        /* ── Left panel ── */
        .panel-left {
            width: 44%;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            top: -120px; right: -120px;
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 70%);
            pointer-events: none;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -80px;
            width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(99,102,241,0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: #6366f1;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }

        .brand-name {
            color: #fff;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .panel-hero {
            position: relative;
            z-index: 1;
        }

        .panel-hero h2 {
            color: #fff;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.03em;
            margin-bottom: 1rem;
        }

        .panel-hero p {
            color: #94a3b8;
            font-size: 0.925rem;
            line-height: 1.7;
            max-width: 340px;
        }

        .panel-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .panel-stat {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 1rem 1.2rem;
        }

        .panel-stat .num {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .panel-stat .lbl {
            color: #64748b;
            font-size: 0.75rem;
            margin-top: 2px;
        }

        /* ── Right panel (form) ── */
        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: #fff;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        .form-box .form-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.03em;
            margin-bottom: 0.35rem;
        }

        .form-box .form-sub {
            color: #64748b;
            font-size: 0.875rem;
            margin-bottom: 2rem;
        }

        .field-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
            display: block;
        }

        .field-wrap {
            position: relative;
            margin-bottom: 1.1rem;
        }

        .field-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.95rem;
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.68rem 0.9rem 0.68rem 2.4rem;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            background: #fff;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }

        .field-input::placeholder { color: #cbd5e1; }

        .field-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }

        .btn-submit {
            width: 100%;
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: background 0.18s, transform 0.15s;
            margin-top: 0.5rem;
            letter-spacing: 0.01em;
        }

        .btn-submit:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 10px;
            padding: 0.65rem 1rem;
            font-size: 0.83rem;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .hint {
            margin-top: 1.5rem;
            padding: 0.75rem 1rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.78rem;
            color: #64748b;
        }

        .hint strong { color: #0f172a; }

        @media (max-width: 768px) {
            .panel-left { display: none; }
        }
    </style>
</head>
<body>

    <!-- Left branding panel -->
    <div class="panel-left">
        <div class="brand">
            <div class="brand-icon">📋</div>
            <span class="brand-name">ReclamApp</span>
        </div>

        <div class="panel-hero">
            <h2>Gérez vos réclamations étudiantes en toute simplicité.</h2>
            <p>Une plateforme centralisée pour recevoir, traiter et résoudre les réclamations académiques avec traçabilité complète.</p>
        </div>

        <div class="panel-stats">
            <div class="panel-stat">
                <div class="num">1 284</div>
                <div class="lbl">Réclamations traitées</div>
            </div>
            <div class="panel-stat">
                <div class="num">97%</div>
                <div class="lbl">Taux de résolution</div>
            </div>
            <div class="panel-stat">
                <div class="num">48h</div>
                <div class="lbl">Délai moyen</div>
            </div>
            <div class="panel-stat">
                <div class="num">12</div>
                <div class="lbl">Départements actifs</div>
            </div>
        </div>
    </div>

    <!-- Right form panel -->
    <div class="panel-right">
        <div class="form-box">
            <p class="form-title">Connexion administrateur</p>
            <p class="form-sub">Accédez à votre tableau de bord de gestion.</p>

            <?php if ($error !== ''): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
                <label class="field-label" for="email">Adresse email</label>
                <div class="field-wrap">
                    <i class="bi bi-envelope field-icon"></i>
                    <input class="field-input" type="email" id="email" name="email"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           placeholder="admin@example.com" required autofocus>
                </div>

                <label class="field-label" for="password">Mot de passe</label>
                <div class="field-wrap">
                    <i class="bi bi-lock field-icon"></i>
                    <input class="field-input" type="password" id="password" name="password"
                           placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-submit">
                    Se connecter &rarr;
                </button>
            </form>

            <div class="hint">
                <i class="bi bi-info-circle me-1"></i>
                Compte de démo : <strong>admin@example.com</strong> / <strong>password</strong>
            </div>
        </div>
    </div>

</body>
</html>
