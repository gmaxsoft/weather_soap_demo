# Demo API SOAP - Pobieranie Prognozy Pogody

Ten projekt to proste demo edukacyjne pokazujące, jak używać API SOAP w PHP do pobierania danych pogodowych z serwisu NOAA (National Weather Service). Używa darmowego, publicznego API National Digital Forecast Database (NDFD), które dostarcza prognozę pogody głównie dla Stanów Zjednoczonych, ale można testować z dowolnymi współrzędnymi geograficznymi.

API zwraca dane w formacie XML, które są parsowane i wyświetlane w tabeli HTML.

## Wymagania
- Serwer PHP (wersja >= 5.6, zalecana 7+ lub 8+).
- Włączone rozszerzenie SOAP w PHP (w pliku `php.ini` dodaj lub odkomentuj linię: `extension=soap`).
- Lokalny serwer do testów, np. XAMPP, MAMP, lub serwer online obsługujący PHP.
- Brak dodatkowych bibliotek - wszystko wbudowane w PHP.

## Instalacja
1. Pobierz lub skopiuj plik `weather_soap_demo.php` do katalogu serwera PHP (np. `htdocs` w XAMPP).
2. Uruchom serwer PHP.
3. Otwórz plik w przeglądarce, np. `http://localhost/weather_soap_demo.php`.

Nie wymaga instalacji zależności - kod jest samodzielny.

## Użycie
1. Otwórz stronę w przeglądarce - zobaczysz formularz HTML.
2. Wypełnij pola:
   - **Szerokość geograficzna**: Wartość dziesiętna, np. `52.23` dla Warszawy.
   - **Długość geograficzna**: Wartość dziesiętna, np. `21.01` dla Warszawy.
   - **Data startowa**: Format YYYY-MM-DD, np. dzisiejsza data.
   - **Liczba dni**: Liczba całkowita od 1 do 7.
3. Kliknij "Pobierz prognozę".
4. Wynik: Tabela z prognozą (data, temp. max/min w °C, warunki pogodowe).

Kod obsługuje błędy (np. SoapFault) i wyświetla komunikaty.

### Parametry API (można modyfikować w kodzie)
- `format`: `'24 hourly'` (co 24h) lub `'12 hourly'` (co 12h).
- `unit`: `'m'` (metryczne, °C) lub `'e'` (angielskie, °F).
- Metoda SOAP: `NDFDgenByDay` - pobiera podsumowaną prognozę na dni.

## Przykład
### Dane wejściowe (w formularzu):
- Szerokość: 52.23
- Długość: 21.01
- Data startowa: 2025-11-11 (dzisiejsza data)
- Liczba dni: 3

### Przykładowy wynik (wyświetlony na stronie):
```
Prognoza pogody dla: Lat 52.23, Lon 21.01

| Data       | Temp. max (°C) | Temp. min (°C) | Warunki          |
|------------|----------------|----------------|------------------|
| 2025-11-11 | 10             | 5              | Partly Cloudy    |
| 2025-11-12 | 12             | 6              | Sunny            |
| 2025-11-13 | 11             | 4              | Rain Showers     |
```

**Uwaga**: Dane są przykładowe - rzeczywiste zależą od API. Dla lokalizacji poza USA dokładność może być niższa.

## Debugowanie i Błędy
- **Błąd SOAP**: Sprawdź połączenie internetowe lub adres WSDL. W kodzie włączono `trace => 1` - użyj `$client->__getLastRequest()` i `__getLastResponse()` do debugowania.
- **Błąd parsowania XML**: Sprawdź format odpowiedzi API.
- **Brak danych**: Upewnij się, że współrzędne są poprawne (WGS84) i w zasięgu API.

## Źródła
- Dokumentacja API: [NOAA NDFD SOAP](https://digital.weather.gov/xml/SOAP_server/ndfdXML.htm)
- Przykłady SOAP w PHP: Dokumentacja PHP [SoapClient](https://www.php.net/manual/en/class.soapclient.php)

Jeśli masz problemy lub chcesz rozszerzyć kod (np. dodać więcej parametrów jak opady), skontaktuj się! 😊