# Joomtable 1.0.12: Joomla Update Server

Deze versie voegt uitsluitend update-infrastructuur en correcte auteurmetadata toe. De component- en plugincode is ongewijzigd.

## Eerst testen

1. Pak dit broncodepakket in een aparte map uit en vergelijk met `~/joomtable_github`.
2. Controleer de wijzigingen met `git diff` en `git diff --check`.
3. Draai `python3 build.py` en controleer `dist/pkg_joomtable_1.0.12.zip` met `unzip -t`.
4. Installeer de complete package-ZIP in Joomla 6 Docker. Controleer component, content-plugin, gegevens en Update Sites.

## Publicatie (pas na geslaagde test)

1. Commit en push gecontroleerde broncode naar `main`.
2. Maak GitHub Release `v1.0.12` met asset `pkg_joomtable_1.0.12.zip` (geen prerelease).
3. Activeer GitHub Pages in **Settings > Pages**: **Deploy from a branch**, `main`, `/docs`.
4. Controleer dat `https://ridderr.github.io/Joomtable/updates.xml` bereikbaar is en de release-ZIP werkelijk downloadbaar is.
5. Installeer daarna pas de package op productie. Een echte automatische upgrade testen we bij een volgende versie.

Let op: `docs/updates.xml` verwijst al naar v1.0.12. De URL werkt pas als de GitHub Release bestaat. `collect-from-joomla.sh --apply` kan manifests uit een oudere Joomla-installatie terugzetten; controleer daarom altijd het diff.
