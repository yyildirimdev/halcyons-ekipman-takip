<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Bu araç yalnızca komut satırından çalışır.');
}
if ($argc < 2) {
    exit("Kullanım: php araclar/parola_hash_olustur.php <parola>\n");
}
echo password_hash($argv[1], PASSWORD_DEFAULT) . PHP_EOL;
