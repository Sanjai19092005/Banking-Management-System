// ============================================
// BANKING MANAGEMENT SYSTEM - JAVASCRIPT
// Frontend Functionality
// ============================================

// ============================================
// UTILITY FUNCTIONS
// ============================================

/**
 * Show alert message
 */
function showAlert(message, type = 'info') {
    const alert = document.getElementById('alert');
    alert.textContent = message;
    alert.className = `alert alert-${type} show`;
    
    setTimeout(() => {
        alert.classList.remove('show');
    }, 5000);
}

/**
 * Format currency
 */
function formatCurrency(amount) {
    return '₹' + parseFloat(amount).toFixed(2);
}

/**
 * Format date
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// ============================================
// LOGIN FORM HANDLER
// ============================================

if (document.getElementById('loginForm')) {
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../backend/auth/login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            showAlert('Login failed. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

// ============================================
// REGISTER FORM HANDLER
// ============================================

if (document.getElementById('registerForm')) {
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        if (password !== confirmPassword) {
            showAlert('Passwords do not match', 'error');
            return;
        }
        
        const formData = new FormData(this);
        
        fetch('../backend/auth/register.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                setTimeout(() => {
                    window.location.href = 'login.html';
                }, 2000);
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            showAlert('Registration failed. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

// ============================================
// DASHBOARD NAVIGATION
// ============================================

function showSection(sectionId) {
    // Hide all sections
    document.querySelectorAll('.content-section').forEach(section => {
        section.classList.remove('active');
    });
    
    // Show selected section
    document.getElementById(sectionId).classList.add('active');
    
    // Update nav links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    
    const activeLink = document.querySelector(`[data-section="${sectionId}"]`);
    if (activeLink) {
        activeLink.classList.add('active');
    }
    
    // Load section-specific data
    if (sectionId === 'accounts') {
        loadAccounts();
    } else if (sectionId === 'transactions') {
        loadAccountsForDropdown();
    } else if (sectionId === 'transfer') {
        loadAccountsForTransfer();
    } else if (sectionId === 'loans') {
        loadLoans();
    }
}

// Initialize navigation
document.querySelectorAll('.nav-link[data-section]').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const sectionId = this.getAttribute('data-section');
        showSection(sectionId);
    });
});

// ============================================
// LOAD DASHBOARD DATA
// ============================================

function loadDashboardData() {
    // Load accounts
    fetch('../backend/accounts/get_accounts.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const accounts = data.accounts;
                
                // Update stats
                document.getElementById('totalAccounts').textContent = accounts.length;
                
                let totalBalance = 0;
                accounts.forEach(account => {
                    totalBalance += parseFloat(account.balance);
                });
                document.getElementById('totalBalance').textContent = formatCurrency(totalBalance);
                
                // Load recent transactions
                if (accounts.length > 0) {
                    loadRecentTransactions(accounts[0].account_number);
                }
            }
        })
        .catch(error => console.error('Error:', error));
    
    // Load loans
    fetch('../backend/loans/get_loans.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const activeLoans = data.loans.filter(loan => 
                    loan.status === 'approved' || loan.status === 'disbursed'
                );
                document.getElementById('activeLoans').textContent = activeLoans.length;
            }
        })
        .catch(error => console.error('Error:', error));
}

function loadRecentTransactions(accountNumber) {
    fetch(`../backend/transactions/get_transactions.php?account_number=${accountNumber}&limit=5`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('recentTransactions').textContent = data.transactions.length;
            }
        })
        .catch(error => console.error('Error:', error));
}

// ============================================
// LOAD ACCOUNTS
// ============================================

function loadAccounts() {
    fetch('../backend/accounts/get_accounts.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayAccounts(data.accounts);
            }
        })
        .catch(error => {
            showAlert('Failed to load accounts', 'error');
            console.error('Error:', error);
        });
}

function displayAccounts(accounts) {
    const container = document.getElementById('accountsList');
    
    if (accounts.length === 0) {
        container.innerHTML = '<p>No accounts found. Create your first account!</p>';
        return;
    }
    
    container.innerHTML = accounts.map(account => `
        <div class="account-card">
            <h3>${account.account_name}</h3>
            <div class="account-number">${account.account_number}</div>
            <div class="account-type">${account.account_type.charAt(0).toUpperCase() + account.account_type.slice(1)} Account</div>
            <div class="balance">${formatCurrency(account.balance)}</div>
            <div class="status ${account.status}">${account.status.charAt(0).toUpperCase() + account.status.slice(1)}</div>
        </div>
    `).join('');
}

// ============================================
// LOAD ACCOUNTS FOR DROPDOWN
// ============================================

function loadAccountsForDropdown() {
    fetch('../backend/accounts/get_accounts.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('transactionAccount');
                select.innerHTML = '<option value="">Select Account</option>';
                
                data.accounts.forEach(account => {
                    select.innerHTML += `<option value="${account.account_number}">${account.account_number} - ${account.account_name}</option>`;
                });
            }
        })
        .catch(error => console.error('Error:', error));
}

function loadAccountsForTransfer() {
    fetch('../backend/accounts/get_accounts.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('fromAccount');
                select.innerHTML = '<option value="">Select Account</option>';
                
                data.accounts.forEach(account => {
                    select.innerHTML += `<option value="${account.account_number}">${account.account_number} - ${account.account_name} (${formatCurrency(account.balance)})</option>`;
                });
            }
        })
        .catch(error => console.error('Error:', error));
}

// ============================================
// LOAD TRANSACTIONS
// ============================================

document.getElementById('transactionAccount')?.addEventListener('change', function() {
    const accountNumber = this.value;
    if (accountNumber) {
        loadTransactions(accountNumber);
    }
});

function loadTransactions(accountNumber) {
    fetch(`../backend/transactions/get_transactions.php?account_number=${accountNumber}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayTransactions(data.transactions);
            }
        })
        .catch(error => {
            showAlert('Failed to load transactions', 'error');
            console.error('Error:', error);
        });
}

function displayTransactions(transactions) {
    const container = document.getElementById('transactionsList');
    
    if (transactions.length === 0) {
        container.innerHTML = '<p>No transactions found.</p>';
        return;
    }
    
    container.innerHTML = `
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Balance After</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                ${transactions.map(t => `
                    <tr>
                        <td>${formatDate(t.transaction_date)}</td>
                        <td><span class="transaction-type ${t.transaction_type}">${t.transaction_type.charAt(0).toUpperCase() + t.transaction_type.slice(1)}</span></td>
                        <td>${formatCurrency(t.amount)}</td>
                        <td>${formatCurrency(t.balance_after)}</td>
                        <td>${t.description || '-'}</td>
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;
}

// ============================================
// TRANSFER FORM HANDLER
// ============================================

if (document.getElementById('transferForm')) {
    document.getElementById('transferForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../backend/transactions/transfer.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                this.reset();
                loadAccountsForTransfer();
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            showAlert('Transfer failed. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

// ============================================
// LOAD LOANS
// ============================================

function loadLoans() {
    fetch('../backend/loans/get_loans.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayLoans(data.loans);
            }
        })
        .catch(error => {
            showAlert('Failed to load loans', 'error');
            console.error('Error:', error);
        });
}

function displayLoans(loans) {
    const container = document.getElementById('loansList');
    
    if (loans.length === 0) {
        container.innerHTML = '<p>No loan applications found. Apply for your first loan!</p>';
        return;
    }
    
    container.innerHTML = loans.map(loan => `
        <div class="loan-card">
            <h3>${loan.loan_type.charAt(0).toUpperCase() + loan.loan_type.slice(1)} Loan</h3>
            <div class="loan-type">Account: ${loan.account_number}</div>
            <div class="loan-amount">${formatCurrency(loan.loan_amount)}</div>
            <div class="loan-details">
                <div><span>Interest Rate:</span> <strong>${loan.interest_rate}%</strong></div>
                <div><span>Tenure:</span> <strong>${loan.tenure_months} months</strong></div>
                <div><span>EMI:</span> <strong>${formatCurrency(loan.emi_amount)}</strong></div>
                <div><span>Paid:</span> <strong>${formatCurrency(loan.amount_paid)}</strong></div>
                <div><span>Remaining:</span> <strong>${formatCurrency(loan.remaining_amount)}</strong></div>
            </div>
            <div class="status ${loan.status}">${loan.status.charAt(0).toUpperCase() + loan.status.slice(1)}</div>
        </div>
    `).join('');
}

// ============================================
// CREATE ACCOUNT MODAL
// ============================================

function showCreateAccountModal() {
    document.getElementById('createAccountModal').classList.add('show');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
}

if (document.getElementById('createAccountForm')) {
    document.getElementById('createAccountForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../backend/accounts/create_account.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                this.reset();
                closeModal('createAccountModal');
                loadAccounts();
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            showAlert('Failed to create account. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

// ============================================
// APPLY LOAN MODAL
// ============================================

function showApplyLoanModal() {
    // Load accounts for dropdown
    fetch('../backend/accounts/get_accounts.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('loanAccount');
                select.innerHTML = '<option value="">Select Account</option>';
                
                data.accounts.forEach(account => {
                    select.innerHTML += `<option value="${account.account_number}">${account.account_number} - ${account.account_name}</option>`;
                });
            }
        })
        .catch(error => console.error('Error:', error));
    
    document.getElementById('applyLoanModal').classList.add('show');
}

if (document.getElementById('applyLoanForm')) {
    document.getElementById('applyLoanForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../backend/loans/apply_loan.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                this.reset();
                closeModal('applyLoanModal');
                loadLoans();
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            showAlert('Failed to apply for loan. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

// ============================================
// EMI CALCULATOR
// ============================================

if (document.getElementById('emiForm')) {
    document.getElementById('emiForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../backend/loans/calculate_emi.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const resultDiv = document.getElementById('emiResult');
                resultDiv.innerHTML = `
                    <h3>EMI Calculation Result</h3>
                    <div class="emi-value">${formatCurrency(data.emi)} / month</div>
                    <div class="emi-details">
                        <div><span>Total Amount:</span> <strong>${formatCurrency(data.total_amount)}</strong></div>
                        <div><span>Total Interest:</span> <strong>${formatCurrency(data.total_interest)}</strong></div>
                    </div>
                `;
                resultDiv.classList.add('show');
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            showAlert('EMI calculation failed. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

// ============================================
// INITIALIZE DASHBOARD
// ============================================

if (document.querySelector('.dashboard-container')) {
    // Set user name
    const userName = document.getElementById('userName');
    if (userName && sessionStorage.getItem('full_name')) {
        userName.textContent = 'Welcome, ' + sessionStorage.getItem('full_name');
    }
    
    // Load dashboard data
    loadDashboardData();
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('show');
    }
};
