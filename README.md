# AI Stock Market Dashboard

## Overview

The **Stock Market Dashboard** is a full-stack web application designed to help users monitor financial markets, organize personal investments and receive AI-assisted stock price predictions.

The application combines a modern **Laravel** backend with a **Vue.js** frontend while integrating an independent **Machine Learning microservice** developed using **FastAPI** and **Scikit-learn**.

---

# Main Features

## User Authentication

Authentication is built on **Laravel Breeze** and extended with multiple security mechanisms to provide a secure and reliable user experience.

The authentication system includes:

- User Registration
- Secure Login
- Password Hashing
- Email Verification
- Password Reset via Email
- Email-based Two-Factor Authentication (2FA)
- Session Protection
- Remember Me functionality

Passwords are securely hashed before being stored in the database using Laravel's built-in hashing mechanism. Every account must verify its email address before accessing the application's protected features, ensuring that only valid users can use the platform.

To further improve security, the login process includes **Two-Factor Authentication (2FA)**. After entering valid credentials, users receive a one-time verification code via email, which must be entered before authentication is completed. This additional security layer helps protect user accounts against unauthorized access.

---

## Registration Page

The registration page provides a clean and intuitive interface that allows users to create a new account quickly.

During registration, users are required to enter:

- Full Name
- Email Address
- Password
- Password Confirmation

The application validates all submitted information, ensuring that:

- Email addresses are unique.
- Passwords satisfy Laravel's default security requirements.
- Password confirmation matches the original password.

After a successful registration, users receive an email verification link. The account becomes fully active only after the email address has been verified.

---

## Login & Password Recovery

The login page offers a secure authentication workflow together with account recovery features.

Users can:

- Log in using their email address and password.
- Stay authenticated using the **Remember Me** option.
- Recover forgotten passwords through email.
- Reset their password using a secure reset token.
- Complete Two-Factor Authentication using an email verification code.

The password reset workflow is fully integrated with Laravel's authentication system, allowing users to safely recover access to their accounts without administrator intervention.

---

## Dashboard

The Dashboard provides users with a centralized overview of their investment activity and the latest market information immediately after logging into the application.

The dashboard displays:

- Personalized portfolio summary
- Total portfolio value
- Number of owned positions
- Number of stocks in the watchlist
- Recent market news
- Quick access to frequently used features

Users can quickly navigate to their portfolio, watchlist or search for new companies directly from the dashboard, making it the main entry point of the application.

The dashboard combines data from multiple modules into a single interface, allowing users to monitor their investments and stay informed about recent market developments without navigating through multiple pages.

---

## Stock Market Module

The Stock Market module allows users to search and explore publicly traded companies using real-time financial data provided by the **Finnhub API**.

For every company, the application displays:

- Current stock price
- Daily price change
- Percentage variation
- Company profile
- Exchange
- Country
- IPO date
- Official website

The search functionality provides live suggestions while typing, making it easy to navigate through thousands of listed companies.

All market information is retrieved in real time to ensure users always have access to the latest available financial data.

---

## AI Stock Price Prediction

The application integrates a dedicated **Machine Learning microservice** developed with **FastAPI**, allowing users to obtain AI-generated stock price predictions.

The prediction model is implemented using a **Random Forest Regressor** trained on historical market data collected through **Yahoo Finance**.

Model characteristics:

- Trained using historical data from **50 major US companies**.
- Uses approximately **25,000 historical trading records**.
- Implements a **sliding window** approach based on the previous **5 closing prices**.
- Predicts the expected closing price for the next trading day.

For every stock, the application displays:

- Current market price
- AI predicted price
- Expected percentage change

The prediction service runs independently from the Laravel application and communicates through a REST API, demonstrating the integration of Machine Learning into a modern web application architecture.

---

## Watchlist

The Watchlist module enables users to build a personalized list of companies they wish to monitor.

Users can:

- Add stocks to their watchlist.
- Remove stocks.
- View all saved companies.
- Prevent duplicate entries.

The watchlist provides quick access to frequently monitored companies without requiring users to search for them repeatedly.

---

## Portfolio Management

The Portfolio module allows users to simulate stock investments without connecting to a real brokerage account.

Each portfolio position stores:

- Company name
- Stock symbol
- Purchase price
- Quantity of shares

Users can create a virtual investment portfolio, experiment with different investment strategies, and organize their holdings in a simple and intuitive interface.

---

## Administration Panel

The application includes a dedicated administration panel available only to users with the **Administrator** role.

Access is protected through custom Laravel middleware that restricts administrative functionality to authorized users.

Administrator capabilities include:

- Viewing all registered users.
- Searching users by name or email.
- Deleting user accounts.

This module demonstrates role-based authorization, route protection, and custom middleware implementation within Laravel.

---

# Artificial Intelligence Module

One of the primary objectives of this project was integrating Machine Learning into a production-style web application.

Instead of embedding prediction logic directly into Laravel, an independent Python microservice was developed.

The prediction service exposes a REST API built with **FastAPI** and communicates with Laravel through HTTP requests.

This architecture allows the prediction engine to be retrained or replaced without modifying the web application itself.

---

# Machine Learning Pipeline

The prediction workflow consists of several independent stages.

## 1. Historical Data Collection

Historical stock prices are collected using **Yahoo Finance (yfinance)**.

Approximately two years of daily market data are downloaded for around **50 major US companies**.

Each dataset contains:

- Opening price
- Highest price
- Lowest price
- Closing price
- Trading volume

---

## 2. Feature Engineering

For every trading day, the previous **five closing prices** become the input features.

Example:

| Close (-5) | Close (-4) | Close (-3) | Close (-2) | Close (-1) | Target |
| ---------- | ---------- | ---------- | ---------- | ---------- | ------ |
| 210        | 212        | 214        | 215        | 217        | 219    |

This allows the model to capture short-term market trends.

---

## 3. Model Training

The prediction engine uses a **Random Forest Regressor** implemented with **Scikit-learn**.

The dataset is automatically divided into training and testing subsets while preserving chronological order.

Model performance is evaluated using:

- **Mean Absolute Error (MAE):** approximately **3.2**
- **R² Score:** approximately **0.74**

After training, the model is serialized using **Joblib** and stored locally, allowing the FastAPI service to load the trained model without retraining it for every prediction request.

---

## 4. Prediction Service

Whenever a user opens a stock page:

1. Laravel sends a request to the FastAPI service.
2. FastAPI downloads the latest historical prices.
3. The trained model generates a prediction.
4. The API returns:

- Current price
- Predicted price
- Expected difference
- Expected percentage change

Laravel then displays the prediction alongside the stock information.

---

# System Architecture

```text
                    Vue.js 3
                        │
                 Inertia.js
                        │
                Laravel Backend
                        │
        ┌───────────────┴───────────────┐
        │                               │
        │                               │
 Finnhub REST API              FastAPI ML Service
        │                               │
 Live Market Data         Random Forest Prediction
        │                               │
        └───────────────┬───────────────┘
                        │
                  PostgreSQL Database
```

# Installation

## Prerequisites

Before running the project, make sure the following software is installed:

- Docker Desktop
- Docker Compose
- PHP 8.3
- Composer
- Node.js v22
- Python 3.12
- Git

---

# Clone the Repository

```bash
git clone https://github.com/your-username/AI-Stock-Dashboard.git](https://github.com/Dragos-Grigore/PHP_Laravel_VueJs_Project.git

cd PHP_Laravel_VueJs_Project
```

---

# ⚙️ Backend Setup

Navigate to the backend directory.

```bash
cd backend
```

Copy the environment configuration.

```bash
cp .env.example .env
```

Generate the application key.

```bash
php artisan key:generate
```

Install the PHP dependencies.

```bash
composer install
```

Install the frontend dependencies.

```bash
npm install
```

Start the Docker containers.

```bash
docker compose up -d
```

Run the database migrations.

```bash
docker compose exec app php artisan migrate
```

Compile frontend assets.

```bash
npm run dev
```

The Laravel application will now be available at:

```
http://localhost
```

---

# Machine Learning Service Setup

Navigate to the Machine Learning directory.

```bash
cd ml-api
```

Create a virtual environment.

```bash
python -m venv venv
```

Activate it.

### Windows

```bash
venv\Scripts\activate
```

### Linux / macOS

```bash
source venv/bin/activate
```

Install all required packages.

```bash
pip install -r requirements.txt
```

---

# Environment Variables

Create the environment configuration.

```bash
cp .env.example .env
```

The Machine Learning service currently uses Yahoo Finance for historical data, therefore no API key is required.

---

# Train the Machine Learning Model

Before running the prediction service, train the model.

```bash
python train.py
```

During training the application will:

- Download historical stock prices
- Generate training features
- Train the Random Forest model
- Evaluate model performance
- Save the trained model

The generated model will be stored inside:

```
ml-api/models/stock_model.pkl
```

> **Note:** The trained model is intentionally excluded from the Git repository because its size exceeds GitHub's file size limit. Simply execute `python train.py` to generate it locally.

---

# Run the Prediction API

Start the FastAPI server.

```bash
uvicorn app:app --reload
```

The API will be available at:

```
http://127.0.0.1:8000
```

Interactive API documentation:

```
http://127.0.0.1:8000/docs
```

---

# Laravel Integration

Whenever a user opens a stock page, Laravel automatically requests a prediction from the Machine Learning service.

The communication flow is illustrated below.

```
User

↓

Laravel

↓

PredictionService

↓

FastAPI

↓

Random Forest Model

↓

Prediction

↓

Laravel

↓

Vue.js
```

---

# Security

The application implements several security mechanisms:

- Password hashing using Laravel Hash
- CSRF protection
- Email verification
- Email-based Two-Factor Authentication
- Administrator middleware
- Role-based authorization
- Input validation
- API rate limiting
- Secure session handling
