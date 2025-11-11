<?php
// Obsługa formularza po przesłaniu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pobierz dane z formularza
    $latitude = floatval($_POST['latitude']);
    $longitude = floatval($_POST['longitude']);
    $startDate = $_POST['startDate']; // Format: YYYY-MM-DD
    $numDays = intval($_POST['numDays']);
    $format = '24 hourly'; // Lub '12 hourly' dla co 12h
    $unit = 'm'; // 'm' dla metrycznych (Celsjusz), 'e' dla angielskich (Fahrenheit)

    try {
        // Utwórz klienta SOAP
        $client = new SoapClient('https://digital.weather.gov/xml/wsdl/ndfdXML.wsdl', [
            'location' => 'https://digital.weather.gov/xml/SOAP_server/ndfdXMLserver.php',
            'trace' => 1, // Do debugowania
            'exceptions' => true,
        ]);

        // Parametry żądania dla metody NDFDgenByDay
        $params = [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'startDate' => $startDate,
            'numDays' => $numDays,
            'Unit' => $unit,
            'XMLformat' => 'DWML', // Format odpowiedzi: DWML
            'format' => $format,
        ];

        // Wywołaj metodę
        $response = $client->NDFDgenByDay($params);

        // Parsuj XML odpowiedzi (dwmlOut to pole z danymi XML)
        $xml = simplexml_load_string($response->dwmlOut);
        if ($xml === false) {
            throw new Exception('Błąd parsowania XML');
        }

        // Wyświetl wyniki (przykładowo: temperatury max/min i warunki)
        echo "<h2>Prognoza pogody dla: Lat $latitude, Lon $longitude</h2>";
        echo "<table border='1'>";
        echo "<tr><th>Data</th><th>Temp. max (°C)</th><th>Temp. min (°C)</th><th>Warunki</th></tr>";

        $dates = $xml->data->{'time-layout'}->{'start-valid-time'};
        $maxTemps = $xml->data->parameters->temperature[0]->value;
        $minTemps = $xml->data->parameters->temperature[1]->value;
        $conditions = $xml->data->parameters->weather->{'weather-conditions'};

        for ($i = 0; $i < count($dates); $i++) {
            $date = date('Y-m-d', strtotime((string)$dates[$i]));
            $maxTemp = (string)$maxTemps[$i];
            $minTemp = (string)$minTemps[$i];
            $condition = (string)$conditions[$i]['weather-summary'];

            echo "<tr><td>$date</td><td>$maxTemp</td><td>$minTemp</td><td>$condition</td></tr>";
        }

        echo "</table>";
    } catch (SoapFault $fault) {
        echo "<p>Błąd SOAP: " . $fault->getMessage() . "</p>";
        // Do debugowania: echo $client->__getLastRequest(); echo $client->__getLastResponse();
    } catch (Exception $e) {
        echo "<p>Błąd: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Demo API SOAP - Pogoda</title>
</head>

<body>
    <h1>Formularz do pobierania prognozy pogody via SOAP</h1>
    <form method="POST">
        <label>Szerokość geograficzna (np. 52.23 dla Warszawy):</label><br>
        <input type="text" name="latitude" required><br><br>

        <label>Długość geograficzna (np. 21.01 dla Warszawy):</label><br>
        <input type="text" name="longitude" required><br><br>

        <label>Data startowa (YYYY-MM-DD, np. dzisiejsza):</label><br>
        <input type="date" name="startDate" required><br><br>

        <label>Liczba dni (1-7):</label><br>
        <input type="number" name="numDays" min="1" max="7" required><br><br>

        <input type="submit" value="Pobierz prognozę">
    </form>
</body>

</html>