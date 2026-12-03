# Money Manager

A mobile-first, self-hosted personal finance tracker in one PHP file. Money Manager keeps financial data in private JSON files. The app needs no package manager or frontend build.

## Screenshots

Mobile screens shown with demo data.

| Dashboard | Category picker | Statistics |
| :---: | :---: | :---: |
| [<img src="assets/screenshots/dashboard.jpg" width="230" alt="Mobile dashboard with a weekly calendar, wallet balance, and monthly expenses">](assets/screenshots/dashboard.jpg) | [<img src="assets/screenshots/category-picker.jpg" width="230" alt="Searchable category picker with colour-coded icons">](assets/screenshots/category-picker.jpg) | [<img src="assets/screenshots/statistics.jpg" width="230" alt="Statistics with income, expenses, a category breakdown, and a spending chart">](assets/screenshots/statistics.jpg) |

## Features

- Track income, expenses, and transfers across cash, cards, savings, credit, and crypto wallets. Use manual exchange rates to combine balances across currencies.
- Create categories, labels, and notes. Attach receipt photos, search transaction history, and edit multiple entries at once.
- Set recurring or date-range budgets with daily allowances and visual spending thresholds. Schedule one-off and recurring payments.
- Review spending and income by category, wallet, and period. The phone-first interface has illustrated pickers, a weekly calendar, and light and dark themes.
- Share a wallet through a revocable guest link. Import and export CSV, and download or restore a full JSON backup.
- In multi-account mode, anyone can create a personal account. A wallet shared with that account appears under **Wallets → Shared with you**.
- Use the app in English by default, or switch to Russian on the sign-in screen or under Settings. The language is remembered in the browser.

Bank statements can be imported from CSV with column mapping and duplicate detection for repeat imports. Receipt text recognition is optional.

## Start locally

You need PHP 7.4 or newer. Use a currently supported PHP release for public hosting.

1. Upload `wallet.php` to a PHP-enabled host and open `/wallet.php` in your browser. To try it locally, put the file in a folder and run the following command from that folder.

   ```sh
   php -S 127.0.0.1:8080 wallet.php
   ```

2. Open [http://127.0.0.1:8080](http://127.0.0.1:8080) and create an owner password of at least 10 characters.
3. Add a wallet with its currency and opening balance, then start recording transactions.

The first person to complete setup becomes the owner. Set the password before making a fresh installation publicly reachable. Use HTTPS with a production PHP web server.

## Multiple accounts

The first person to set up the app becomes its administrator. To open registration, sign in and go to **Settings → Accounts → Enable multi-account mode**. Choose your administrator username and display name. Your password and existing financial data carry over. The sign-in page now offers **Create account**.

The administrator can see the number of registered accounts, change access, or delete an account and its financial data from **Settings → Accounts**. Turning the mode off pauses registration and sign-in for other accounts while keeping their data. The administrator signs in with the same username and password in either mode.

The app stores logins, password hashes, shared-wallet memberships, and sign-in limits in a private `accounts.json`. Each account's finances are stored in a separate JSON file. Users can change their password while signed in. Email verification and password recovery are currently unavailable.

To share a wallet, open it and choose **Sharing → Invite**. The recipient opens the link and signs in or registers. The wallet then appears under **Shared with you**. A link can allow viewing or editing, and the owner can change or revoke it. An account's backup contains the wallets it owns.

## Install on your phone

Open the app over HTTPS and choose **Settings → Install app**. You can also find the button on the sign-in screen.

- **Android** — confirm installation when Chrome prompts you. You can also install from Chrome’s menu.
- **iPhone and iPad** — open the app in Safari, tap **Share → Add to Home Screen**, then enable **Open as Web App** if the option appears. Tap **Add**.

Launch Money Manager from its home screen icon. The installed web app connects to your existing server and may ask you to sign in again.

## Storage and backups

In single-user mode, the app creates `finances.json` in an installation-specific private directory next to the web root. To choose another location, set `MONEY_MANAGER_DATA` to an absolute path outside the web root. The PHP process needs permission to create or write to that directory. The owner can view the exact path under **Settings → Data → Storage location**.

Download a backup under **Settings → Data**. A backup includes wallets, transactions, receipt photos, budgets, schedules, and app settings. The owner password and guest links belong to the installation. Keep your finance and backup files out of source control.

For optional server-side receipt recognition, set `MONEY_MANAGER_TESSERACT` to the absolute path of a Tesseract executable. Set `MONEY_MANAGER_OCR_LANG` to an installed Tesseract language code or list, such as `eng+lav`.

## License and credits

Money Manager is licensed under the [GNU Affero General Public License v3.0 only](LICENSE). It includes the stylesheet and selected interface utilities and icon artwork from [openGym](https://github.com/DuarteSantos8/openGym/tree/e4a68a9), copyright © 2026 Duarte Santos. The running app links to its corresponding single-file source.
