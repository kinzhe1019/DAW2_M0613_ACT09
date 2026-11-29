<?php
// session_start() a la primera linia, com a privat.php. sense aixo $_SESSION esta buit
session_start();
/*
    ACTIVITAT 9 · Fitxers, CSV i JSON
    clients.php: la llista de tots els clients registrats.

    APARTAT 5 · La pagina de clients
    - Es una pagina privada: fa servir el mateix porter que privat.php de l'Activitat 8.
    - Crida llegeixClients() i no llegeixClientsCsv(), per aixo funciona amb els dos
      formats sense tocar res.
    - Si no hi ha cap client surt un missatge i un enllac al formulari, no una taula buida.
    - Si n'hi ha, surt quants n'hi ha i una taula amb tots. Les capcaleres de la taula
      les fa la funcio etiqueta() de l'Activitat 6.
*/

require_once 'config.php';
require_once 'funcions.php';

// el porter: si no ha iniciat sessio, cap al login. exit perque no envii la pagina igualment
if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}

// tots els clients, del format que digui FORMAT_DADES
$clients = llegeixClients();

// el titol ABANS del require del header
$titolPagina = 'Clients registrats';
require 'header.php';
?>

        <h2>Clients registrats</h2>

        <?php if (count($clients) === 0): ?>

            <!-- encara no s'ha registrat ningu (o s'ha esborrat la carpeta dades) -->
            <p>Encara no hi ha cap client registrat.</p>
            <a class="tornar" href="<?= PAG_FORMULARI ?>">Anar al formulari</a>

        <?php else: ?>

            <!-- count() diu quants clients hi ha a l'array -->
            <p>Hi ha <strong><?= count($clients) ?></strong> clients registrats.</p>

            <!-- array_keys($clients[0]) va dins del else a posta: si no hi ha clients
                 la posicio 0 no existeix i surt l'avis Undefined array key 0 -->
            <!-- la taula te moltes columnes i no hi cap als 500px del main,
                 per aixo va dins d'un div que fa scroll de costat (estils.css) -->
            <div class="taula-clients">
            <table>
                <tr>
                    <!-- les capcaleres surten de les claus del primer client -->
                    <?php foreach (array_keys($clients[0]) as $camp): ?>
                        <th><?= etiqueta($camp) ?></th>
                    <?php endforeach; ?>
                </tr>
                <!-- una fila per client, i dins una casella per cada dada -->
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <?php foreach ($client as $valor): ?>
                            <td><?= htmlspecialchars($valor) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
            </div>

            <!-- ampliacio: exporta.php baixa tots els clients en un fitxer clients.json -->
            <a class="tornar" href="exporta.php">Descarregar en JSON</a>

        <?php endif; ?>

<?php
// el peu tanca el main, el body i el html que ha obert el header
require 'footer.php';
