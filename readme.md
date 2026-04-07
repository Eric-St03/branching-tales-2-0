# Projekt: Branching Tales 2.0

## Ausgangslage
Version 1 ist das auf aneinanderreihen von Bildern basierende Comic Tool für Scrollytelling Geschichten der FFHS, welche ich vor einiger Zeit begonnen habe zu programieren. Die Grundlage dieser Comics basiert auf einem eindimensionalem Bildstrang. Was anfangs alle gewünschten Funktionen abdeckte, limitiert dies die jetzigen Möglichkeiten. 

Die Comics sind auf Basis von JSON-Files gebaut. Dadurch ermöglicht man bessere teilbarkeit der Comics und vermeidet den unnötigen Einsatz eines SQL-Servers. Dies soll so beibehaltet werden, während die innere Struktur ebenenbasiert aufgebaut wird. Des weiteren sollen Lottifile Animationen weiterhin via Bodymovin eingesetzt werden.

## Probleme, welche gelöst werden sollen
### Hauptprobleme
- Hinzufügen von Ebenen
	- Update JSON Struktur
	- Update Funktionen und Viewer
- Positionieren und Skalieren von Objekten
- Saubererer Aufbau und Struktur des Codes

### Kleinere Anpassungen
- Ersetzen von Pixelbilder durch webp-Files
- Anpassung von dem Parent-Element comic_data
- just store branch in relative links
- Papierkorb
- Weitere Objekte hinzufügen, z. B:
	- Bildobjekte
	- Videos
	- Textblöcke


## Neustrukturierung story_data.json

``` JSON
{
    "storyId": "(str) story id",
	"storyName": "(str) name of the story",
    "storyVisibility": "private | public",
    "storyOrientation": "vertical | horizontal",
    "storyFullscreen": true | false,
    "storyTileSize": (int) pixel size height or width i.e. '960',
    "storyBackground": "(str) color hexcode or gradient i.e. '#000000' or 'linear-gradient(#000000, #ffffff)'",
    "branches": [
        {
            "1": {
                "branchName": "(str) name of the branch",
				"branchOrientation": "vertical | horizontal",
				"branchFullscreen": true | false,
				"branchTileSize": (int) pixel size height or widh i.e. '960',
				"branchBackground": "(str) color hexcode or gradient i.e. '#000000' or 'linear-gradient(#000000, #ffffff)'",
                "tiles": [
					{
						"1": {
							"tileName": "(str) first file name or custom name",
							"tileContainer": "branch | viewport",
							"tileType": "canvas | text | blank",
							"tileAspectRatio": " int / int | auto",
							"objects": [
								{
									"objectName": "(str) file name",
									"objectType": "image | animation | video",
									"objectIndex": (int),
									"tileFullscreen": true | false,
									"size": (int),
									"left": (int),
									"top": (int),
									"coreObject": true | false,
									"style": "(objectType: text mainly) css style code",
									"playmode": "(objectType: animation only) autoplay | visible | click"
								},
							]
							"links": [
								{
									"linkType": "(str) url | tel | mailto | branch",
									"linkContent": "(str) full url | tel-nr | e-mail | branch-nr",
									"linkText": "(str) alt text for link",
									"linkIndex": (int),
									"linkTarget": "_self | _blank ",
									"tileFullscreen": true | false,
									"width": (int),
									"height": (int),
									"left": (int),
									"top": (int)
								}
							]
						}
					}
                ]
            }
        }
    ]
}
```

Es gibt teilweise überschneidende Einstellungen beim Comic und den Branches. Branch-Einstellungen haben priorität gegenüber comicweiten Einstellungen. Beide stimmen standartmässig überein, wobei erstere von den comicweiten Einstellungen abweichen können. 


## Roadmap / Tasklist

1. Anpassung des übergeordnetem comic_data JSON-Files [DONE]
2. Adaption des neustrukturierten story_data-files (old: comic_data)
	- Erstellen eines Testcomics mit neuer Struktur [DONE]
	- Umschrieben des Viewers anhand der neuen Struktur [DONE]
	- Umschreiben der Edit-Seite zur Erstellung von Branches und Tiles
3. Hinzufügen von Object- /Linkmanagement für Tiles
	- Hinzufügen von Objekten und Links
		- Bilder
		- Links
		- Videos *(opt.)*
	- Positions- und Grössenhandling
	- Aktualisierung im JSON-File
4. Integration von WebP für Pixelbilder
5. Papierkorb Funktionalität *(opt.)*
6. Erstellen eines Demo-Comics


## Abhängigkeiten

- [Bodymovin Plugin](cdnjs.com/libraries/bodymovin)
- [zero-md](https://zerodevx.github.io/zero-md/)
- jquery (Remove if not required anymore)
- [Github Markdown CSS](https://cdn.jsdelivr.net/npm/github-markdown-css@5/github-markdown.css)
- [Highlightjs Github theme](https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11/styles/github.min.css)


## Project notes

- When iterating through comic_data, add a inherated tag for the branch elements. 