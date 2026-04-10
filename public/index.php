<?php
/**
 * IP info
 * Displays User IP and Network Information
 * Bilingual: Arabic & French
 */

// Function to get the client IP address
function getClientIP() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

// Get User Agent for browser/OS info
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

// Determine language (default to French, toggleable)
$lang = isset($_GET['lang']) && $_GET['lang'] === 'ar' ? 'ar' : 'fr';

$translations = [
    'fr' => [
        'title' => 'Quelle est mon adresse IP ?',
        'subtitle' => 'Informations de connexion pour le support IT',
        'ip_label' => 'Votre Adresse IP',
        'browser_label' => 'Navigateur / Système',
        'hostname_label' => 'Nom d\'hôte',
        'copy_btn' => 'Copier l\'IP',
        'copied' => 'Copié !',
        'footer' => 'Veuillez communiquer ces informations à votre technicien support.',
        'dir' => 'ltr'
    ],
    'ar' => [
        'title' => 'ما هو عنوان IP الخاص بي؟',
        'subtitle' => 'معلومات الاتصال لدعم تكنولوجيا المعلومات',
        'ip_label' => 'عنوان IP الخاص بك',
        'browser_label' => 'المتصفح / النظام',
        'hostname_label' => 'اسم المضيف',
        'copy_btn' => 'نسخ العنوان',
        'copied' => 'تم النسخ!',
        'footer' => 'يرجى تزويد فني الدعم بهذه المعلومات.',
        'dir' => 'rtl'
    ]
];

$t = $translations[$lang];
$clientIP = getClientIP();
$hostname = gethostbyaddr($clientIP);

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $t['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['title']; ?></title>
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1e293b;
            --text-muted: #64748b;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            width: 90%;
            max-width: 500px;
            background: var(--card);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .lang-switch {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 1rem;
        }
        .lang-switch a {
            text-decoration: none;
            color: var(--primary);
            font-weight: bold;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border: 1px solid var(--primary);
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .lang-switch a:hover {
            background: var(--primary);
            color: white;
        }
        h1 { margin: 0.5rem 0; font-size: 1.5rem; }
        p.subtitle { color: var(--text-muted); margin-bottom: 2rem; }
        
        .info-box {
            background: #f1f5f9;
            padding: 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .label {
            font-size: 0.875rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }
        .value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            word-break: break-all;
        }
        .details {
            text-align: <?php echo $lang === 'ar' ? 'right' : 'left'; ?>;
            font-size: 0.9rem;
            border-top: 1px solid #e2e8f0;
            padding-top: 1rem;
        }
        .detail-item { margin-bottom: 0.75rem; }
        .detail-label { font-weight: 600; color: var(--text-muted); }
        
        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            margin-top: 1rem;
        }
        .btn:active { transform: scale(0.98); }
        
        footer {
            margin-top: 2rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="lang-switch">
            <?php if($lang === 'fr'): ?>
                <a href="?lang=ar">العربية</a>
            <?php else: ?>
                <a href="?lang=fr">Français</a>
            <?php endif; ?>
        </div>

        <h1><?php echo $t['title']; ?></h1>
        <p class="subtitle"><?php echo $t['subtitle']; ?></p>

        <div class="info-box">
            <div class="label"><?php echo $t['ip_label']; ?></div>
            <div class="value" id="ip-address"><?php echo $clientIP; ?></div>
            <button class="btn" onclick="copyIP()"><?php echo $t['copy_btn']; ?></button>
        </div>

        <div class="details">
            <div class="detail-item">
                <div class="detail-label"><?php echo $t['hostname_label']; ?>:</div>
                <div><?php echo $hostname; ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label"><?php echo $t['browser_label']; ?>:</div>
                <div style="font-size: 0.8rem;"><?php echo $userAgent; ?></div>
            </div>
        </div>

        <footer>
            <?php echo $t['footer']; ?>
        </footer>
    </div>

    <script>
        function copyIP() {
            const ip = document.getElementById('ip-address').innerText;
            navigator.clipboard.writeText(ip).then(() => {
                const btn = document.querySelector('.btn');
                const originalText = btn.innerText;
                btn.innerText = '<?php echo $t['copied']; ?>';
                setTimeout(() => {
                    btn.innerText = originalText;
                }, 2000);
            });
        }
    </script>
</body>
</html>
