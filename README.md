# Jacob Rommann: personal website

A static site built from Markdown with [markdown-styles](https://github.com/mixu/markdown-styles) and a custom terminal-style layout. The generated site is uploaded to the web server by FTP.

## Requirements

- [Node.js](https://nodejs.org) (includes npm)
- Windows PowerShell 5.1 or PowerShell 7 for `build.ps1` and `deploy.ps1`
- `curl.exe` (ships with Windows 10 and later), used by `deploy.ps1`
- A web server with PHP, for the contact form

## Project structure

| Path | Contents |
|------|----------|
| `src/` | Markdown pages (`index.md`, `resume.md`, `portfolio.md`, `contact.md`) and `contact.php` |
| `layout-terminal/page.html` | Page template (title bar, header, nav, small script) |
| `layout-terminal/assets/css/terminal.css` | Terminal styling |
| `output/` | Generated site. Do not edit by hand; it is rebuilt each time |
| `build.ps1` | Builds the site |
| `deploy.ps1` | Uploads `output/` over FTP |
| `env.example` | Template for the FTP settings file |

## Editing content

Each page is one Markdown file in `src/`. The top of each file has a small block:

```
page: resume
title: Resume
---
```

- `page` sets a CSS class on the page (used for styling).
- `title` sets the browser tab title.

New pages need a nav link added in `layout-terminal/page.html` (and in the response page inside `src/contact.php`).

Files other than `.md` in `src/` (such as `contact.php`) are copied to `output/` as they are.

## Building

From the repo root:

```powershell
.\build.ps1
```

On the first run this installs the npm packages, then clears `output/` and regenerates every page.

| Option | Description |
|--------|-------------|
| `-Open` | Open `output\index.html` in the default browser after building |
| `-Install` | Force a fresh `npm install` |
| `-NoClean` | Keep the existing `output\` folder instead of deleting it first |

If PowerShell blocks the script because of the execution policy:

```powershell
powershell -ExecutionPolicy Bypass -File .\build.ps1
```

Without PowerShell you can use `npm install` then `npm run build`. That does not clear `output/` first.

To preview locally, open `output\index.html`. The contact form needs PHP, so it will not send mail from a local file.

## Deploying

1. Copy `env.example` to `.env` for production. Use `.dev.env` for a dev or test server.
2. Fill in the values:

   ```
   FTP_HOST=ftp.example.com
   FTP_USER=username
   FTP_PASS=password
   FTP_PATH=public_html
   FTP_PORT=21
   ```

   `FTP_PATH` is the remote folder to upload into. `FTP_PORT` defaults to 21.
3. Build the site (`.\build.ps1`).
4. Run the deploy script:

   ```powershell
   .\deploy.ps1
   ```

   It asks for `1` (Dev, reads `.dev.env`) or `2` (Prod, reads `.env`). You can skip the prompt with `.\deploy.ps1 -Env 2`.

The script uploads every file in `output/` with `curl`, keeping the folder layout, and exits with code 1 if any upload fails. Each upload line it prints includes the FTP host, so do not paste its output anywhere public.

`.env` and `.dev.env` are ignored by git. Never commit them.

## Contact form

`contact.html` posts to `contact.php`, which sends an email with PHP's `mail()`:

- To: `jacob@rommann.com`
- Subject: `Contact Me: <name>`
- Body: `Email: <visitor email>`, a blank line, then the message
- `Reply-To` is set to the visitor's email

The recipient and From address are constants at the top of `src/contact.php`. Many hosts only deliver mail when the From address is on the server's own domain. After deploying, send yourself a test message and check your spam folder.
