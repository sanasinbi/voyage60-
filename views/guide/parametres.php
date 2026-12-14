<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'parametres';
$formAction = $baseUrl . '/index.php?page=guide&action=parametres';

require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
require BASE_PATH . '/views/partials/parametres_compte.php';
?>
        </main>
    </div>
<?php require BASE_PATH . '/views/partials/footer.php'; ?>