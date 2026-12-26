# Tracks
Tracks is a sample application that uses the Pastry framework.

*The code in this repository was originally written in 2009 and updated in 2022.*

## What is Pastry?
Pastry is a small, component-based MVC framework written in PHP and inspired by [Apache Tapestry](https://tapestry.apache.org), a Java web framework. It uses the PHP DOM API and handles data binding between controllers and the user interface.

## What is Tracks?
Pastry was never released as a standalone package. Instead, Tracks serves as a demo of the framework. After signing in, users can search the music library for tracks, listen to them, and write reviews.

## Configuration
The application is configured in `config/config.config.php`. Each option can be overridden with an environment variable:

| Variable | Default | Description |
| --- | --- | --- |
| `DB_TYPE` | `mysql` | PDO driver |
| `DB_HOST` | `localhost` | Database host |
| `DB_PORT` | `3306` | Database port |
| `DB_USER` | `root` | Database user |
| `DB_PASSWORD` | `root` | Database password |
| `DB_BASE` | `tracks` | Database name |
| `LOG_FILE` | `logs/tracks.log` | Log file path |
| `LOG_FILE_LEVEL` | `2` | Minimum level for logging to the file |
| `LOG_DB_LEVEL` | `2` | Minimum level for logging to the database |
| `DEBUG_STYLE` | *(inline CSS)* | Style of the debug panel |
| `DEBUG_DB` | `false` | Display database debug information |
| `DEBUG_HTTP` | `false` | Display HTTP debug information |
| `START_PAGE` | `Home` | Page displayed when no page is requested |
| `PRESERVE_COMMENT` | `true` | Keep comments from templates in the output |
| `PRESERVE_CDATA` | `true` | Keep CDATA sections from templates in the output |
| `PRESERVE_SPACE` | `false` | Preserve white space in the output |
| `FORMAT_OUTPUT` | `false` | Format (indent) the output |

Boolean variables accept `true`/`false`, `1`/`0`, `yes`/`no` and `on`/`off`.

## Tests

Run the regression tests from the project root using PHP 8.0 or later:

```sh
php tests/datacontext.test.php
php tests/actions.test.php
php tests/search.test.php
php tests/form.test.php
```

Run each script in a separate PHP process, as shown above. A failed check throws an exception and exits with a nonzero status.

The form test requires the DOM extension. No database or PDO driver is required for any of the tests.
