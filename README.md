# ❤️ AI Girlfriend Chatbot (PHP + Gemini API + MySQL)

A smart, "Enterprise-level" AI Chatbot built using **PHP** and **Google Gemini API**. This bot simulates a Sri Lankan girlfriend who speaks in **Singlish** (Sinhala + English) and has a **Memory System** to remember past conversations using a MySQL database.

මෙය **PHP** සහ **Google Gemini API** භාවිතා කර සාදන ලද බුද්ධිමත් Chatbot ව්‍යාපෘතියකි. මෙය ශ්‍රී ලාංකික පෙම්වතියක් ලෙස (Singlish භාෂාවෙන්) හැසිරෙන අතර, **MySQL Database** එකක් හරහා පරණ කතා බහ මතක තබා ගැනීමේ හැකියාව (Memory) දරයි.

---

## 🚀 Features (විශේෂාංග)

* **Brain:** Powered by Google's `gemini-flash-latest` model (Free Tier).
* **Personality:** Acts like a loving, playful Sri Lankan girlfriend.
* **Memory:** Remembers context and past messages (using MySQL).
* **Tech Stack:** Vanilla PHP, JavaScript (AJAX/Fetch), MySQL, HTML/CSS.
* **Cost:** 100% Free to run (using Google Free Tier API).

* **මොළය:** Google Gemini Flash මොඩලය භාවිතා කරයි.
* **හැසිරීම:** ආදරණීය ශ්‍රී ලාංකික පෙම්වතියක් ලෙස ප්‍රතිචාර දක්වයි.
* **මතකය:** MySQL භාවිතා කර පරණ දේවල් මතක තබා ගනී.
* **වියදම:** සම්පූර්ණයෙන්ම නොමිලේ (Free Tier).

---

## 🛠️ Installation Guide (ස්ථාපනය කරන ආකාරය)

### Prerequisites (අවශ්‍ය දේවල්)
1.  **XAMPP** or **WAMP** Server (to run PHP & MySQL).
2.  **Google Gemini API Key** (Get it for free from [Google AI Studio](https://aistudio.google.com/)).

### Step 1: Setup the Project (ව්‍යාපෘතිය සකසා ගැනීම)
1.  Download or Clone this repository.
2.  Copy the folder to your server directory (e.g., `C:\xampp\htdocs\ai-girlfriend`).

### Step 2: Setup Database (Database එක සකසා ගැනීම)
1.  Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2.  Create a new database named **`ai_chat_db`**.
3.  Run the following SQL command in the SQL tab:

```sql
CREATE TABLE chats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_message TEXT NOT NULL,
    ai_reply TEXT NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
);