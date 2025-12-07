# IsaacPay — PalmPay-style Fintech Website (Demo)

## Brief Description
**IsaacPay** is a PalmPay-inspired demo fintech web application built for a client (Isaac Arch). It simulates wallet features, bill payments, a simple crypto buy/sell simulator, virtual card generation, deposits, withdrawals, transaction history, rewards, and profile management. The app is built with **HTML**, **inline CSS**, **PHP**, **MySQL**, and **JavaScript** and designed to run locally on **XAMPP**. No login is required; each browser session gets an anonymous wallet session token.

## Features (10+)
- Dashboard with wallet balance and quick actions  
- Deposit (simulate) and Withdraw (simulate)  
- Bill payments (airtime, data, electricity, TV)  
- Crypto market (CoinGecko) with buy/sell simulation  
- Virtual card generator  
- Transaction history (persisted in MySQL)  
- Profile (name and avatar upload)  
- Settings (choose theme)  
- Rewards points system  
- Notifications displayed inline  
- Session-based anonymous wallet (no login)
  
## Files
- `database.sql` — create DB and tables  
- `config.php` — DB connection  
- `helpers.php` — session helper and functions  
- `index.php` — dashboard  
- `wallet.php` — deposit & withdraw  
- `crypto.php` — crypto page  
- `bills.php` — pay bills  
- `transactions.php` — transactions list  
- `virtualcard.php` — virtual card generator  
- `profile.php` — update name/avatar  
- `settings.php` — theme selection  
- `tx_summary.php`, `earn_points.php` — supporting endpoints  
- `uploads/` — folder for avatar uploads (create)  

## Requirements
- XAMPP (Apache + PHP + MySQL)
- Internet connection for CoinGecko and news feeds
- PHP `allow_url_fopen` enabled (default in XAMPP)

## Installation & Run (Windows / XAMPP)
1. Install XAMPP: https://www.apachefriends.org  
2. Start Apache and MySQL in XAMPP control panel  
3. Copy the project folder `isaacpay` into `C:\xampp\htdocs\`  
4. Create `uploads` folder inside `isaacpay` and ensure it is writable  
5. Open phpMyAdmin (`http://localhost/phpmyadmin`) and import `database.sql`  
6. Edit `config.php` DB credentials if needed  
7. Open browser: `http://localhost/isaacpay/index.php`

## Notes
- This is a demo/simulation only — no real money movement.  
- For production you must add authentication, secure file upload handling, CSRF protection, input validation, HTTPS, rate-limiting, and proper logging.  
- You can adapt the UI, add an admin page to process withdrawals, integrate real payment gateways, or add real crypto wallets.

## Next steps (optional)
- Add login/registration and user accounts  
- Add admin panel to review withdrawals  
- Implement server-side caching for prices  
- Integrate a real payment gateway for deposits  
- Add charts for spending and balances (Chart.js)

---

Enjoy customizing IsaacPay for your client Isaac Arch. Tell me which page or feature you want me to expand next (for example: admin panel, login system, Chart.js analytics, or export CSV). I’ll implement it right away.