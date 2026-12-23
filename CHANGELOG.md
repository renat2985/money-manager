# Changelog

## v1.4.0 · 2026-12-23

- Preview CSV imports before saving. Detect columns, review each transaction and suggested category, and adjust mappings. Category names and aliases, merchant descriptions, notes, and previous categorisations help classify entries.
- Choose calendar weeks, months, quarters, years, rolling periods of up to 365 days, all time, or a custom date range in statistics.
- See relative daily spending intensity on the weekly calendar.
- Use the redesigned sign-in screen with a quick sign-out shortcut in the app, remembered appearance, and a compact installation card.
- Switch between English, Russian, and Latvian with the globe menu on sign-in or a language picker in Settings. Touching outside the sign-in menu dismisses it.
- Improved embedded home-screen icons and dark iOS startup screen. The app remains one self-contained PHP file with private JSON storage.

## v1.3.1 · 2026-12-09

- Credit Renat (renat2985) on the sign-in and settings screens and link to the original GitHub repository. The source includes the project attribution and preserves the openGym notices.

## v1.3.0 · 2026-12-06

- Open your profile from the card at the top of Settings. Change your display name or password, manage remembered sign-in, or sign out. In multi-account mode, the card also shows your username.
- Swipe left or right from inside the page to switch between the bottom tabs.
- Pull to refresh in the installed app picks up a newer version and loads the updated interface.

## v1.2.5 · 2026-12-04

- Keep each label on one line in transaction and schedule forms on narrow screens.

## v1.2.4 · 2026-12-04

- Transaction and scheduled payment forms suggest up to eight frequently used labels, search existing labels as you type, and keep selected labels visible for one-tap removal.

## v1.2.3 · 2026-12-04

- Added an opt-in, 30-day remembered sign-in for each browser through Settings on HTTPS.
- Fixed the recurrence start date field overflowing the budget form on narrow screens.

## v1.2.2 · 2026-12-04

- Settings shows the installed version and links to its release notes.
- Swipe down from the content of a sheet when it is scrolled to the top to dismiss it.
- Switching between bottom tabs reuses one history entry so Back can leave from any tab.
- Budgets shows the next five scheduled payments with their dates, amounts, and wallets.

## v1.2.1 · 2026-12-03

- Added 20 category icons, including subscriptions, utilities, pets, education, public transport, and savings.

## v1.2.0 · 2026-12-03

- Added a Latvian interface, including built-in category names and server messages.
- Added pull-to-refresh on touchscreens. Open forms and in-progress saves are protected from refresh.

## v1.1.1 · 2026-12-03

- Updated the browser favicon and phone home-screen icon to the green three-bar Money Manager mark.

## v1.1.0 · 2026-12-03

- Administrators can set a new password for another account from Settings → Accounts. This requires the administrator's current password and signs out the selected user on all devices.
- The README includes eleven high-resolution screenshots and a sharper project banner.

## v1.0.0 · 2026-12-03

First versioned release of the single-file app.

- Personal and multi-account setups with private JSON storage.
- Wallets, transfers, recurring payments and budgets with spending progress.
- Interactive statistics, spending calendar, balance history and reports by label.
- Shared wallets with view-only or edit access.
- CSV import and export, JSON backups and receipt photos.
- Mobile home-screen installation and English and Russian interfaces.

The [latest release](https://github.com/renat2985/money-manager/releases/latest) contains the ready-to-upload `wallet.php` file.
