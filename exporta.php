<?php
// session_start() a la primera linia, perque aquesta pagina tambe es privada
session_start();
/*
    ACTIVITAT 9 · Fitxers, CSV i JSON
    exporta.php: envia tots els clients al navegador com un fitxer per baixar.

    AMPLIACIO · Un boto per descarregar-ho
    - No inclou header.php ni footer.php: no envia una pagina, envia un fitxer.
    - Content-Type diu que el que arriba es JSON, i Content-Disposition: attachment
      fa que el navegador el baixi amb el nom clients.json en lloc d'ensenyar-lo.
    - Hi poso el mateix porter que a clients.php: les dades dels clients no les
      ha de poder baixar qualsevol.
*/

require_once 'config.php';
require_once 'funcions.php';

// el porter, igual que a clients.php
if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}

// llegeixClients(), aixi funciona tant si es desa en csv com en json
$clients = llegeixClients();

// el converteixo a text JSON amb les mateixes banderes que desaClientJson()
$json = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// les capcaleres van ABANS de l'echo, si no surt l'avis de headers already sent
header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="clients.json"');
echo $json;
