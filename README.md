# Jirafeau

![Made With](https://img.shields.io/badge/made_with-php-blue.svg)
![License](https://img.shields.io/badge/license-agpl--3.0-blue.svg)

Welcome to the official Jirafeau project, an [Open-Source software](https://en.wikipedia.org/wiki/Open-source_software).

Jirafeau is a "one-click-filesharing": Select your file, upload, share a link. That's it.

See [jirafeau.net](https://jirafeau.net/) for a demo.

![Screenshot1](screenshots/upload1.png)

## DISCLAMER

This project is a fork of the [discontinued project](https://gitlab.com/mojo42/Jirafeau/) by [Jérôme Jutteau](https://gitlab.com/mojo42/).

If you've also forked the original project, feel free to mention it in [comments](https://gitlab.com/mojo42/Jirafeau/-/issues/360). Jérôme will add it there.

In this repository we are aiming to continue development of the original Jirafeau project. Feel free to contribute to this fork by participating in discussions and providing merge requests, so we can build the best version of Jirafeau together!

## Main features

- One upload → one download link and one delete link
- Send any large files (thanks to the HTML5 file API → PHP `post_max_size` limit not relevant)
- Shows upload progress: speed, percentage and remaining upload time
- Preview content in browser (if possible)
- Optional password protection (for uploading or downloading)
- Option to require, check or generate file download passwords
- Set expiration time for downloads
- Option to self-destruct after first download
- Shortened URLs using Base64 encoding
- Maximal upload size configurable
- No database, only use basic PHP
- Simple language support with a lot of languages
- File level [deduplication](http://en.wikipedia.org/wiki/Data_deduplication) for storage optimization (does store duplicate files only once, but generate multiple links)
- Optional data encryption
- Small administration interface
- CLI script to remove expired files automatically with a cronjob
- Basic, adaptable "Terms Of Service" page
- Basic API
- Bash script to upload files via command line
- Themes

Jirafeau is a fork of the original project [Jyraphe](https://web.archive.org/web/20170506133242/home.gna.org/jyraphe) based on the 0.5 (stable version) with a **lot** of modifications.

As it's original project, Jirafeau is made in the [KISS](http://en.wikipedia.org/wiki/KISS_principle) way (Keep It Simple, Stupid).

Jirafeau project won't evolve to a file manager and will focus to keep a very few dependencies.

## Screenshots

- [Installation - Step 1](screenshots/install1.png)
- [Installation - Step 2](screenshots/install2.png)
- [Installation - Step 3](screenshots/install3.png)
- [Upload - Step 1](screenshots/upload1.png)
- [Upload - Step 2](screenshots/upload2.png)
- [Upload - Progress](screenshots/upload_progress.png)
- [Upload - Confirmation page](screenshots/upload_confirm.png)
- [Admin Interface](screenshots/admin.png)

## Installation

This shows how to install Jirafeau by your own, it's quite simple. You can also
use the Docker image published by this repository or build it yourself; see
[Docker deployment](#docker-deployment) below.

System requirements:
- PHP >= 7.4
- Optional, but recommended: Git >= 2.7
- No database required, no mail required

Installation steps:
- Clone the [repository](https://gitlab.com/jirafeau/Jirafeau/) or download the latest [release](https://gitlab.com/jirafeau/Jirafeau/tags) from GitLab onto your webserver
- Set owner & group according to your webserver
- A) Setup with the installation wizard (web):
  - Open your browser and go to your installed location, eg. `https://example.com/jirafeau/`
  - The script will redirect to you to a minimal installation wizard to set up all required options
  - All optional parameters may be set in `lib/config.local.php`, take a look at `lib/config.original.php` to see all default values
- B) Setup without the installation wizard (cli):
  - Just copy `lib/config.original.php` to `lib/config.local.php` and customize it
  - For page logo, title, language and color theme settings, see `lib/config.local.example.php`

## Docker deployment

The repository publishes a multi-platform image for `linux/amd64` and
`linux/arm64` to GitHub Container Registry (GHCR):

```text
ghcr.io/lyjw131/jirafeau
```

The `latest` tag tracks the default branch. Release tags such as `v4.7.2`
produce `4.7.2`, `4.7`, `4`, and `latest` image tags. For production, prefer a
version tag instead of `latest` so upgrades are explicit.

After the workflow publishes the package for the first time, the repository
owner must set the package visibility to **Public** in the GHCR package settings
to allow unauthenticated pulls. Private packages require `docker login ghcr.io`
with a token that has `read:packages` permission.

### Prerequisites

- Docker Engine 24 or later
- Docker Compose v2 (`docker compose`) for the Compose deployment
- A reverse proxy with HTTPS for any Internet-facing installation

The container listens on port `80`. Uploaded files and link metadata are stored
under `/data`; this path must be mounted to persistent storage. Application
configuration is generated from environment variables each time the container
starts.

### Run with Docker

Pull and start the latest image with a named volume:

```shell
docker volume create jirafeau_data
docker pull ghcr.io/lyjw131/jirafeau:latest
docker run -d \
  --name jirafeau \
  --restart unless-stopped \
  -p 127.0.0.1:8080:80 \
  --mount source=jirafeau_data,target=/data \
  -e ADMIN_PASSWORD='replace-with-a-long-random-password' \
  -e WEB_ROOT='https://files.example.com/' \
  ghcr.io/lyjw131/jirafeau:latest
```

Open `http://localhost:8080/` for a local installation. The administration
interface is available at `/admin.php`. When `ADMIN_PASSWORD` is omitted, the
container generates one and prints it to its logs:

```shell
docker logs jirafeau
```

Binding to `127.0.0.1` keeps the service accessible only to a reverse proxy on
the same host. For direct LAN access, change the port mapping to `8080:80`.

To use a host directory instead of a named volume, create it first and mount it:

```shell
mkdir -p ./jirafeau_data
docker run -d \
  --name jirafeau \
  --restart unless-stopped \
  -p 8080:80 \
  -v "$(pwd)/jirafeau_data:/data" \
  -e ADMIN_PASSWORD='replace-with-a-long-random-password' \
  ghcr.io/lyjw131/jirafeau:latest
```

Files created in a bind mount are owned by UID `100` and GID `82` by default.
Set `USER_ID` and `GROUP_ID` to match the host account that should own the data.

### Run with Docker Compose

The included [`docker-compose.yaml`](docker-compose.yaml) uses the GHCR image,
a named volume, a health check, and an automatic restart policy. Create a `.env`
file next to it before starting the service:

```dotenv
JIRAFEAU_IMAGE=ghcr.io/lyjw131/jirafeau:latest
JIRAFEAU_PORT=8080
ADMIN_PASSWORD=replace-with-a-long-random-password
WEB_ROOT=https://files.example.com/
```

Do not commit `.env`; it contains the administrator password. Start the stack
and inspect its status:

```shell
docker compose pull
docker compose up -d
docker compose ps
docker compose logs -f web
```

The service is then available at `http://localhost:8080/`. Stop it without
deleting uploaded data with:

```shell
docker compose down
```

To also delete the named volume and all uploaded files, use `docker compose down -v`.
This is destructive and cannot be undone.

To build the Compose service from the current source instead of pulling GHCR,
replace the `image` line in `docker-compose.yaml` with:

```yaml
build:
  context: .
```

Then run `docker compose up -d --build`.

### Build the image locally

The Dockerfile uses BuildKit features. Build it from the repository root:

```shell
docker buildx build --load -t jirafeau:local .
docker run --rm -p 8080:80 -e ADMIN_PASSWORD='development-only' jirafeau:local
```

The default image uses the production PHP configuration in `docker/php.ini`.
For troubleshooting, build with the debug configuration:

```shell
docker buildx build --load \
  --build-arg INI=php_debug \
  -t jirafeau:debug .
```

### Container configuration

Common environment variables are listed below. Boolean values use `1` for true
and `0` for false. Comma-separated variables accept multiple values.

| Variable | Purpose | Example |
| --- | --- | --- |
| `ADMIN_PASSWORD` | Administrator password; randomly generated when omitted | `a-long-random-secret` |
| `ADMIN_IP` | IP addresses allowed to access the admin interface | `192.0.2.10,192.0.2.11` |
| `WEB_ROOT` | Public base URL used when generating links; include the trailing slash | `https://files.example.com/` |
| `LANG` | Interface language | `en` |
| `TITLE` | Instance title | `Company Files` |
| `MAXIMAL_UPLOAD_SIZE` | Maximum upload size in MB; `0` means unlimited | `10240` |
| `UPLOAD_PASSWORD` | Passwords allowed to upload files | `secret1,secret2` |
| `PREVIEW` | Enable supported file previews | `1` |
| `ENABLE_CRYPT` | Enable server-side file encryption | `1` |
| `ONE_TIME_DOWNLOAD` | Allow one-time downloads | `1` |
| `AVAILABILITY_DEFAULT` | Default retention period | `week` |
| `USER_ID` / `GROUP_ID` | Ownership applied to persistent data | `1000` / `1000` |
| `DEBUG` | Enable application debug output; disable in production | `0` |

`AVAILABILITIES` accepts a JSON object. See `docker-compose.yaml` for a complete
example. All supported variables and their behavior are documented in
[`docker/README.md`](docker/README.md) and [`lib/config.original.php`](lib/config.original.php).

### HTTPS and reverse proxy

The image serves HTTP only. Terminate TLS in a reverse proxy such as Caddy,
Traefik, or nginx, forward requests to container port `80`, and set `WEB_ROOT`
to the public HTTPS URL. The proxy must permit large request bodies and long
request times. Jirafeau normally uploads large files in chunks, but restrictive
proxy limits can still interrupt uploads.

Do not publish the container directly to the Internet without HTTPS. Also limit
access to `/admin.php` with `ADMIN_IP` or at the reverse proxy where practical.

### Upgrade and backup

The only persistent application data is the `/data` volume. Back it up before
upgrading. For the included Compose stack:

```shell
docker run --rm \
  -v jirafeau_data:/data:ro \
  -v "$(pwd):/backup" \
  alpine tar czf /backup/jirafeau-data.tar.gz -C /data .
```

Upgrade by changing `JIRAFEAU_IMAGE` in `.env` to the desired version, then run:

```shell
docker compose pull
docker compose up -d
docker image prune -f
```

For a single `docker run` container, pull the new tag, remove the old container,
and recreate it with the same volume and environment variables. Removing a
container does not remove its named volume.

### Docker troubleshooting

- Check startup and configuration errors with `docker compose logs web` or
  `docker logs jirafeau`.
- Verify the container and health status with `docker compose ps`.
- If `/data` is not writable, correct the bind-mount ownership or set `USER_ID`
  and `GROUP_ID` to suitable numeric IDs.
- If generated links use the wrong host or scheme, set `WEB_ROOT` to the full
  public URL, including `https://` and a trailing slash.
- If GHCR returns `denied`, ensure the package is public or authenticate with
  `docker login ghcr.io` using a GitHub token with `read:packages`.
- Never delete the volume while diagnosing a container startup problem.

💡 Hint: How to
[install & configure Jirafeau](https://www.howtoforge.com/how-to-setup-a-file-sharing-website-with-jirafeau-on-debian-10/)
on Debian 10 from scratch, with nginx and PHP-FPM.

### Troubleshooting

If you have some troubles, consider the following cases

- Check your `/lib/config.local.php` file and compare it with `/lib/config.original.php`, the configuration syntax or a parameter may have changed
- Check owner and permissions of your files
- Set `debug` option to `true` to check any warning or error

## Security

`var` directory contains all files and links. It is randomly named to limit access but you may add better protection to prevent un-authorized access to it.
You have several options:

- Configure a `.htaccess`
- Move var folder to a place on your server which can't be directly accessed
- Disable automatic listing on your web server config or place a index.html in var's sub-directory (this is a limited solution)

If you are using Apache, you can add the following lines to your configuration to prevent people to access to your `var` folder:

```apache
<LocationMatch "^/var-*">
    Require all denied
</LocationMatch>
```

Or you can put a `.htaccess` file containing this into your `var` folder:

```apache
Require all denied
```

If you are using nginx, you can add the following to your $vhost.conf:

```nginx
location ~ /var-.* {
    deny all;
    return 404;
}
```

If you are using lighttpd, you can deny access to `var` folder in your configuration:

```
$HTTP["url"] =~ "^/var-*" {
         url.access-deny = ("")
}
```

You should also remove un-necessessary write access once the installation is done (ex: configuration file).
An other obvious basic security is to let access users to the site by HTTPS (make sure `web_root` in you `config.local.php` is set with https).

## Server side encryption

Data encryption can be activated in options. This feature makes the server encrypt data and send the decrypt key to the user (inside download URL).
The decrypt key is not stored on the server so if you lose the download URL, you won't be able to retrieve file content.
Encryption is configured to use [XChaCha20-Poly1305](https://en.wikipedia.org/wiki/ChaCha20-Poly1305).
In case of security troubles on the server, attacker won't be able to access files.

By activating this feature, you have to be aware of few things:

- This is **no** [end-to-end encryption](https://en.wikipedia.org/wiki/End-to-end_encryption)! Although the file should be sent to server using HTTPS, the file is unencrypted on the server for a very short time. To have end-to-end encryption, you need to encrypt the file yourself.
- Data encryption has a cost (CPU) and it takes more time for downloads to complete once file sent.
- During the download, the server will decrypt on the fly (and use resource).
- This feature needs to have the [`Sodium`](https://www.php.net/manual/en/book.sodium.php) PHP module.
- File de-duplication will stop to work (as we can't compare two encrypted files).
- Be sure your server does not log client's requests.
- Don't forget to enable HTTPS.

In a next step, encryption will be made by the client (in JavaScript), which will also give us end-to-end encryption.

## Known issues

- There is an [issue](https://gitlab.com/jirafeau/Jirafeau/-/issues/40) with asynchronous uploads not working in Chromium-based browsers on servers with HTTP/3 enabled. This seems to be caused by a [bug in Chromium](https://issues.chromium.org/issues/457463688).  
This bug can be worked around by setting `max_upload_chunk_size_bytes` to a value of around 3000000 to 5000000 (3 to 5MB) which is default since Jirafeau version 4.7.1. Please note that you have to change this value manually if you're upgrading from a version of Jirafeau older than 4.7.1!  
Thanks to [slt](https://gitlab.com/sltrash) for reporting this and for finding a workaround.

## License

GNU Affero General Public License v3 (AGPL-3.0).

The GNU Affero General Public License can be found at https://www.gnu.org/licenses/agpl.html.

Please note: If you decide do make adaptions to the source code and run a service with these changes incorporated,
you are required to provide a link to the source code of your version in order to obey the AGPL-3.0 license.
To do so please add a link to the source (eg. a public Git repository or a download link) to the Terms of Service page.
Take a look at the FAQ to find out about how to change the ToS.

PS: If you have fixed errors or added features, then please contribute to the project and send a merge request with these changes.

## Contribution

If you want to contribute to project, then take a look at the git repository:

- https://gitlab.com/jirafeau/Jirafeau

and the Contribution Guidelines

- https://gitlab.com/jirafeau/Jirafeau/blob/master/CONTRIBUTING.md

## FAQ

### Can I add a new language in Jirafeau?

Of course! The best way is to create a new JSON file under `lib/locales` and open a merge request.

Thanks to all contributors ! :)

### How do I upgrade my Jirafeau?

See change log and upgrade procedure in [CHANGELOG.md](https://gitlab.com/jirafeau/Jirafeau/blob/master/CHANGELOG.md).

### How can I limit upload access?

There are two ways to limit upload access (but not download):
- you can set one or more passwords in order to access the upload interface, or/and
- you can configure a list of authorized IP ([CIDR notation](https://en.wikipedia.org/wiki/Classless_Inter-Domain_Routing#CIDR_notation)) which are allowed to access to the upload page

Check documentation of `upload_password` and `upload_ip` parameters in [lib/config.original.php](https://gitlab.com/jirafeau/Jirafeau/blob/master/lib/config.original.php).

### How can I automatize the cleaning of old (expired) files?

You can call the admin.php script from the command line (CLI) with the `clean_expired` or `clean_async` commands: `sudo -u www-data php admin.php clean_expired`.

Then the command can be placed in a cron file to automatize the process. For example:
```
# m h dom mon dow user  command
12 3    * * *   www-data  php /path/to/jirafeau/admin.php clean_expired
16 3    * * *   www-data  php /path/to/jirafeau/admin.php clean_async
```

### I have some troubles with IE

If you have some strange behavior with IE, you may configure [compatibility mode](http://feedback.dominknow.com/knowledgebase/articles/159097-internet-explorer-ie8-ie9-ie10-and-ie11-compat).

Anyway I would recommend you to use another web browser. :)

### How can I change the theme?

You may change the default theme to any of the existing ones or a custom.

Open your `lib/config.local.php` and change setting in the `style` key to the name of any folder in the `/media` directory. If you want to change the theme for dark mode, you have to set the `dark_style` key in the config file.

Hint: To create a custom theme just copy the `courgette` folder and name your theme `custom` (this way it will be ignored by git and not overwritten during updates). If you want to create a custom theme for dark mode, you have to put it in a folder named `dark-custom`. You are invited to enhance the existing themes and send pull requests however.

### I found a bug, what should I do?

Feel free to open a bug in the [GitLab's issues](https://gitlab.com/jirafeau/Jirafeau/issues).
If you can, please copy-paste information related to bug opening provided in admin interface.
Admin interface can be reached by accessing `/admin.php`.

### How to set maximum file size?

If your browser supports the HTML5 file API, you can send files as big as you want.

For browsers not supporting the HTML5 file API, the limitation comes from PHP configuration.
You have to set [post_max_size](https://php.net/manual/en/ini.core.php#ini.post-max-size) and [upload_max_filesize](https://php.net/manual/en/ini.core.php#ini.upload-max-filesize) in your php configuration. Note that nginx setups may requiere to configure `client_max_body_size`.

If you don't want to allow unlimited upload size, you can still setup a maximal file size in Jirafeau's setting (see `maximal_upload_size` in your configuration)

### How can I edit an option?

Documentation of all default options are located in [/lib/config.original.php](https://gitlab.com/jirafeau/Jirafeau/blob/master/lib/config.original.php).
If you want to change an option, just edit your `/lib/config.local.php`.

### How can I change the Terms of Service?

The license text on the "Terms of Service" page, which is shipped with the default installation, is based on the "[Open Source Initiative Terms of Service](https://opensource.org/ToS)".

To change this text simply copy the file [/lib/tos.original.txt](https://gitlab.com/jirafeau/Jirafeau/blob/master/lib/tos.original.txt), rename it to `/lib/tos.local.txt` and adapt it to your own needs.

If you update the installation, then only the `tos.original.txt` file may change eventually, not your `tos.local.txt` file.

### How can I access the admin interface?

Just go to `/admin.php`.

### How can I use the scripting interface (API)?

Simply go to `/script.php` with your web browser.

### My downloads are incomplete or my uploads fails

Be sure your PHP installation is not using safe mode, it may cause timeouts.

If you're using nginx, you might need to increase `client_max_body_size` or remove the restriction altogether. In your `nginx.conf`:

```nginx
http {
    # disable max upload size
    client_max_body_size 0;
    # add timeouts for very large uploads
    client_header_timeout 30m;
    client_body_timeout 30m;
}
```

### How can I monitor the use of my Jirafeau instance?

You may use Munin and simple scripts to collect the number of files in the Jirafeau instance as well as the disk space occupied by all the files. You can consult this [web page](https://blog.bandinelli.net/index.php?post/2016/05/15/Scripts-Munin-pour-Jirafeau).

### Why forking?

In this repository we are aiming to continue development of the original Jirafeau project. We plan to add more features and increase security from a stable version.

### What can we expect in the future?

Check [issues](https://gitlab.com/jirafeau/Jirafeau/issues) to check open bugs and incoming new stuff. :)

### What about this file deduplication thing?

Jirafeau can use a very simple file level deduplication for storage optimization.

This means that if some people upload the same file several times, the file will only be stored once and a counter will be incremented.

If someone use his/her delete link or an admin cleans expired links, this will decrement the counter corresponding to the file.

When the counter falls to zero, the file is destroyed.

In order to know if a newly uploaded file already exist, Jirafeau will hash the file using MD5 by default but other methods are available (see `file_hash` documentation in `lib/config.original.php`).

This feature is disabled by default and can be enabled through the `file_hash` option.

### What is the difference between "delete link" and "delete file and links" in admin interface?

When file deduplication feature is enabled, files with the same hash are not duplicated and a reference counter stores the number of links pointing to a single file.
So:
- The button "delete link" will delete the reference to the file but might not destroy the file.
- The button "delete file and links" will delete all references pointing to the file and will destroy the file.

### How to contact someone from Jirafeau?

Feel free to create an [issue](https://gitlab.com/jirafeau/Jirafeau/-/issues) if you found a bug.

### Can I buy you a coffee?

You can [drop few bucks for Jérôme Jutteau](https://www.paypal.com/paypalme/jeromejutteau)

Many Thanks <3
