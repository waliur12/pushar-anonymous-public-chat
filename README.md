# Laravel Anonymous Public Chat

A simple real-time public chat application built with **Laravel**, **Vite**, and **Pusher**.  
Users can join anonymously and exchange messages instantly in a shared room.

---

## Features
- 🔹 Anonymous chat (no registration required)
- 🔹 Real-time messaging via Pusher Channels
- 🔹 Laravel backend with Vite-powered frontend
- 🔹 Lightweight and easy to deploy

---

## Tech Stack
- **Backend:** Laravel
- **Frontend:** Vite, JavaScript, TailwindCSS (optional)
- **Realtime:** Pusher Channels

---

## Getting Started

### Prerequisites
- PHP 8.1+ and Composer
- Node.js & npm
- A [Pusher account](https://pusher.com/) with an app key, secret, and cluster

### Installation
1. Clone the repository:
   ```bash
    git clone https://github.com/waliur12/pushar-anonymous-public-chat
    cd pushar-anonymous-public-chat

2. Install PHP dependencies:
    ```bash
    composer install

3. Install JS dependencies:
    ```bash
    npm install

4. Create a .env file and add your Pusher credentials:
    ```env
    BROADCAST_DRIVER=pusher

    PUSHER_APP_ID="your_app_id"
    PUSHER_APP_KEY="your_app_key"
    PUSHER_APP_SECRET="your_app_secret"
    PUSHER_APP_CLUSTER="your_cluster"

    VITE_PUSHER_APP_KEY=${PUSHER_APP_KEY}
    VITE_PUSHER_APP_CLUSTER=${PUSHER_APP_CLUSTER}

5. Run migrations:
    ```bash
    php artisan migrate

6. Start the Laravel server:
    ```bash
    php artisan serve

7. Run Vite for frontend assets:
    ```bash
    npm run dev


