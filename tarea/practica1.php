<h2>🕐 Reloj Espejo</h2>

<form method="POST">
    <label>Ingresa la hora (formato 24h):</label>
    <div class="inputs">
        <input type="text" name="horas" maxlength="2" placeholder="HH"
            value="<?= isset($_POST['horas']) ? htmlspecialchars($_POST['horas']) : '' ?>">
        <span>:</span>
        <input type="text" name="minutos" maxlength="2" placeholder="MM"
            value="<?= isset($_POST['minutos']) ? htmlspecialchars($_POST['minutos']) : '' ?>">
    </div>
    <button type="submit">Ver en el espejo</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $horas   = trim($_POST['horas']);
    $minutos = trim($_POST['minutos']);

    if (!is_numeric($horas) || !is_numeric($minutos)) {
        echo "<div class='error'>Por favor ingresa solo números.</div>";
    } else {

        $horas   = (int)$horas;
        $minutos = (int)$minutos;

        if ($horas < 0 || $horas > 23) {
            echo "<div class='error'>La hora debe estar entre 0 y 23.</div>";
        } elseif ($minutos < 0 || $minutos > 59) {
            echo "<div class='error'>Los minutos deben estar entre 0 y 59.</div>";
        } else {

            if ($minutos === 0) {
                $minutos_espejo = 0;
                $horas_espejo   = 24 - $horas;
                if ($horas_espejo === 24) $horas_espejo = 0;
            } else {
                $minutos_espejo = 60 - $minutos;
                $horas_espejo   = 23 - $horas;
            }

            $original  = sprintf('%02d:%02d', $horas, $minutos);
            $resultado = sprintf('%02d:%02d', $horas_espejo, $minutos_espejo);

            echo "
            <div class='resultado'>
                <div class='hora-original'>Hora original: <strong>{$original}</strong></div>
                <div class='hora-espejo'>{$resultado}</div>
            </div>";
        }
    }
}
?>