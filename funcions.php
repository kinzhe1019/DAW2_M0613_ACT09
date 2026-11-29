<?php
declare(strict_types=1);
/*
    ACTIVITAT 6 · Modularitzar el codi
    funcions.php: totes les funcions pròpies del projecte.

    APARTAT 3 · funcions.php
    - camp(): recull un camp de text del formulari ja net d'espais.
    - etiqueta(): converteix la clau de l'array en un text llegible per a la taula.
    - Totes porten tipus als paràmetres, tipus de retorn i el seu PHPDoc.
    - Aquest fitxer tampoc escriu res a la pantalla, només declara funcions.

    A l'entrega diu "les quatre funcions", així que a part de camp() i etiqueta()
    he passat a funcions dues coses més de l'Activitat 3:
    - massaCurt(): la comprovació de la llargada mínima, que estava repetida
      (nom d'usuari i contrasenya).
    - missatgeTipus(): el missatge segons el tipus de client (l'ampliació 2).
*/

/**
 * Recull un camp de text del formulari ja net d'espais.
 *
 * @param string $camp    Nom del camp (l'atribut name del formulari)
 * @param string $defecte Valor si el camp no ha arribat
 * @return string         El valor net
 */
function camp(string $camp, string $defecte = ''): string
{
    // es el mateix que feia a l'activitat 3 dotze vegades, pero escrit un sol cop.
    // ?? posa el valor per defecte si el camp no ha arribat, i trim() treu els espais
    return trim($_POST[$camp] ?? $defecte);
}

/**
 * Converteix la clau de l'array en una etiqueta llegible.
 *
 * @param string $clau Clau de l'array ('cp', 'naixement'...)
 * @return string      Etiqueta per mostrar a la taula
 */
function etiqueta(string $clau): string
{
    // un array amb el nom intern de cada camp i el text que vull que vegi l'usuari
    $noms = [
        'nom'        => 'Nom',
        'cognoms'    => 'Cognoms',
        'naixement'  => 'Data de naixement',
        'telefon'    => 'Telèfon',
        'correu'     => 'Correu electrònic',
        'usuari'     => "Nom d'usuari",
        'carrer'     => 'Carrer i número',
        'poblacio'   => 'Població',
        'cp'         => 'Codi postal',
        'tipus'      => 'Tipus de client',
        'origen'     => 'Com ens has conegut',
        'butlleti'   => 'Vol rebre ofertes',
        'condicions' => 'Accepta les condicions',
        // activitat 9 (ampliacio): la data i l'hora del registre
        'data'       => 'Data de registre',
    ];

    // si la clau no esta a la llista no peta: torna el nom amb la primera lletra en majuscula
    return $noms[$clau] ?? ucfirst($clau);
}

/**
 * Diu si un text té menys caràcters dels que toca.
 *
 * @param string $text   El text que vull comprovar
 * @param int    $minim  Quants caràcters ha de tenir com a mínim
 * @return bool          true si és massa curt
 */
function massaCurt(string $text, int $minim): bool
{
    // strlen compta els caracters del text
    return strlen($text) < $minim;
}

/**
 * Torna el missatge que toca segons el tipus de client.
 *
 * @param string $tipus El tipus de client triat ('particular', 'empresa' o 'estudiant')
 * @return string       El missatge per mostrar al resum
 */
function missatgeTipus(string $tipus): string
{
    // igual que l'ampliacio 2 de l'activitat 3, pero ara dins d'una funcio
    if ($tipus === 'empresa') {
        return 'Com que ets una empresa, et farem factura de totes les compres.';
    } elseif ($tipus === 'estudiant') {
        return 'Com que ets estudiant, tens un 10% de descompte a tota la botiga.';
    } else {
        return "Com que ets particular, tens l'enviament gratis a partir de 50 €.";
    }
}

/*
    ACTIVITAT 8 · El login

    APARTAT 3 · La funció que comprova
    - comprovaCredencials(): mira si l'usuari existeix i si la contrasenya és bona.
    - Torna les dades de l'usuari si tot és correcte, i null si no ho és.
    - El ? de ?array vol dir que pot tornar un array o null. Sense el ?, el return null
      donaria un error fatal, perquè PHP fa complir el tipus que has promès.
*/

/**
 * Comprova un usuari i una contrasenya contra la llista d'usuaris.
 *
 * @param string $usuari Nom d'usuari escrit al formulari
 * @param string $clau   Contrasenya escrita al formulari
 * @return array|null    Dades de l'usuari, o null si no són correctes
 */
function comprovaCredencials(string $usuari, string $clau): ?array
{
    // si el nom d'usuari no esta a la llista de config.php, ja no cal mirar la contrasenya
    if (!isset(USUARIS[$usuari])) {
        return null;
    }

    // password_verify troba el tros aleatori que hi ha dins del hash i compara amb ell.
    // no es pot fer amb === perque el hash surt diferent cada vegada
    if (!password_verify($clau, USUARIS[$usuari]['hash'])) {
        return null;
    }

    // tot correcte: torno l'array de l'usuari (amb el 'nom' i el 'hash')
    return USUARIS[$usuari];
}

/*
    AMPLIACIÓ · Un missatge diferent segons l'hora
    - salutacio(): bon dia, bona tarda o bona nit. La fa servir privat.php.
*/

/**
 * Torna la salutació que toca segons l'hora del dia.
 *
 * @return string 'Bon dia', 'Bona tarda' o 'Bona nit'
 */
function salutacio(): string
{
    // date('G') torna l'hora de 0 a 23 (sense zero davant) com a text.
    // amb (int) la passo a numero per poder-la comparar
    $hora = (int) date('G');

    // de 6 a 13 bon dia, de 14 a 19 bona tarda, i la resta bona nit
    if ($hora >= 6 && $hora < 14) {
        return 'Bon dia';
    } elseif ($hora >= 14 && $hora < 20) {
        return 'Bona tarda';
    } else {
        return 'Bona nit';
    }
}

/*
    ACTIVITAT 9 · Fitxers, CSV i JSON

    APARTAT 2 · Fer-ho amb CSV
    - desaClientCsv(): afegeix un client al final del fitxer clients.csv.
    - llegeixClientsCsv(): torna tots els clients del fitxer en un array d'arrays.
    - El fitxer s'obre amb el mode 'a' (afegir al final). Amb 'w' cada registre nou
      esborraria tots els d'abans.
    - Faig servir fputcsv() i no implode(','). Si una adreca porta una coma,
      fputcsv() posa el camp entre cometes i el fitxer no es trenca.
*/

/**
 * Afegeix un client al fitxer CSV.
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClientCsv(array $client): bool
{
    // si la carpeta dades no existeix la creo. sense aixo fopen dona Permission denied
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    // ho miro ABANS d'obrir-lo, perque fopen amb 'a' ja el crea i despres sempre existiria
    $esNou = !file_exists(FITXER_CSV);

    // 'a' vol dir afegir al final. si no es pot obrir torna false
    $fitxer = fopen(FITXER_CSV, 'a');
    if ($fitxer === false) {
        return false;
    }

    // la fila de capcaleres nomes la primera vegada.
    // array_keys() torna les claus de l'array: nom, cognoms, correu...
    if ($esNou) {
        fputcsv($fitxer, array_keys($client));
    }

    // i la fila amb les dades del client. array_values() torna nomes els valors
    fputcsv($fitxer, array_values($client));

    // sempre tancar el fitxer quan acabo
    fclose($fitxer);
    return true;
}

/**
 * Llegeix tots els clients del fitxer CSV.
 *
 * @return array Array d'arrays associatius, un per client (buit si no n'hi ha cap)
 */
function llegeixClientsCsv(): array
{
    // si encara no s'ha registrat ningu el fitxer no existeix.
    // torno un array buit i aixi clients.php no peta el primer dia
    if (!file_exists(FITXER_CSV)) {
        return [];
    }

    // 'r' vol dir nomes llegir
    $fitxer = fopen(FITXER_CSV, 'r');

    // la primera linia del fitxer son les capcaleres (nom, cognoms...)
    $capcaleres = fgetcsv($fitxer);

    // fgetcsv() llegeix una linia cada vegada i torna false quan arriba al final.
    // array_combine() ajunta les capcaleres (claus) amb la fila (valors) i em torna
    // el mateix tipus d'array associatiu que tenia al formulari
    $clients = [];
    while (($fila = fgetcsv($fitxer)) !== false) {
        $clients[] = array_combine($capcaleres, $fila);
    }

    fclose($fitxer);
    return $clients;
}

/*
    APARTAT 3 · Fer-ho amb JSON
    - llegeixClientsJson(): llegeix el fitxer sencer i el converteix en un array.
    - desaClientJson(): llegeix tots els clients, hi afegeix el nou i reescriu el fitxer.
    - Amb JSON no es pot fer servir FILE_APPEND. Ho he provat desant dos clients amb
      FILE_APPEND i al fitxer queden dues llistes enganxades, amb un ][ al mig.
      Despres json_decode() torna NULL i json_last_error_msg() diu "Syntax error",
      perque un fitxer JSON nomes pot tenir una sola estructura.
    - Per aixo desar en JSON son tres passos: llegir-ho tot, afegir-hi el client
      i tornar-ho a escriure tot. Amb mil clients es reescriuen els mil cada vegada.
*/

/**
 * Llegeix tots els clients del fitxer JSON.
 *
 * @return array Array d'arrays associatius, un per client (buit si no n'hi ha cap)
 */
function llegeixClientsJson(): array
{
    // igual que amb el CSV: si no hi ha fitxer, array buit
    if (!file_exists(FITXER_JSON)) {
        return [];
    }

    // file_get_contents() llegeix tot el fitxer de cop i el torna com un text
    $text = file_get_contents(FITXER_JSON);

    // el true fa que torni arrays associatius i no objectes
    $clients = json_decode($text, true);

    // si el fitxer esta malmes, json_decode torna null. llavors torno un array buit
    if (!is_array($clients)) {
        return [];
    }

    return $clients;
}

/**
 * Afegeix un client al fitxer JSON.
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClientJson(array $client): bool
{
    // la carpeta, igual que a desaClientCsv()
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    // 1. llegir-ho tot
    $clients = llegeixClientsJson();

    // 2. afegir-hi el nou al final de l'array
    $clients[] = $client;

    // 3. reescriure-ho tot.
    // JSON_PRETTY_PRINT: amb salts de linia i sagnat, si no surt tot en una linia.
    // JSON_UNESCAPED_UNICODE: els accents surten be i no com a \u00e8
    $text = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    // file_put_contents() torna false si no ha pogut escriure
    return file_put_contents(FITXER_JSON, $text) !== false;
}

/*
    APARTAT 4 · Triar el format amb una linia
    - desaClient() i llegeixClients() miren FORMAT_DADES de config.php i criden
      la funcio del format que toca.
    - processa.php i clients.php nomes criden aquestes dues, aixi no saben en quin
      format es desen les dades i no els cal saber-ho.
*/

/**
 * Desa un client en el format triat a config.php.
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClient(array $client): bool
{
    if (FORMAT_DADES === 'json') {
        return desaClientJson($client);
    }
    // si no es json, csv
    return desaClientCsv($client);
}

/**
 * Llegeix tots els clients del format triat a config.php.
 *
 * @return array Array d'arrays associatius, un per client
 */
function llegeixClients(): array
{
    if (FORMAT_DADES === 'json') {
        return llegeixClientsJson();
    }
    return llegeixClientsCsv();
}

// no tanco el php al final per si queda algun espai, igual que a config.php
