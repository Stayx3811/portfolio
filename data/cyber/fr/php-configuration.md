# Configuration de PHP

## Introduction

Cette page aide à configurer PHP et son serveur web de façon très sûre.

Vous y trouverez les bons réglages du fichier `php.ini` et des instructions pour configurer les serveurs web Apache, Nginx et Caddy.

Pour la sécurité du code PHP en général, voir ces deux très bons guides :

- [Paragonie's 2018 PHP Security Guide](https://paragonie.com/blog/2017/12/2018-guide-building-secure-php-software)
- [Awesome PHP Security](https://github.com/guardrailsio/awesome-php-security)

## Configuration et déploiement de PHP

### php.ini

Certains réglages doivent être adaptés à votre système, en particulier `session.save_path`, `session.cookie_path` (par exemple `/var/www/mysite`) et `session.cookie_domain` (par exemple `ExampleSite.com`).

Utilisez une [version de PHP prise en charge](https://www.php.net/supported-versions.php) (au moment de la rédaction, 8.1 est la plus ancienne à recevoir des correctifs de sécurité de PHP, mais les distributions prolongent souvent ce support). Le manuel PHP décrit toutes les [directives `php.ini`](https://www.php.net/manual/ini.core.php) du fichier de configuration `php.ini`.

Un [fichier `php.ini` prêt à l'emploi](https://github.com/danehrlich1/very-secure-php-ini) contient les valeurs suivantes.

#### Gestion des erreurs PHP

```text
expose_php              = Off
error_reporting         = E_ALL
display_errors          = Off
display_startup_errors  = Off
log_errors              = On
error_log               = /valid_path/PHP-logs/php_error.log
ignore_repeated_errors  = Off
```

Sur un serveur de production, `display_errors` doit être à `Off`, et il est bon de consulter souvent les journaux.

#### Réglages généraux de PHP

```text
doc_root                = /path/DocumentRoot/PHP-scripts/
open_basedir            = /path/DocumentRoot/PHP-scripts/
include_path            = /path/PHP-pear/
extension_dir           = /path/PHP-extensions/
mime_magic.magicfile    = /path/PHP-magic.mime
allow_url_fopen         = Off
allow_url_include       = Off
variables_order         = "GPCS"
allow_webdav_methods    = Off
session.gc_maxlifetime  = 600
```

`allow_url_*` empêche de transformer facilement une [LFI](https://www.acunetix.com/blog/articles/local-file-inclusion-lfi/) en [RFI](https://www.acunetix.com/blog/articles/remote-file-inclusion-rfi/).

#### Envoi de fichiers en PHP

```text
file_uploads            = On
upload_tmp_dir          = /path/PHP-uploads/
upload_max_filesize     = 2M
max_file_uploads        = 2
```

Si votre application n'utilise pas l'envoi de fichiers, par exemple si les utilisateurs ne remplissent que des formulaires sans pièce jointe, réglez `file_uploads` à `Off`.

#### Exécution de programmes en PHP

```text
enable_dl               = Off
disable_functions       = system, exec, shell_exec, passthru, phpinfo, show_source, highlight_file, popen, proc_open, fopen_with_path, dbmopen, dbase_open, putenv, move_uploaded_file, chdir, mkdir, rmdir, chmod, rename, filepro, filepro_rowcount, filepro_retrieve, posix_mkfifo
disable_classes         =
```

Ces fonctions PHP sont dangereuses. Désactivez toutes celles que vous n'utilisez pas.

#### Gestion des sessions PHP

Les réglages de session font partie des valeurs les PLUS importantes. Il est conseillé de donner un nouveau nom à `session.name`.

```text
 session.save_path                = /path/PHP-session/
 session.name                     = myPHPSESSID
 session.auto_start               = Off
 session.use_trans_sid            = 0
 session.cookie_domain            = full.qualified.domain.name
 #session.cookie_path             = /application/path/
 session.use_strict_mode          = 1
 session.use_cookies              = 1
 session.use_only_cookies         = 1
 session.cookie_lifetime          = 14400 # 4 hours
 session.cookie_secure            = 1
 session.cookie_httponly          = 1
 session.cookie_samesite          = Strict
 session.cache_expire             = 30
 session.sid_length               = 256
 session.sid_bits_per_character   = 6
```

#### Quelques contrôles pour les plus prudents

```text
session.referer_check   = /application/path
memory_limit            = 50M
post_max_size           = 20M
max_execution_time      = 60
report_memleaks         = On
html_errors             = Off
zend.exception_ignore_args = On
```

### Snuffleupagus

[Snuffleupagus](https://snuffleupagus.readthedocs.io) est l'héritier spirituel de Suhosin pour PHP 7 et suivants, avec des [fonctions modernes](https://snuffleupagus.readthedocs.io/features.html). Il est considéré comme stable et utilisable en production.

---

- Source : [OWASP Cheat Sheet Series, PHP Configuration](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)
- Auteurs : contributeurs de l'OWASP Cheat Sheet Series
- Licence : [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/)
- Modifications : images retirées, liens relatifs réécrits, texte traduit automatiquement en français. Traduction non officielle, partagée sous la même licence.
