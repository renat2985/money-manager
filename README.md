# Money Manager

[<img src="assets/banner.png" width="100%" alt="Money Manager, a self-hosted personal finance tracker with wallets, budgets, and family sharing">](https://myworld.lv/en.html)

**[Website](https://myworld.lv/en.html) · [Hosted app](https://myworld.lv/wallet.php?lang=en) · [Self-hosting](#self-hosting) · [Downloads](https://github.com/renat2985/money-manager/releases) · [Changelog](CHANGELOG.md)**

A mobile-first personal finance tracker with wallets, budgets, interactive statistics, and wallet sharing. For your own server, the entire app fits in one `wallet.php` file and stores data in private JSON files.

## Screenshots

Mobile screens shown with demo data. Click any screenshot to open the full-size image (828 × 1792).

| Dashboard | Budgets | Statistics |
| :---: | :---: | :---: |
| [<img src="assets/screenshots/dashboard.jpg" width="230" alt="Weekly calendar, wallet balance, and monthly expenses">](assets/screenshots/dashboard.jpg) | [<img src="assets/screenshots/budgets.jpg" width="230" alt="Spending limits with three different progress states">](assets/screenshots/budgets.jpg) | [<img src="assets/screenshots/statistics.jpg" width="230" alt="Income, expenses, key figures, and cash flow">](assets/screenshots/statistics.jpg) |

| New transaction | Category picker | Transaction history |
| :---: | :---: | :---: |
| [<img src="assets/screenshots/new-transaction.jpg" width="230" alt="Expense form with amount, date, and labels">](assets/screenshots/new-transaction.jpg) | [<img src="assets/screenshots/category-picker.jpg" width="230" alt="Searchable category picker with colour-coded icons">](assets/screenshots/category-picker.jpg) | [<img src="assets/screenshots/transactions.jpg" width="230" alt="Search, filters, and transaction labels">](assets/screenshots/transactions.jpg) |

| Spending by category | Calendar and labels | Wallets |
| :---: | :---: | :---: |
| [<img src="assets/screenshots/category-breakdown.jpg" width="230" alt="Category breakdown with a ring chart and spending bars">](assets/screenshots/category-breakdown.jpg) | [<img src="assets/screenshots/spending-calendar.jpg" width="230" alt="Spending calendar and expense totals by label">](assets/screenshots/spending-calendar.jpg) | [<img src="assets/screenshots/wallets.jpg" width="230" alt="Cards, cash, and savings with their balances">](assets/screenshots/wallets.jpg) |

| Shared wallet | Scheduled payments |  |
| :---: | :---: | :---: |
| [<img src="assets/screenshots/sharing.jpg" width="230" alt="Household wallet with view-only and edit permissions">](assets/screenshots/sharing.jpg) | [<img src="assets/screenshots/scheduled.jpg" width="230" alt="Upcoming and recurring transactions">](assets/screenshots/scheduled.jpg) |  |

## Features

- Track income, expenses, and transfers across cash, cards, savings, credit, and crypto wallets. Use manual exchange rates to combine balances across currencies.
- Create categories, labels, and notes. Attach receipt photos, search transaction history, and edit multiple entries at once.
- Set recurring or date-range budgets with daily allowances and visual spending thresholds. Schedule one-off and recurring payments.
- Review spending and income by category, wallet, and period. Select calendar weeks, months, quarters, years, rolling periods, all time, or a custom range. The weekly calendar highlights relative daily spending intensity.
- Share a wallet through a revocable guest link. Import and export CSV, and download or restore a full JSON backup.
- In multi-account mode, anyone can create a personal account. A wallet shared with that account appears under **Wallets → Shared with you**.
- Open the profile card at the top of **Settings** to change your display name or password, manage remembered sign-in, or sign out. **Keep me signed in** remembers your sign-in on that browser for 30 days over HTTPS.
- Use the app in English by default. Switch to Latvian or Russian on the sign-in screen or under Settings. The browser remembers your choice.

Bank statements can be imported from CSV with column mapping and duplicate detection for repeat imports. Review a preview before saving, check category suggestions based on category names, aliases, merchant descriptions, notes, and past categorisations, and adjust mappings or categories as needed. Receipt text recognition is optional.

## Self-hosting

Use a currently supported PHP release and HTTPS for public hosting.

1. [Download `wallet.php`](https://github.com/renat2985/money-manager/releases/latest/download/wallet.php) from the latest release.
2. Upload it to your PHP hosting and open `/wallet.php` in your browser. The PHP process needs permission to write to a private directory outside the web root.
3. Create an owner password of at least 10 characters, then add your first wallet.

The first person to complete setup becomes the owner. Complete this step before exposing a fresh copy publicly. See [Storage and backups](#storage-and-backups) for the private directory and import options.

### Try it locally

```sh
git clone https://github.com/renat2985/money-manager.git
cd money-manager
php -S 127.0.0.1:8080 wallet.php
```

Open [http://127.0.0.1:8080/wallet.php](http://127.0.0.1:8080/wallet.php). You can also run the same PHP command from a folder containing just the downloaded file.

## Multiple accounts

The first person to set up the app becomes its administrator. To open registration, sign in and go to **Settings → Accounts → Enable multi-account mode**. Choose your administrator username and display name. Your password and existing financial data carry over. The sign-in page now offers **Create account**.

The administrator can see the number of registered accounts and change registration access under **Settings → Accounts**. Select a user to change their password or delete their account and financial data. To change their password, enter your administrator password and confirm the new password. The user is signed out on all devices and needs the new password to sign in again.

Turning multi-account mode off pauses registration and sign-in for other accounts while keeping their data. The administrator signs in with the same username and password in either mode.

The app stores logins, password hashes, shared-wallet memberships, and sign-in limits in a private `accounts.json`. Each account's finances are stored in a separate JSON file. Users can change their password while signed in. Email verification and password recovery are currently unavailable.

To share a wallet, open it and choose **Sharing → Invite**. The recipient opens the link and signs in or registers. The wallet then appears under **Shared with you**. A link can allow viewing or editing, and the owner can change or revoke it. An account's backup contains the wallets it owns.

## Install on your phone

Open the app over HTTPS and choose **Settings → Install app**. The sign-in screen also has an installation card. Use the globe button to change the language, or open **Settings → Language** after signing in.

- **Android** — confirm installation when Chrome prompts you. You can also install from Chrome’s menu.
- **iPhone and iPad** — open the app in Safari, tap **Share → Add to Home Screen**, then enable **Open as Web App** if the option appears. Tap **Add**.

Launch Money Manager from its home screen icon. The installed web app connects to your existing server and may ask you to sign in again. Swipe left or right from inside the page to switch between the bottom tabs. Pull down from the top of a signed-in screen to refresh your data and load a newer version of the app when available. Finish editing any open form before refreshing.

## Storage and backups

In single-user mode, the app creates `finances.json` in an installation-specific private directory next to the web root. To choose another location, set `MONEY_MANAGER_DATA` to an absolute path outside the web root. The PHP process needs permission to create or write to that directory. The owner can view the exact path under **Settings → Data → Storage location**.

Download a backup under **Settings → Data**. A backup includes wallets, transactions, receipt photos, budgets, schedules, and app settings. The owner password and guest links belong to the installation. Keep your finance and backup files out of source control.

For optional server-side receipt recognition, set `MONEY_MANAGER_TESSERACT` to the absolute path of a Tesseract executable. Set `MONEY_MANAGER_OCR_LANG` to an installed Tesseract language code or list, such as `eng+lav`.

## Feedback and contributions

Use [Issues](https://github.com/renat2985/money-manager/issues/new/choose) to report bugs or suggest features. See [Contributing](CONTRIBUTING.md) for what to include and [Security](SECURITY.md) for private vulnerability reports.

## License and credits

Copyright © 2026 Renat K. (renat2985) for the original Money Manager contributions. [Original project repository](https://github.com/renat2985/money-manager).

Money Manager is licensed under the [GNU Affero General Public License v3.0 only](LICENSE). It includes the stylesheet and selected interface utilities and icon artwork from [openGym](https://github.com/DuarteSantos8/openGym/tree/e4a68a9), copyright © 2026 Duarte Santos. The running app links to its corresponding single-file source.

The attribution term in `wallet.php`, under AGPL v3 § 7(b), requires preserving the copyright notice and original project URL in the source and displayed legal notices of versions containing these original contributions.
