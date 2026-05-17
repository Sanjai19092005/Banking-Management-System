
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
5. Choose file: [database/schema.sql](cci:7://file:///Users/sanjaibaskar/CascadeProjects/windsurf-project/banking-management-system/database/schema.sql:0:0-0:0)
6. Click "Go" to import
7. After successful import, import [database/procedures_triggers_views.sql](cci:7://file:///Users/sanjaibaskar/CascadeProjects/windsurf-project/banking-management-system/database/procedures_triggers_views.sql:0:0-0:0)
8. Verify all tables, procedures, triggers, and views are created

### Step 3: Configure Database Connection

1. Open [backend/includes/db.php](cci:7://file:///Users/sanjaibaskar/CascadeProjects/windsurf-project/banking-management-system/backend/includes/db.php:0:0-0:0)
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'banking_system');
   define('DB_USER', 'root');
   define('DB_PASS', '');
