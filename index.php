<?php
$hedef = '/ankaramessixd/index.php';

// Zaten ankaramessixd içindeysek yönlendirme yapma
if (strpos($_SERVER['REQUEST_URI'] ?? '', '/ankaramessixd/') === false) {
    if (!empty($_SERVER['QUERY_STRING'])) {
        $hedef .= '?' . $_SERVER['QUERY_STRING'];
    }
    header('Location: ' . $hedef, true, 302);
    exit;
}
// (Buraya normalde düşmez, sadece güvenlik için)
http_response_code(404);
exit;