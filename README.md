# Form Validation Project

A modern, elegant form validation system built with **Laravel 11** featuring real-time validation, event-driven architecture, and a beautifully designed registration interface.

---

## 🎯 Project Overview

This project demonstrates a complete form validation workflow using Laravel's robust validation system combined with event listeners. It includes a sophisticated registration form with input validation for user details (name, email, phone) and image upload with real-time feedback.

### Key Highlights
- ✅ **Comprehensive Form Validation** - Name, email, phone, and image file validation
- 🎨 **Beautiful UI** - Modern gradient design with elegant typography
- 📡 **Event-Driven Architecture** - Uses Laravel Events & Listeners for form submission handling
- 🔒 **File Upload Security** - Image validation with size and MIME type restrictions
- 📱 **Responsive Design** - Mobile-friendly interface

---

## 📹 Demo Video

(https://www.loom.com/share/d6c8a21883c84f1d97db3d695539cf2d)


---

## ✨ Features

- **Real-time Form Validation**
  - Name validation (minimum 3 characters)
  - Email validation with RFC standards
  - Phone number validation (10-15 digits)
  - Image file validation (JPG, JPEG, PNG, GIF, max 2MB)

- **Event Broadcasting**
  - `FormSubmitted` event triggers when form is validated
  - `HandleFormSubmit` listener processes the form data

- **User-Friendly Design**
  - Gradient backgrounds with subtle animations
  - Custom fonts (Cormorant Garamond, Outfit)
  - Smooth transitions and visual feedback
  - Professional color scheme

---

## 🛠️ Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL or SQLite

### Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd formValidation
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Setup environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Build assets**
   ```bash
   npm run build
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

   Access the application at: `http://localhost:8000`

---

## 📋 Validation Rules

The form validates the following fields:

| Field | Rules | Description |
|-------|-------|-------------|
| **Name** | `required`, `min:3` | Must be provided and at least 3 characters |
| **Email** | `required`, `email` | Must be a valid email address |
| **Phone** | `required`, `digits_between:10,15` | Must be 10-15 digits |
| **Image** | `required`, `image`, `mimes:jpg,jpeg,png,gif`, `max:2048` | Must be an image file, max 2MB |

---

## 📁 Project Structure

```
formValidation/
├── app/
│   ├── Events/
│   │   └── FormSubmitted.php          # Event triggered on form submission
│   ├── Http/
│   │   └── Controllers/
│   │       └── FormController.php     # Handles form display and submission
│   ├── Listeners/
│   │   └── HandleFormSubmit.php       # Listens and processes form events
│   └── Models/
│       └── User.php                   # User model
├── resources/
│   ├── css/
│   │   └── app.css                    # Application styles
│   ├── js/
│   │   └── app.js                     # JavaScript logic
│   └── views/
│       └── form.blade.php             # Registration form view
├── routes/
│   └── web.php                        # Web routes
├── config/                            # Configuration files
├── database/                          # Migrations and seeders
├── storage/                           # File storage
├── tests/                             # Unit and feature tests
└── README.md                          # This file
```

---

## 🚀 Usage

### Accessing the Form
Navigate to the main route of the application:
```
http://localhost:8000/form
```

### Submitting the Form
1. Fill in the registration form with valid data
2. Select an image file (JPG, PNG, GIF - max 2MB)
3. Click submit
4. The form will validate all fields
5. If valid, the `FormSubmitted` event fires and is processed by the listener
6. Success message is displayed

### Error Handling
- Invalid inputs show validation error messages
- File size or type errors are caught and reported
- User is redirected back to the form with error details

---

## 💻 Technologies Used

- **Backend**: Laravel 11, PHP 8.2+
- **Frontend**: Blade Templates, HTML5, CSS3, Vanilla JavaScript
- **Build Tools**: Vite, npm
- **Database**: MySQL/SQLite (Laravel default)
- **Architecture**: MVC with Event-Driven Pattern

---

## 📝 License

MIT License - feel free to use this project as a reference or template.

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
