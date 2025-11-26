# Lekcja 0 PHP

Wyświetlanie danych:
- `echo` np.: `echo "tekst";` lub `echo $var;`
- `print_r()` np.: `print_r($tablica);`

Deklaracja zmiennych:  
Zmienne deklarujemy zaczynając od znaku `$` np.: `$tablica`

Wartości zmiennych:
- string: `""`
- liczba: 34
- liczba zmiennoprzecinkowa: 3.14
- tablica: `[]` lub obiekt array()
- logiczne: true, false lub 1, 0

## Połączenie z bazą danych przy pomocy `mysqli`:

```php
$connect = new mysqli("adres ip servera", "nazwa użytkownika", "hasło użytkownika", "opcjonalna nazwa bazy danych");
```
Przykład:
```php
$mySQLconnect = new mysqli("localhost", "root", "", "crud");
```

## Sprawdzenie poprawności połączenia z bazą danych

Jeżeli połączenie `mysqli` zwróci błąd to znaczy że nie udało nam się połączyć z bazą danych:

```php
if($connect -> connect_error){
    // Nie udało się połączyć
    // Możesz wyświetlić wartość błędu:
    echo $connect -> connect_error;
}else{
    // Połączono poprawnie
}
```
Gdy uda nam się połączyć z bazą danych to resztę kodu możemy pisać w `else`.

## Wysyłanie zapytania do bazy danych z poziomu **PHP**

Wykorzystanie połączenia z bazą danych i metodą strzałkową przy użyciu `query('zapytanie SQL');`

```php
$connect -> query('SELECT * FROM tabela');
```
Warto taki wynik zapisać do zmiennej aby wykorzystać go w dalszych operacjach.

```php
$wynik_zapytania = $connect -> query('SELECT * FROM tabela');
```

## Pętle po wynikach zapytania `SQL`

Zanim użyjemy pętli `while` to musimy przekonwertować wynik zapytania na tablicę wierszy lub tablicę asocjacyjną.
```php
$tablica = $wynik_zapytania -> fetch_row();
```
```php
$tab_assoc = mysqli_fetch_assoc($wynik_zapytania);
```

Przykład iteracji po wierszach wyniku zapytania `SQL` wybierając tylko konkretne wartości kolumn.
```php
while($row = mysqli_fetch_assoc($wynik_zapytania)){
    echo $row["imie"];
}
```