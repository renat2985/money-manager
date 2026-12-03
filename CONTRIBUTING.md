# Contributing to Money Manager

Use a fresh install and example data when reproducing an issue. For self-hosted bugs, include the app version or commit, PHP version, browser, and whether you use single-user or multi-account mode.

For code changes, fork the repository and keep the app installable as one PHP file. Run `php -l wallet.php` and check the affected flow with a local server.

```sh
php -S 127.0.0.1:8080 wallet.php
```

Keep finance files, backups, receipts, and credentials out of issues and pull requests. Use the private channel in [SECURITY.md](SECURITY.md) for a security concern.
