# Banking Management System

A complete full-stack banking management system built with PHP, MySQL, HTML, CSS, and JavaScript. This project demonstrates advanced database concepts including stored procedures, triggers, views, and ACID properties.

## Tech Stack

### Backend
- **PHP** - Server-side scripting
- **MySQL** - Database management
- **PDO** - Secure database connectivity
- **Session Management** - User authentication

### Frontend
- **HTML5** - Markup structure
- **CSS3** - Modern styling with dark blue banking theme
- **JavaScript** - Client-side functionality
- **Fetch API** - AJAX requests

## Features

### User Features
- ✅ User Registration with validation
- ✅ Secure Login/Logout system
- ✅ Create Bank Account (Savings, Current, Fixed Deposit)
- ✅ Deposit Money
- ✅ Withdraw Money
- ✅ Transfer Money Between Accounts
- ✅ View Current Balance
- ✅ Transaction History
- ✅ Loan Application Module
- ✅ EMI Calculator
- ✅ Loan Eligibility Checker
- ✅ Download Transaction Receipt
- ✅ Dashboard Statistics

### Admin Features
- ✅ Admin Dashboard with Analytics
- ✅ Search Customer
- ✅ View All Customers
- ✅ Update Customer Details
- ✅ Delete Customer Account
- ✅ Approve/Reject Loan Applications
- ✅ View All Transactions
- ✅ System Statistics

### Database Features
- ✅ Proper Normalization
- ✅ Primary Keys & Foreign Keys
- ✅ Constraints (CHECK, NOT NULL, UNIQUE)
- ✅ SQL Joins (INNER, LEFT)
- ✅ Stored Procedures
- ✅ Triggers
- ✅ Views
- ✅ Indexing
- ✅ ACID Properties
- ✅ Transactions

## Project Structure

```
banking-management-system/
├── backend/
│   ├── includes/
│   │   └── db.php                    # Database connection
│   ├── auth/
│   │   ├── login.php                 # Login handler
│   │   ├── register.php              # Registration handler
│   │   └── logout.php                # Logout handler
│   ├── accounts/
│   │   ├── create_account.php        # Create new account
│   │   ├── get_accounts.php          # Get user accounts
│   │   └── get_account_details.php   # Get account details
│   ├── transactions/
│   │   ├── deposit.php               # Deposit money
│   │   ├── withdraw.php              # Withdraw money
│   │   ├── transfer.php               # Transfer money
│   │   └── get_transactions.php       # Get transaction history
│   ├── loans/
│   │   ├── apply_loan.php            # Apply for loan
│   │   ├── get_loans.php              # Get user loans
│   │   └── calculate_emi.php         # EMI calculator
│   └── admin/
│       ├── dashboard_stats.php        # Admin dashboard stats
│       ├── get_all_customers.php      # Get all customers
│       ├── search_customer.php        # Search customers
│       ├── approve_loan.php           # Approve loan
│       ├── update_customer.php        # Update customer
│       └── delete_customer.php        # Delete customer
├── frontend/
│   ├── css/
│   │   └── style.css                 # Modern banking theme styles
│   ├── js/
│   │   ├── script.js                 # User dashboard JavaScript
│   │   └── admin_script.js           # Admin dashboard JavaScript
│   ├── login.html                    # Login page
│   ├── register.html                 # Registration page
│   ├── dashboard.html                 # User dashboard
│   └── admin_dashboard.html          # Admin dashboard
├── database/
│   ├── schema.sql                    # Database schema
│   └── procedures_triggers_views.sql # Stored procedures, triggers, views
└── README.md                         # This file
```

## Database Schema

### Tables

1. **users** - Customer information
2. **accounts** - Bank account details
3. **transactions** - Transaction records
4. **loans** - Loan applications
5. **loan_repayments** - Loan repayment history
6. **admins** - Admin user information

### Views

1. **v_account_summary** - Account details with user information
2. **v_transaction_history** - Transaction history with account details
3. **v_loan_details** - Loan details with customer information
4. **v_daily_transaction_summary** - Daily transaction summary
5. **v_customer_portfolio** - Customer portfolio overview

### Stored Procedures

1. **GenerateAccountNumber** - Auto-generate account numbers
2. **CreateAccount** - Create new bank account
3. **DepositMoney** - Handle deposits with validation
4. **WithdrawMoney** - Handle withdrawals with balance check
5. **TransferMoney** - Handle transfers between accounts
6. **CalculateEMI** - Calculate EMI for loans
7. **ApplyLoan** - Process loan applications
8. **ApproveLoan** - Approve and disburse loans
9. **GetAccountSummary** - Get account summary

### Triggers

1. **trg_users_update_timestamp** - Update user timestamp on modification
2. **trg_account_balance_log** - Log balance changes
3. **trg_loan_repayment_update** - Update loan status on repayment

## Prerequisites

Before running this project, ensure you have:

1. **XAMPP** (or WAMP/MAMP) - [Download here](https://www.apachefriends.org/)
   - Apache Server
   - MySQL Database
   - PHP (7.4 or higher)
2. **Web Browser** - Chrome, Firefox, or Edge
3. **Text Editor** - VS Code, Sublime Text, or Notepad++

## Setup Instructions

### Step 1: Install XAMPP

1. Download and install XAMPP from the official website
2. Start Apache and MySQL from XAMPP Control Panel
3. Verify both services are running (green indicator)

### Step 2: Import Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named `banking_system`
3. Click on the `banking_system` database
4. Go to "Import" tab
5. Choose file: `database/schema.sql`
6. Click "Go" to import
7. After successful import, import `database/procedures_triggers_views.sql`
8. Verify all tables, procedures, triggers, and views are created

### Step 3: Configure Database Connection

1. Open `backend/includes/db.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'banking_system');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
3. Default XAMPP credentials are usually:
   - Username: `root`
   - Password: (empty)

### Step 4: Place Project in XAMPP htdocs

1. Copy the entire `banking-management-system` folder
2. Paste it in: `C:\xampp\htdocs\` (Windows)
   or `/Applications/XAMPP/htdocs/` (Mac)
   or `/opt/lampp/htdocs/` (Linux)

### Step 5: Access the Application

1. Open your web browser
2. Navigate to: `http://localhost/banking-management-system/frontend/login.html`
3. You should see the login page

## Default Credentials

### Admin Account
- **Username:** `admin`
- **Password:** `password`

### Test User Account
- **Username:** `john_doe`
- **Password:** `password`

**Note:** You can register new users from the registration page.

## How to Use the Application

### User Dashboard

1. **Register/Login**
   - Click "Register here" on login page
   - Fill in your details
   - Login with your credentials

2. **Create Account**
   - Go to "My Accounts" section
   - Click "Create New Account"
   - Select account type (Savings, Current, Fixed Deposit)
   - Enter account name and initial balance
   - Click "Create Account"

3. **Deposit Money**
   - Go to "My Accounts"
   - Note your account number
   - Use the transfer feature to deposit (or implement deposit form)

4. **Withdraw Money**
   - Go to "Transfer" section
   - Use withdrawal feature (or implement withdraw form)

5. **Transfer Money**
   - Go to "Transfer" section
   - Select source account
   - Enter destination account number
   - Enter amount and description
   - Click "Transfer Money"

6. **View Transactions**
   - Go to "Transactions" section
   - Select account from dropdown
   - View transaction history

7. **Apply for Loan**
   - Go to "Loans" section
   - Click "Apply for Loan"
   - Select account, loan type, amount, tenure
   - Enter purpose
   - Submit application

8. **Calculate EMI**
   - Go to "EMI Calculator" section
   - Enter loan amount, interest rate, tenure
   - Click "Calculate EMI"
   - View EMI and total amount

### Admin Dashboard

1. **Login as Admin**
   - On login page, select "Admin" from dropdown
   - Enter admin credentials
   - Access admin dashboard

2. **View Statistics**
   - Overview section shows:
     - Total users
     - Total accounts
     - Total balance
     - Today's transactions
     - Pending loans
     - Active loans

3. **Manage Customers**
   - Go to "Customers" section
   - View all customers
   - Search by name, email, or account number
   - Edit customer details
   - Delete customer account

4. **Approve Loans**
   - Go to "Loan Approvals" section
   - View pending loan applications
   - Review loan details
   - Approve or reject loans

5. **View Transactions**
   - Go to "Transactions" section
   - View all system transactions
   - Monitor account activities

## Database Concepts Demonstrated

### 1. Normalization
- Database is normalized to 3NF
- Eliminated redundancy
- Proper separation of concerns

### 2. ACID Properties
- **Atomicity:** Transactions are all-or-nothing
- **Consistency:** Database remains consistent after transactions
- **Isolation:** Concurrent transactions don't interfere
- **Durability:** Committed transactions persist

### 3. SQL Joins
- INNER JOIN for related data
- LEFT JOIN for optional relationships
- Used in views for data aggregation

### 4. Stored Procedures
- Encapsulate business logic
- Improve performance
- Enhance security
- Reduce network traffic

### 5. Triggers
- Automatic timestamp updates
- Balance change logging
- Loan status updates

### 6. Views
- Simplify complex queries
- Provide data abstraction
- Enhance security
- Improve performance

### 7. Indexing
- Primary key indexes
- Foreign key indexes
- Composite indexes for common queries
- Improved query performance

### 8. Constraints
- PRIMARY KEY constraints
- FOREIGN KEY constraints
- UNIQUE constraints
- CHECK constraints
- NOT NULL constraints

### 9. Security
- Prepared statements (SQL injection prevention)
- Password hashing (bcrypt)
- Session management
- Input validation
- XSS prevention

## Testing the Application

### Test User Registration
1. Go to registration page
2. Fill in all required fields
3. Submit form
4. Verify success message
5. Try to login with new credentials

### Test Account Creation
1. Login as user
2. Go to "My Accounts"
3. Create new account
4. Verify account is created
5. Check account number format

### Test Money Transfer
1. Create two accounts
2. Transfer money from one to another
3. Verify balances are updated
4. Check transaction history
5. Test insufficient balance scenario

### Test Loan Application
1. Go to "Loans" section
2. Apply for a loan
3. Verify application is submitted
4. Login as admin
5. Approve the loan
6. Verify loan is disbursed

### Test Admin Functions
1. Login as admin
2. Search for customers
3. Edit customer details
4. View dashboard statistics
5. Approve pending loans

## Troubleshooting

### Database Connection Error
- **Problem:** Cannot connect to database
- **Solution:** 
  - Verify MySQL is running in XAMPP
  - Check database credentials in `db.php`
  - Ensure database `banking_system` exists

### Page Not Found (404)
- **Problem:** Cannot access application
- **Solution:**
  - Verify project is in `htdocs` folder
  - Check Apache is running
  - Verify URL is correct

### Session Not Working
- **Problem:** Cannot stay logged in
- **Solution:**
  - Check PHP session configuration
  - Verify browser cookies are enabled
  - Clear browser cache

### SQL Errors
- **Problem:** Database errors in application
- **Solution:**
  - Verify all SQL files are imported
  - Check stored procedures are created
  - Verify triggers are active

## Security Features

1. **Password Hashing** - Uses bcrypt for secure password storage
2. **SQL Injection Prevention** - Uses PDO prepared statements
3. **XSS Prevention** - Input sanitization and output encoding
4. **Session Management** - Secure session handling
5. **CSRF Protection** - Form validation
6. **Input Validation** - Server-side validation for all inputs

## Future Enhancements

- [ ] Two-factor authentication
- [ ] Email notifications
- [ ] SMS alerts for transactions
- [ ] Mobile app version
- [ ] Credit card management
- [ ] Investment portfolio
- [ ] Bill payment integration
- [ ] UPI integration
- [ ] Chatbot support
- [ ] Advanced analytics dashboard

## Project Highlights for Resume

- Developed a full-stack banking management system
- Implemented advanced database concepts (stored procedures, triggers, views)
- Ensured data integrity with ACID properties
- Created secure authentication system
- Built responsive modern UI with dark blue banking theme
- Implemented real-time transaction processing
- Designed scalable database architecture
- Used proper normalization and indexing
- Demonstrated knowledge of SQL joins and complex queries

## License

This project is for educational purposes only.

## Support

For issues or questions, please refer to the troubleshooting section or check the code comments for detailed explanations.

## Acknowledgments

This project was developed as a final year DBMS mini project demonstrating practical implementation of database concepts in a real-world banking scenario.
