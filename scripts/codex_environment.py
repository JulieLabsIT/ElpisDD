# ElpisDD — codex_environment.py
# Construit et nettoie le miroir local sans modifier les sources du tableau de bord.
# Révision du 2026-12-22 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

"""Gestion de la prévisualisation ElpisDD sur /codex.

Les scripts Bash transmettent la commande à main(). La construction prépare
les copies dans un dossier temporaire, puis les installe et compile le SCSS.
Le nettoyage retire le contrôleur, son test et les ressources de la démonstration.
"""

import argparse
import fcntl
import os
import re
import shutil
import subprocess
import sys
import tempfile
from pathlib import Path

# Chemins du projet
# La racine dépend de la position du script. Le répertoire courant du terminal est sans effet.
ROOT = Path(__file__).resolve().parent.parent
APP = ROOT / "app"
TWIG = APP / "templates"
SCSS = APP / "assets/scss"
JS = APP / "assets/js"

# Le contrôleur et son test ont la même durée de vie que la démonstration.
ENTRY = TWIG / "codex.html.twig"
STYLE = APP / "public/assets/css/elpisdd-sample.css"
SCRIPT = APP / "public/assets/js/elpisdd-sample.js"
SOURCE_MAP = SCRIPT.with_suffix(".js.map")
PREVIEW = APP / "src/Controller/CodexSampleHtmlController.php"
PREVIEW_TEST = APP / "tests/Functional/Controller/CodexSampleHtmlControllerTest.php"

# Cette liste limite les opérations aux emplacements de la prévisualisation.
DIRECTORIES = (TWIG / "codex", SCSS / "codex", JS / "codex")
FILES = (STYLE, SCRIPT, SOURCE_MAP, ENTRY, PREVIEW_TEST, PREVIEW)
TARGETS = (*DIRECTORIES, *FILES)

# Sources de référence utilisées en lecture seule.
CONTROLLER = APP / "src/Controller/DashboardController.php"
TEST = PREVIEW_TEST.with_name("DashboardControllerTest.php")
UPDATE = ROOT / "scripts/update-css.sh"

# Le contrôleur fournit directement les variables au gabarit de démonstration.
HEADER = """{#
    ElpisDD — codex.html.twig
    Point d’entrée de la prévisualisation locale.
    Révision du 2026-12-22 · Date de publication à définir.
    Copyright © 2026 Julie Brindejont. Tous droits réservés.
    Licence propriétaire. Voir LICENSE à la racine du dépôt.
#}
"""

PAGE = HEADER + """{% extends 'codex/dashboard/index.html.twig' %}
{% block title %}Aperçu — {{ parent() }}{% endblock %}
"""


def check_paths():
    """Vérifie les chemins avant toute copie, compilation ou suppression."""

    # Même un lien placé sur un répertoire parent pourrait détourner une suppression.
    for path in (*TARGETS, CONTROLLER, TEST, UPDATE, APP / "package.json", APP / "bin/console"):
        current = ROOT
        for part in path.relative_to(ROOT).parts:
            current /= part
            if current.is_symlink():
                raise ValueError(f"Lien symbolique interdit pour cette opération : {current}")

    # Contrôler aussi les liens imbriqués que la copie récursive risquerait de suivre.
    for path in (TWIG, SCSS, JS):
        for child in path.rglob("*"):
            if child.is_symlink():
                raise ValueError(f"Lien symbolique dans les sources : {child}")

    # Ces fichiers permettent de vérifier que le script a trouvé le bon projet.
    for path in (
        CONTROLLER,
        TEST,
        APP / "bin/console",
        APP / "package.json",
        TWIG / "dashboard/index.html.twig",
        SCSS / "elpisdd.scss",
        JS / "elpisdd.js",
    ):
        if not path.is_file():
            raise ValueError(f"Source du projet absente : {path}")

    # Un fichier à la place d’un dossier, ou l’inverse, signale une cible inattendue.
    for path in DIRECTORIES:
        if path.exists() and not path.is_dir():
            raise ValueError(f"Répertoire attendu : {path}")

    for path in FILES:
        if path.exists() and not path.is_file():
            raise ValueError(f"Fichier attendu : {path}")


def adapt_php(source, destination, replacements):
    """Refuse une copie ambiguë si la structure du fichier officiel a changé."""

    text = source.read_text(encoding="utf-8")
    for original, replacement in replacements:
        if text.count(original) != 1:
            raise ValueError(f"{source.name} : référence absente ou ambiguë ({original}).")
        text = text.replace(original, replacement)

    text = text.replace("DashboardController", "CodexSampleHtmlController")
    text = re.sub(r"Révision du [0-9-]+", "Révision du 2026-12-22", text)
    destination.write_text(text, encoding="utf-8")


def prepare_php(stage):
    """Conserve les calculs PHP et les assertions du tableau de bord officiel."""

    # La navigation est désormais fournie par le service appelé depuis Twig.
    adapt_php(CONTROLLER, stage / "controller", [
        ("Fournit les données de démonstration et affiche le tableau de bord.",
         "Affiche la copie locale du tableau de bord sur /codex."),
        ("#[Route('/', name: 'app_dashboard', methods: ['GET'])]",
         "#[Route('/codex', name: 'app_codex', methods: ['GET'])]"),
        ("$this->render('dashboard/index.html.twig'", "$this->render('codex.html.twig'"),
    ])

    # Accepter les URL avec ou sans le paramètre de version ajouté par Twig.
    adapt_php(TEST, stage / "test", [
        ("de la page d’accueil.", "de la prévisualisation Codex."),
        ("testDashboardAccessible", "testCodexSampleHtmlAccessible"),
        ("$client->request('GET', '/')", "$client->request('GET', '/codex')"),
        ("self::assertResponseIsSuccessful();",
         """self::assertResponseIsSuccessful();
        self::assertSelectorExists('link[href$="/elpisdd-sample.css"], link[href*="/elpisdd-sample.css?"]');
        self::assertSelectorNotExists('link[href$="/elpisdd.css"], link[href*="/elpisdd.css?"]');
        self::assertSelectorExists('script[src$="/elpisdd-sample.js"], script[src*="/elpisdd-sample.js?"]');
        self::assertSelectorNotExists('script[src$="/elpisdd.js"], script[src*="/elpisdd.js?"]');
        self::assertSelectorExists('.navbar-nav li:not(.d-none) a[aria-current="page"][href="/codex"]');
        self::assertSelectorNotExists('#elpis-mobile-menu a[href="/codex"]');
        self::assertSelectorExists('#elpis-mobile-menu a[href="/participants"]');"""),
    ])


def prepare(stage):
    """Assemble le miroir dans le dossier temporaire, à l’écart de l’aperçu actif."""

    templates, styles, scripts = stage / "templates", stage / "styles", stage / "scripts"

    # Exclure les anciens exemples afin de ne pas recopier le miroir dans lui-même.
    for src, dest in ((TWIG, templates), (SCSS, styles), (JS, scripts)):
        shutil.copytree(
            src,
            dest,
            ignore=shutil.ignore_patterns("codex", "codex.html.twig"),
        )

    # Toutes les vues doivent être copiées avant de vérifier les chemins qu’elles référencent.
    for path in templates.rglob("*.twig"):
        # Réécrire les références statiques aux vues locales et conserver les URL des images.
        text = path.read_text(encoding="utf-8")

        def redirect(match):
            name = match[2]

            # Conserver la référence originale si la vue ne figure pas dans le miroir.
            if not (templates / name).is_file():
                return match[0]
            return match[1] + "codex/" + name + match[1]

        # Le premier groupe capture le guillemet et le second le chemin du fichier Twig.
        # Ainsi, layouts/base.html.twig devient codex/layouts/base.html.twig.
        text = re.sub(r"""(['"])([\w./-]+\.twig)\1""", redirect, text)
        text = text.replace("assets/css/elpisdd.css", "assets/css/elpisdd-sample.css")

        text = text.replace("assets/js/elpisdd.js", "assets/js/elpisdd-sample.js")

        # Garder les changements de profil dans le miroir sans toucher aux autres routes.
        text = re.sub(r"""(\bpath\(\s*['"])app_dashboard(?=['"])""", r"\1app_codex", text)

        # Adapter uniquement Accueil dans la copie, sans modifier le service partagé.
        # Les entrées désactivées peuvent ne pas avoir de route.
        if path == templates / "partials/_navbar.html.twig":
            call = "navbar_entries(app.current_route)"
            if text.count(call) != 1:
                raise ValueError(f"{path.name} : appel absent ou ambigu ({call}).")
            text = text.replace(call, call + """|map(entry =>
                (entry.route ?? null) == 'app_dashboard'
                    ? entry|merge({route: 'app_codex', active: app.current_route == 'app_codex'})
                    : entry
            )""")
        path.write_text(text, encoding="utf-8")

    # Le script npm attend ce nom précis pour distinguer la compilation de démonstration.
    (styles / "elpisdd.scss").rename(styles / "elpisdd-sample.scss")

    (scripts / "elpisdd.js").rename(scripts / "elpisdd-sample.js")
    prepare_php(stage)
    (stage / "entry").write_text(PAGE, encoding="utf-8")


def php_command(stage):
    """Choisit PHP local ou le conteneur de développement associé à ce dépôt."""

    if shutil.which("php"):
        return ["php"]

    # Vérifier le montage avec le nom unique du dossier temporaire avant de vider le cache.
    # Préserver les propriétaires des caches partagés avec la machine hôte.
    user = f"{os.getuid()}:{os.getgid()}"
    docker = ["docker", "exec", "--user", user, "-w", "/workspace/app", "elpisdd-php"]
    subprocess.run([*docker, "test", "-d", stage.name], check=True)
    return [*docker, "php"]


def refresh_cache(php):
    """Recalculer les routes de développement et de test après ajout ou retrait du contrôleur."""

    for environment in ("dev", "test"):
        subprocess.run(
            [*php, "bin/console", "cache:clear", f"--env={environment}"],
            cwd=APP,
            check=True,
        )


def compiler(asset="scss", watch=False):
    """Prépare la commande de compilation ponctuelle ou de surveillance."""

    tool = "sass" if asset == "scss" else "esbuild"
    task = ("watch" if watch else "build") + f":{asset}:sample"
    if (APP / "node_modules/.bin" / tool).is_file() and shutil.which("npm"):
        return ["npm", "run", task]

    # Utiliser le service Node.js du projet si le compilateur local est absent.
    if not UPDATE.is_file() or not shutil.which("docker"):
        raise ValueError("Installer les dépendances npm ou préparer le service Docker Node.js.")
    if asset == "js":
        return ["docker", "compose", "-f", str(ROOT / "compose.yml"),
                "run", "--rm", "-T", "--no-deps", "node", "npm", "run", task]
    return ["bash", str(UPDATE), "--sample"] + (["--watch"] if watch else [])


def apply(stage, build):
    """Installe ou retire la démonstration en gardant les fichiers précédents en réserve."""

    # Garder les anciennes versions jusqu’à la fin de la compilation.
    php = php_command(stage)
    saved = []
    installed = []
    try:
        # Déplacer chaque cible existante dans le dossier temporaire et mémoriser son chemin.
        # Une cible absente au premier lancement ne nécessite aucune sauvegarde.
        for index, target in enumerate(reversed(TARGETS)):
            if target.exists():
                backup = stage / f"ancien-{index}"
                target.rename(backup)
                saved.append((backup, target))
        if build:
            # Publier les dossiers avant la compilation car npm utilise des chemins fixes.
            for src, target in zip(("templates", "styles", "scripts"), DIRECTORIES):
                (stage / src).rename(target)
                installed.append(target)
            # Réserver les sorties avant compilation pour pouvoir restaurer un aperçu en cas d’échec.
            for asset, output in (("scss", STYLE), ("js", SCRIPT)):
                output.parent.mkdir(parents=True, exist_ok=True)
                installed.append(output)
                subprocess.run(compiler(asset), cwd=APP, check=True)
                if not output.is_file() or not output.stat().st_size:
                    raise ValueError(f"Compilation sans résultat : {output}")

            # Activer la route après validation des deux ressources.
            for name, target in (("entry", ENTRY), ("test", PREVIEW_TEST), ("controller", PREVIEW)):
                (stage / name).rename(target)
                installed.append(target)

        # Sans le contrôleur, Symfony doit répondre 404 sur /codex, y compris à chaud.
        refresh_cache(php)

    except BaseException:
        # Écarter les copies incomplètes pour libérer les noms de destination.
        for index, target in enumerate(installed):
            if target.exists():
                target.rename(stage / f"incomplet-{index}")

        # Replacer les sauvegardes en ordre inverse puis transmettre l’erreur initiale.
        for backup, target in reversed(saved):
            backup.rename(target)

        # Un premier cache peut déjà avoir été recalculé avant l’échec du second.
        try:
            refresh_cache(php)
        except (OSError, subprocess.CalledProcessError) as error:
            print(f"Cache Symfony à vérifier après restauration : {error}", file=sys.stderr)
        raise


def main():
    """Interprète les options Bash et coordonne les opérations sur le miroir."""

    parser = argparse.ArgumentParser(description="Gérer les copies locales utilisées par /codex.")
    commands = parser.add_subparsers(dest="action", required=True)

    # Options propres à build-codex.sh.
    build = commands.add_parser("build", prog="build-codex.sh", allow_abbrev=False)
    build.add_argument("--force", action="store_true", help="Remplacer les essais existants.")
    build.add_argument("--watch", "-w", action="store_true", help="Surveiller ensuite le SCSS.")

    # Options propres à clean-codex.sh.
    clean = commands.add_parser("clean", prog="clean-codex.sh", allow_abbrev=False)
    clean.add_argument("--dry-run", action="store_true", help="Afficher les actions sans écrire.")

    args = parser.parse_args()
    building = args.action == "build"

    # Le verrou exclusif empêche deux commandes de modifier le miroir en même temps.
    # Il reste actif pendant la surveillance et se libère à la fermeture du fichier.
    with Path(__file__).open() as lock:
        fcntl.flock(lock, fcntl.LOCK_EX | fcntl.LOCK_NB)

        check_paths()
        existing = [path for path in TARGETS if path.exists()]

        if building:
            if not args.force and existing:
                raise ValueError("Aperçu existant. Sauvegardez vos essais avant d’utiliser --force.")
        else:
            for target in existing:
                print("Suppression prévue de", target.relative_to(ROOT))
            if not existing:
                print("Aucun fichier de démonstration à retirer.")
                return

            # La simulation s’arrête avant la création du dossier temporaire.
            if args.dry_run:
                return

        # Créer le dossier de travail sous app/ pour faciliter les déplacements sur le même volume.
        # À la sortie de ce bloc, Python supprime les fichiers temporaires et les anciennes copies.
        with tempfile.TemporaryDirectory(prefix=".codex-stage-", dir=APP) as directory:
            stage = Path(directory)
            if building:
                prepare(stage)
            apply(stage, building)

        print("Aperçu disponible sur /codex." if building else "Environnement Codex nettoyé.")

        # Démarrer la surveillance après la première compilation réussie.
        if building and args.watch:
            subprocess.run(compiler(watch=True), cwd=APP, check=True)


if __name__ == "__main__":
    try:
        main()
    except (
        OSError,
        ValueError,
        SyntaxError,
        KeyError,
        TypeError,
        subprocess.CalledProcessError,
    ) as error:
        sys.exit(f"Opération interrompue : {error}")
