# 📘 Planner App

A full-stack mobile productivity application built using React Native (Expo), PHP backend, and MySQL database.

This app helps users manage daily tasks, schedules, and personal planning efficiently.

---

## 🚀 Features

- User Registration & Login
- Task CRUD (Create, Read, Update, Delete)
- Task Priorities
- Dashboard with KPIs
- Profile Management
- Avatar Upload
- Modern UI/UX
- REST API Backend

---

## 🧑‍💻 Tech Stack

### Frontend
- React Native (Expo)
- TypeScript
- React Native Paper
- Expo Router

### Backend
- PHP (REST APIs)
- XAMPP (Apache Server)

### Database
- MySQL

---

## 📁 Project Structure
# 📘 Planner App

A full-stack mobile productivity application built using React Native (Expo), PHP backend, and MySQL database.

This app helps users manage daily tasks, schedules, and personal planning efficiently.

---

## 🚀 Features

- User Registration & Login
- Task CRUD (Create, Read, Update, Delete)
- Task Priorities
- Dashboard with KPIs
- Profile Management
- Avatar Upload
- Modern UI/UX
- REST API Backend

---

## 🧑‍💻 Tech Stack

### Frontend
- React Native (Expo)
- TypeScript
- React Native Paper
- Expo Router

### Backend
- PHP (REST APIs)
- XAMPP (Apache Server)

### Database
- MySQL

---

## 📁 Project Structure

planner_app/
├── backend/ → PHP APIs
├── database/ → SQL files
├── app/ → Expo app screens
├── src/ → services & types
├── package.json


---

## ⚙️ Setup Instructions

Follow these steps carefully.

---

### 1️⃣ Clone Repository

git clone https://github.com/YOUR_USERNAME/planner_app.git

cd planner_app

---

### 2️⃣ Install Node Modules

npm install


---

### 3️⃣ Setup Backend (XAMPP)

1. Install XAMPP
2. Copy `backend` folder into:

C:/xampp/htdocs/planner-api


3. Start Apache + MySQL

---

### 4️⃣ Setup Database

1. Open phpMyAdmin
2. Create database:

planner_db

3. Import SQL file:

backend/database/planner_db.sql

---

### 5️⃣ Configure API URL

Update `src/services/api.ts`:

const API_URL = "http://localhost/planner-api/api";


Replace baseURL with your PC IP:

Example:

http://192.168.1.2/planner-api/backend


### 6️⃣ Run Expo

npm start


Scan QR with Expo Go app.

---

## 🧪 Testing

- Login/Register
- Add tasks
- Edit tasks
- Upload avatar
- Dashboard view

---

## 📌 Notes

- Phone & PC must be on same WiFi
- Do NOT use localhost (use IP address)
- Built for learning & academic purposes

---

## 👨‍💻 Author

Planner App Project  
Full Stack Mobile Application