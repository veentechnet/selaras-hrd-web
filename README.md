# Selaras HRD System

**Selaras HRD System** is a comprehensive Human Resource Information System (HRIS) designed to streamline and digitalize HR management processes. Built with robust technologies, it offers a secure, efficient, and user-friendly platform for managing the entire employee lifecycle—from recruitment to resignation.

---

## 🚀 Product Goals & Targets

Our primary goal is to empower organizations with a centralized platform for HR excellence.

* **Efficiency**: Automate manual tasks like payroll calculation, attendance tracking, and leave management to save time and reduce errors.
* **Transparency**: Provide clear and accessible data for both employees (payslips, feedback) and management (dashboards, reports).
* **Compliance**: Ensure standardized processes for contracts, resignations, and employee agreements.
* **Accessibility**: Enable secure access to HR services for all employees, regardless of their role or location.
* **Data-Driven Decision Making**: Equip management with real-time insights via comprehensive dashboards and exportable reports.

---

## ✨ Key Features

### 👥 1. Employee Management

* **Digital Database**: Centralized repository for all employee data.
* **Contract Management**: Create, approve, and track employee contracts digitally.
* **Resignation Handling**: Streamlined resignation submission, approval, and tracking workflows.
* **Role-Based Access**: Granular permission controls for Admin, Directors, Managers, and Staff.

### 📅 2. Attendance & Leave

* **Smart Attendance Tracking**: Monitor daily shifts, check-logs, and presence summaries.
* **Leave Management**: Easy submission and approval process for annual leave, sick leave, and permissions.
* **Overtime Management**: Digital overtime submission and approval to ensure fair compensation.
* **Detailed Reporting**: Export attendance and leave reports to PDF or Excel.

### 💰 3. Payroll & Benefits

* **Automated Salary Slips**: Generate and distribute digital salary slips to employees.
* **Loan Management**: Facilitate employee loan applications, approvals, and tracking.
* **Salary Adjustments**: Manage salary updates and corrections seamlessly.

### 📢 4. Recruitment & Career

* **Career Portal**: Public-facing page for job listings (`/career`).
* **Applicant Tracking**: Manage job applications, view candidate details, and export applicant data.
* **Job Posting Management**: Create and update job vacancies dynamically.

### 📊 5. Performance & Feedback

* **Employee Evaluation**: Tools for submitting and reviewing employee performance assessments.
* **Feedback System**: Channel for employees to send feedback and for management to review it.
* **Engagement**: Foster a culture of open communication and continuous improvement.

---

## 🛠️ Technology Stack

* **Backend**: [Laravel 8.x](https://laravel.com/) - A robust PHP framework for scalable web applications.
* **Frontend**: [Tailwind CSS 3.x](https://tailwindcss.com/) - Utility-first CSS framework for rapid UI development.
* **Database**: MySQL (implied)
* **Key Libraries**:
  * `barryvdh/laravel-dompdf`: PDF generation for reports and slips.
  * `maatwebsite/excel`: Excel export capabilities.
  * `simplesoftwareio/simple-qrcode`: QR Code generation for job postings/verification.

---

## ⚙️ Installation & Setup

Follow these steps to set up the project locally:

1. **Clone the Repository**

    ```bash
    git clone https://github.com/your-repo/selaras-hrd.git
    cd selaras-hrd
    ```

2. **Install PHP Dependencies**

    ```bash
    composer install
    ```

3. **Install Frontend Dependencies**

    ```bash
    npm install && npm run dev
    ```

4. **Environment Configuration**
    Copy the example environment file and configure your database settings:

    ```bash
    cp .env.example .env
    ```

    *Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in the `.env` file.*

5. **Generate Application Key**

    ```bash
    php artisan key:generate
    ```

6. **Run Migrations**
    Set up the database tables:

    ```bash
    php artisan migrate
    ```

7. **Serve the Application**

    ```bash
    php artisan serve
    ```

    Visit `http://127.0.0.1:8000` in your browser.

---

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
