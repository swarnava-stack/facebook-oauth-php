# facebook-oauth-php
A PHP-based Facebook OAuth 2.0 login integration featuring secure authentication, session management, a protected profile dashboard, and responsive UI. Built using PHP, cURL, and the Meta Graph API.

# Facebook OAuth Login using PHP

A PHP-based Facebook OAuth 2.0 authentication project that allows users to sign in using their Facebook accounts, authenticate securely, manage sessions, and access a protected profile dashboard.

## 🚀 Features

- **Facebook OAuth 2.0 Login** – Authenticate users using their Facebook account.
- **Session Management** – Maintain authenticated user sessions using PHP sessions.
- **CSRF Protection** – Validate OAuth state parameters to protect the authentication flow.
- **Protected Profile Page** – Restrict dashboard access to authenticated users.
- **Facebook Profile Integration** – Retrieve basic user information through the Meta Graph API.
- **Secure Session Handling** – Regenerate session IDs during authentication.
- **Logout Functionality** – End authenticated sessions securely.
- **Responsive Interface** – Simple user-friendly interface with CSS styling.
- **PHP & cURL Integration** – Communicate with Facebook's OAuth endpoints and Graph API.

## 🛠️ Tech Stack

- PHP
- HTML5
- CSS3
- cURL
- Facebook OAuth 2.0
- Meta Graph API

## 📁 Project Structure

```text
facebook-oauth-php/
│
├── index.php
├── login.php
├── facebook-oauth.php
├── profile.php
├── logout.php
├── style.css
├── cacert.pem
├── .env.example
├── .gitignore
└── README.md
```

## ⚙️ Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR-USERNAME/facebook-oauth-php.git
```

### 2. Navigate to the Project Directory

```bash
cd facebook-oauth-php
```

### 3. Configure Facebook Login

1. Visit the [Meta for Developers](https://developers.facebook.com/) portal.
2. Create or select a Meta application.
3. Configure Facebook Login.
4. Set the appropriate OAuth redirect URI in your application settings.
5. Obtain your Facebook App ID and App Secret.

### 4. Configure Environment Variables

Configure the application with your Facebook App ID, App Secret and redirect URI.

Use the provided `.env.example` as a configuration reference and ensure sensitive credentials are never committed to GitHub.

### 5. Run the Project Locally

Using PHP's built-in development server:

```bash
php -S localhost:8000
```

Open your browser and visit:

```text
http://localhost:8000
```

## 🔐 Authentication Flow

1. The user opens the login page.
2. The user clicks the Facebook Login button.
3. The application redirects the user to Facebook's OAuth authorization page.
4. The user authorizes the application.
5. Facebook redirects the user back to the configured callback URL.
6. The application validates the OAuth state and exchanges the authorization code for an access token.
7. The application retrieves basic profile information.
8. A PHP session is established.
9. The user is redirected to the protected profile page.

## 🔒 Security Considerations

- Never expose your Facebook App Secret in a public repository.
- Use environment variables or secure server-side configuration for credentials.
- Validate OAuth state parameters.
- Regenerate session IDs after authentication.
- Protect pages that require authentication.
- Use HTTPS in production environments.
- Avoid committing private keys, secrets or sensitive configuration files.


```text
screenshots/
├── login.png
└── profile.png
```

## 📌 Requirements

- PHP 7.4+ (PHP 8+ recommended)
- cURL extension enabled
- Internet connection
- Meta Developer account and configured Facebook application

## 🎯 Project Purpose

This project demonstrates the implementation of OAuth 2.0 authentication using Facebook in PHP, including authentication workflows, session handling, API integration and protected pages.

## 👨‍💻 Author

Swarnava Lahiri

## 📄 License

This project is available for educational and personal development purposes. Add a license file if you intend to formally specify reuse and distribution permissions.
