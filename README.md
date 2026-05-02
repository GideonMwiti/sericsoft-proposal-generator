# Sericsoft Professional Proposal Generator

## Developer Information
* **Developer:** Gideon Mwiti (CEO, Sericsoft Innovations Ltd)
* **Company Website:** [sericsoft.com](https://sericsoft.com)
* **Institution:** Kisii University – Applied Computer Science
* **Project Goal:** Automating software development agreements for Sericsoft clients.
---

## 1. AI Toolkit Usage Journal
This project was developed using AI as a pair-programmer to navigate the **Laravel 12** framework.

### Interaction & Prompt Log
* **Initialization:** Verified environment setup and Windows PATH configurations for `php` and `composer`.
* **Architecture:** Generated a 3-file system: `web.php` for routing, `form.blade.php` for data entry, and `contract.blade.php` for document rendering.
* **System Optimization:** Refactored `.env` settings to allow the app to run as a standalone logic generator without a local database.

---

## 2. Technical Challenges & Resolutions
| Issue | Symptom | Resolution |
| :--- | :--- | :--- |
| **Directory Lock** | `bootstrap\cache` folder was not writable due to OneDrive sync. | Created the folder manually and forced permissions using `icacls` commands. |
| **Security Key** | `MissingAppKeyException`. | Executed `php artisan key:generate` to secure the app. |
| **Database Failure** | `QueryException` regarding `database.sqlite`. | Switched `SESSION_DRIVER` to `cookie` and `DB_CONNECTION` to `null`. |

---

## 3. Final Output
The system successfully generated a professional proposal for **Max Innovations** regarding an E-commerce web application with M-Pesa integration[cite: 1].
* **Valuation:** Ksh 150,000[cite: 1].
* **Sample Document:** See `Proposal - Max Innovations.pdf` in the root directory[cite: 1].

---

## 4. How to Run
1. Clone the repository.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Run `php artisan key:generate`.
5. Run `php artisan serve`.
