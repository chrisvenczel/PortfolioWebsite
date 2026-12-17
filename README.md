# Portfolio Website

This is the code for my personal portfolio website. It is built using static HTML files generated from a dynamic PHP-based site.

It is hosted for free on [GitHub Pages](https://pages.github.com/) and deployed via CI. On every push to `master`, a [GitHub Actions workflow](.github/workflows/pages.yml) serves the PHP site, generates the static HTML with HTTrack, and publishes the result to GitHub Pages.

## Licence

This work is open source and free to use. Feel free to learn from, remix, or build upon it. See the [LICENSE](LICENSE) file for details.

## Prerequisites

- [HTTrack](https://www.httrack.com/) is used for copying the website to static HTML files.
  - Install: `sudo apt-get install httrack`
- PHP 8.0+ CLI is used to serve the website locally.
  - Install: `sudo apt-get install php8.0-cli`
- Node 18+ (for npm scripts)
