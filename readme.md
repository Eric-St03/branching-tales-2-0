# Projekt: Branching Tales 2.0

## Ausgangslage
Version 1 ist das auf aneinanderreihen von Bildern basierende Comic Tool für Scrollytelling Geschichten der FFHS, welche ich vor einiger Zeit begonnen habe zu programieren. Die Grundlage dieser Comics basiert auf einem eindimensionalem Bildstrang. Was anfangs alle gewünschten Funktionen abdeckte, limitiert dies die jetzigen Möglichkeiten. 

Die Comics sind auf Basis von JSON-Files gebaut. Dadurch ermöglicht man bessere teilbarkeit der Comics und vermeidet den unnötigen Einsatz eines SQL-Servers. Dies soll so beibehaltet werden, während die innere Struktur ebenenbasiert aufgebaut wird. Des weiteren sollen Lottifile Animationen weiterhin via Bodymovin eingesetzt werden.

## Probleme, welche gelöst werden sollen
### Hauptprobleme
- Hinzufügen von Ebenen
- Positionieren und Skalieren von Objekten
- Saubererer Aufbau und Struktur

### Kleinere Anpassungen
- Ersetzen von Pixelbilder durch webp-Files
- Anpassung von dem Parent-Element comic_data
- Papierkorb
- Weitere Objekte hinzufügen, z. B:
	- Bildobjekte
	- Videos
	- Textblöcke
