# AX EMOTE SERVER — TCP Style + Key Login সেটআপ

## কী কী আগের মতোই আছে (একটা বিন্দুও বদলানো হয়নি)
- `bot_worker.py`, `bot_host.py`, `TcP-FrEinD.py`, `ReQAPI.py`, `xC4.py`, `xHeaders.py`, `login_engine.py`, `majorlogin_new.py`, `Pb2/` — **byte-identical** (আগের zip-এর চেয়ে ১ অক্ষরও আলাদা না)।
- Emote পাঠানো (`send()`), Server Select (JSON file / Guest API / Manual — তিন লজিক), Clone website-এর task লজিক, Admin password লজিক (`/romjan100`, PBKDF2 hash — plain password কোনো ফাইলে নেই) — সব আগের মতো।
- `main.py`-তে শুধু **নতুন additive অংশ**: Key Login gateway, Branding fields, Key stats। আগের কোনো function-এর ভেতরের লজিক বদলানো হয়নি।
- TCP ফাইলের কোনো backend লজিক আনা হয়নি — শুধু TCP-এর রঙ/স্টাইল (dark `#070810`, violet gradient, Orbitron) ব্যবহার করা হয়েছে। Title সবসময় **AX EMOTE SERVER**।

## চালানো (আগের মতোই)
```bash
pip install -r requirements.txt
python main.py        # অথবা hosting-এর Start Command
```
- Website: `http://<your-link>/` → আগে Key Login পেজ আসবে
- Admin Panel: `http://<your-link>/romjan100` (আগের password-ই, code-এ plain নেই)
- **গুরুত্বপূর্ণ:** Restart-এর পরেও Key/Bot/Server রাখতে আগের মতোই env দিন: `AX_STORE_FILE=/path/to/store.json` (না দিলে আগের সিস্টেমের মতো restart-এ সব memory থেকে মুছে যাবে)।

## User Flow
1. Login পেজের উপরে Admin-এর দেওয়া **৩টি Task বাটন** (Telegram ×2, YouTube — Admin Panel থেকে বদলানো যায়), নিচে বড় কার্ডে **Key বক্স + LOGIN বাটন**, তার নিচে **GET KEY বাটন**, Social link গুলো নিচে।
2. সঠিক Key দিলে Emote পেজ; ভুল/মেয়াদ শেষ Key হলে স্পষ্ট মেসেজ। **Session ৩ ঘণ্টা** — এর মধ্যে refresh করলে Login পেজ আসবে না। Session শেষ হলে Login পেজে আগের Key-ই বক্সে থাকবে (localStorage), বদলানোও যাবে, একই Key আবার ব্যবহার করা যাবে।
3. **একই Key অনেক user ব্যবহার করতে পারবে না** — Admin Key বানানোর সময় "Max Users" সেট করেন (ডিফল্ট ১ জন)। একই মানুষ (IP+Browser) আবার login করতে পারবে, অন্য মানুষ পারবে না।
4. Emote পেজের বাম-উপরে **☰ মেনু**: নিজের Key `AX-****-XXXX` আকারে (শেষ অংশ দেখা যাবে), পাশে **SHOW KEY** ছোট বাটন (ক্লিক করলে পুরো Key), **Key Expire Countdown**, **Music ON/OFF**, **SIGN OUT** (Confirm/Cancel পপআপ আসবে; Confirm = Login পেজে)।
5. Music: Login দিয়ে Emote পেজে এলে আপনার দেওয়া গান (`static/music.mp3`) বাজবে; মেনু থেকে OFF করলে বন্ধ থাকবে (preference মনে থাকবে)।
6. Key Expire হলে **Auto Sign Out** হয়ে Login পেজে যাবে।

## Emote পেজ
- একসাথে সব না — **প্রথম ১০০টি emote**, নিচে **LOAD NEW EMOTE** বাটন, ক্লিকে পরের ১০০টি। Refresh না করা পর্যন্ত দেখানো emote গুলো DOM-এই থাকবে, `send()` লজিক আগেরটাই।
- **Select Bot** ক্লিক করলে Bot তালিকা ভাসমানভাবে আসবে — প্রায় ৪টি Bot দেখা যাবে, বাকিগুলো scroll করে আসবে। Server Select ও JSON/Guest/Manual তিন লজিকই আগের মতো।

## Admin Panel (`/romjan100`) — TCP-এর মতো আলাদা আলাদা ট্যাব
🏠 Overview (Visit counter) · 🌐 Website (Task/Maintenance/Social + **নতুন Branding কার্ড**) · 🔐 Login Mode (JSON/API/Manual + Guest API) · 🤖 Bots & Servers · 🔑 **Keys** · 💾 Backup · 🛡️ Password

- **Branding কার্ড:** Header-এর নাম (Site Title), Developer Name, Avatar ছবির URL (HTTPS), Key Website URL, Key API URL — Save করলেই সব পেজে আপডেট। (Page `<title>` সবসময় AX EMOTE SERVER-ই থাকে।)
- **Keys কার্ড:** কয়টি Key, মেয়াদ কত ঘণ্টা (User-এর GET KEY দিয়ে তৈরি Key = ২৪ ঘণ্টা), এক Key কতজন ব্যবহার করতে পারবে — দিয়ে **GENERATE KEY**। তৈরি Key গুলো একবারই দেখাবে, কপি করে রাখুন।
- **Key Counter:** All Keys / Active Keys / Expired Keys / Online Now — শুধু গণনা, প্রতিটি Key-এর তালিকা নয় (সাইটে চাপ পড়বে না)।
- **Maintenance:** আগের ON/OFF লজিকই, দেখতে TCP স্টাইলে।

## GET KEY বাটন — Key Website থেকে Key বানাতে আপনাকে যা দিতে হবে
Admin Panel → 🌐 Website → Branding কার্ডে দুইভাবে সেট করা যাবে (HTTPS URL):

**Option A — শুধু Key Website-এর লিংক (সহজ):** যেকোনো একটা Key ওয়েবসাইটের URL দিন (`Key Website URL`)। User GET KEY ক্লিকে সেই ওয়েবসাইটে যাবে, সেখান থেকে Key নিয়ে এসে Login পেজে বসাবে। এজন্য আপনার শুধু **ওয়েবসাইটের লিংকটা** দিলেই হবে।

**Option B — সরাসরি Key তৈরি (API):** আপনার Key Website-এর **API URL** দিন (`Key API URL`)। GET KEY ক্লিক করলেই ওই API থেকে Key তৈরি হয়ে Login বক্সে ভরে যাবে (মেয়াদ ২৪ ঘণ্টা, ১ জন ব্যবহারকারী)।
API-এর response হতে হবে যেকোনো একটা:
- JSON: `{"key": "AX-XXXXXX-XXXXXX"}` (অথবা `"code"` / `"access_key"` নামেও চলবে), অথবা
- Plain text: শুধু Key-টা লেখা থাকবে।

আপনাকে দিতে হবে: **(১)** Key Website-এর URL অথবা **(২)** API URL + একটা sample response, আর API-তে কোনো secret key/header লাগলে সেটা। নিজে Key ওয়েবসাইট না বানালে Option A-তে যেকোনো Key সাইটের লিংক বসালেই হবে।

## PHP Frontend (ঐচ্ছিক — PHP hosting-এর জন্য)
`php-frontend/` ফোল্ডারে PHP ভার্সনের Login/Maintenance পেজ আছে।
- সত্যটা জেনে রাখুন: **Garena bot (bot_worker) PHP-তে চালানো যায় না** — Emote পাঠানোর আসল কাজ Python backend-ই করবে (আগের hosting-এই)। PHP শুধু সামনের Login পেজ।
- ব্যবহার: `php-frontend/config.php`-তে `$AX_API_BASE = 'আপনার Python backend URL';` দিন, তারপর `php-frontend/` এর ফাইলগুলো PHP hosting-এ তুলুন।
- User PHP পেজে Key দিয়ে Login করলে (proxy হয়ে backend যাচাই করে), এরপর backend URL-এ পাঠানো হবে — সেখানে একই Key দিয়ে Login করলেই Emote পেজ (একই IP+Browser বলে একই user হিসেবে ধরা হয়)।
- `.htaccess` দিলে `/maintenance` → Maintenance পেজ PHP hosting-এও চলবে।
- **সরলতম পথ:** পুরো zip-টাই আগের মতো Python hosting-এ (Render/Railway) চালান — Login পেজসহ সবকিছু ওই এক backend থেকেই চলবে, PHP ফোল্ডার লাগবে না।

## নিরাপত্তা নোট
- Key গুলো `AX_STORE_FILE`-এ (অথবা memory-তে) থাকে — আগের Guest password ফাইলের মতোই এই ফাইলটি সুরক্ষিত জায়গায় রাখুন, public করবেন না।
- Login পেজে Admin password দিয়ে Login হবে না — শুধু `/romjan100`-এই Admin password চলবে।

## Firebase Firestore (Manual Copy-Paste Login-এর জন্য)
Key Generator (PHP) Key তৈরি করলেই Firestore-এর `keys` collection-এ sync হয়; Emote (Python) লগইনে local-এ না পেলে Firestore থেকে যাচাই করে। InfinityFree ব্লক থাকলেও manual paste ও WebView APK থেকে লগইন হবে।

- **InfinityFree:** `firebase-service.json` ফাইলটি **`htdocs`-এর বাইরে** (account root-এ) রাখো, নাম ঠিক `firebase-service.json`। htdocs-এর ভিতরে রাখলে public হয়ে যাবে — সাবধান।
- **Render:** Environment Variables-এ `GOOGLE_SERVICE_JSON` নামে JSON ফাইলের **পুরো কনটেন্ট paste** করো (অথবা `FIREBASE_SERVICE_FILE` env দিয়ে ফাইলের পথ দাও)। তারপর Redeploy করো।
- Service account secret কারো সাথে share করো না, GitHub repo-তেও upload করো না।
