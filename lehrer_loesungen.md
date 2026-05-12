# Lehrerloesungen

Diese Datei ist als schnelle Orientierung gedacht.

## includes/db.php

```php
$dsn = 'sqlite:' . $dbFile;
```

## typ_filter.php

```sql
SELECT id, bezeichnung
FROM fahrradtypen
ORDER BY bezeichnung
```

```sql
SELECT f.id, f.modell, t.bezeichnung AS typ, f.preis_pro_tag, f.verfuegbar, f.zustand
FROM fahrraeder f
JOIN fahrradtypen t ON f.typ_id = t.id
WHERE f.typ_id = :typ_id
ORDER BY f.preis_pro_tag ASC
```

## kunden.php

```sql
SELECT id, name, email, stadt
FROM kunden
ORDER BY stadt, name
```

## buchungen.php

```sql
SELECT b.id, k.name AS kunde, f.modell AS fahrrad, b.startdatum, b.enddatum
FROM buchungen b
JOIN kunden k ON b.kunde_id = k.id
JOIN fahrraeder f ON b.fahrrad_id = f.id
ORDER BY b.startdatum DESC
```

## statistik.php

```sql
SELECT COUNT(*) FROM kunden
SELECT COUNT(*) FROM fahrraeder
SELECT ROUND(AVG(preis_pro_tag), 2) FROM fahrraeder
SELECT modell FROM fahrraeder ORDER BY preis_pro_tag DESC LIMIT 1
SELECT COUNT(*) FROM reparaturen WHERE erledigt = 0
SELECT ROUND(SUM(kosten), 2) FROM reparaturen WHERE erledigt = 0
```

## suche.php

```sql
SELECT f.id, f.modell, t.bezeichnung AS typ, f.preis_pro_tag, f.zustand
FROM fahrraeder f
JOIN fahrradtypen t ON f.typ_id = t.id
WHERE f.modell LIKE :q OR t.bezeichnung LIKE :q
ORDER BY f.modell
```

## reparaturen.php Bonus

```sql
SELECT f.modell, r.beschreibung, r.kosten
FROM reparaturen r
JOIN fahrraeder f ON r.fahrrad_id = f.id
WHERE r.erledigt = 0
ORDER BY r.kosten DESC
```

