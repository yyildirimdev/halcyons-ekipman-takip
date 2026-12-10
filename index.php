<?php

require_once __DIR__ . '/includes/baslat.php';

if (!giris_yapildi_mi()) {
    yonlendir('giris.php');
}
yonlendir(rol_mu('oyuncu') ? 'bende.php' : 'envanter.php');
