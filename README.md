# Tracks
Tracks is a sample application that uses the Pastry framework.

*The code in this repository was written in 2009 and has been refreshed in 2022.*

## What is Pastry?
Pastry is a tiny MVC framework written in PHP. It is inspired by [Apache Tapestry](https://tapestry.apache.org), a web framework written in Java. Pastry is based on components and manages data binding between the controllers and the interface. It strongly relies on the PHP DOM API.

## So what is Tracks?
I never released Pastry as a standalone package. Instead, I wrote this demo website called Tracks using the framework. This web application allows a logged user to easily search a track among a library of music files, then listen to it and give it a review.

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
