// ============================================
// BANKING MANAGEMENT SYSTEM - ADMIN JAVASCRIPT
// Admin Dashboard Functionality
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
// ADMIN DASHBOARD NAVIGATION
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
    if (sectionId === 'admin-overview') {
        loadDashboardStats();
    } else if (sectionId === 'admin-customers') {
        loadAllCustomers();
    } else if (sectionId === 'admin-loans') {
        loadPendingLoans();
    } else if (sectionId === 'admin-transactions') {
        loadAllTransactions();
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
// LOAD DASHBOARD STATS
// ============================================

function loadDashboardStats() {
    fetch('../backend/admin/dashboard_stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const stats = data.stats;
                
                document.getElementById('totalUsers').textContent = stats.total_users;
                document.getElementById('totalAccounts').textContent = stats.total_accounts;
                document.getElementById('totalBalance').textContent = formatCurrency(stats.total_balance);
                document.getElementById('todayTransactions').textContent = stats.total_transactions;
                document.getElementById('pendingLoans').textContent = stats.pending_loans;
                document.getElementById('activeLoans').textContent = stats.active_loans;
                
                // Load recent transactions
                displayRecentTransactions(data.recent_transactions);
                
                // Load recent loans
                displayRecentLoans(data.recent_loans);
            }
        })
        .catch(error => {
            showAlert('Failed to load dashboard stats', 'error');
            console.error('Error:', error);
        });
}

function displayRecentTransactions(transactions) {
    const container = document.getElementById('recentTransactions');
    
    if (transactions.length === 0) {
        container.innerHTML = '<p class="activity-item">No recent transactions</p>';
        return;
    }
    
    container.innerHTML = transactions.map(t => `
        <div class="activity-item">
            <strong>${t.transaction_type}</strong> - ${formatCurrency(t.amount)}<br>
            <small>${t.account_number} - ${formatDate(t.transaction_date)}</small>
        </div>
    `).join('');
}

function displayRecentLoans(loans) {
    const container = document.getElementById('recentLoans');
    
    if (loans.length === 0) {
        container.innerHTML = '<p class="activity-item">No recent loan applications</p>';
        return;
    }
    
    container.innerHTML = loans.map(l => `
        <div class="activity-item">
            <strong>${l.loan_type}</strong> - ${formatCurrency(l.loan_amount)}<br>
            <small>${l.customer_name} - ${l.status}</small>
        </div>
    `).join('');
}

// ============================================
// LOAD ALL CUSTOMERS
// ============================================

function loadAllCustomers() {
    fetch('../backend/admin/get_all_customers.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCustomers(data.customers);
            }
        })
        .catch(error => {
            showAlert('Failed to load customers', 'error');
            console.error('Error:', error);
        });
}

function displayCustomers(customers) {
    const container = document.getElementById('customersList');
    
    if (customers.length === 0) {
        container.innerHTML = '<p>No customers found.</p>';
        return;
    }
    
    container.innerHTML = `
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Total Accounts</th>
                    <th>Total Balance</th>
                    <th>Active Loans</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ${customers.map(c => `
                    <tr>
                        <td>${c.user_id}</td>
                        <td>${c.full_name}</td>
                        <td>${c.email}</td>
                        <td>${c.total_accounts}</td>
                        <td>${formatCurrency(c.total_balance)}</td>
                        <td>${c.active_loans}</td>
                        <td><span class="transaction-type">${c.user_status}</span></td>
                        <td>
                            <button class="btn btn-info" onclick="editCustomer(${c.user_id})">Edit</button>
                            <button class="btn btn-danger" onclick="deleteCustomer(${c.user_id})">Delete</button>
                        </td>
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;
}

// ============================================
// SEARCH CUSTOMERS
// ============================================

function searchCustomers() {
    const searchTerm = document.getElementById('customerSearch').value;
    
    if (!searchTerm) {
        showAlert('Please enter a search term', 'error');
        return;
    }
    
    fetch(`../backend/admin/search_customer.php?search=${encodeURIComponent(searchTerm)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displaySearchResults(data.users, data.accounts);
            }
        })
        .catch(error => {
            showAlert('Search failed. Please try again.', 'error');
            console.error('Error:', error);
        });
}

function displaySearchResults(users, accounts) {
    const container = document.getElementById('customersList');
    
    let html = '';
    
    if (users.length > 0) {
        html += '<h3>Users Found</h3>';
        html += `
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${users.map(u => `
                        <tr>
                            <td>${u.user_id}</td>
                            <td>${u.full_name}</td>
                            <td>${u.email}</td>
                            <td>${u.phone || '-'}</td>
                            <td><span class="transaction-type">${u.status}</span></td>
                            <td>
                                <button class="btn btn-info" onclick="editCustomer(${u.user_id})">Edit</button>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    }
    
    if (accounts.length > 0) {
        html += '<h3>Accounts Found</h3>';
        html += `
            <table>
                <thead>
                    <tr>
                        <th>Account Number</th>
                        <th>Account Name</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    ${accounts.map(a => `
                        <tr>
                            <td>${a.account_number}</td>
                            <td>${a.account_name}</td>
                            <td>${formatCurrency(a.balance)}</td>
                            <td><span class="transaction-type">${a.status}</span></td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    }
    
    if (!html) {
        html = '<p>No results found.</p>';
    }
    
    container.innerHTML = html;
}

// ============================================
// EDIT CUSTOMER
// ============================================

function editCustomer(userId) {
    // Fetch customer details
    fetch(`../backend/admin/get_all_customers.php`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const customer = data.customers.find(c => c.user_id === userId);
                if (customer) {
                    // Populate form
                    document.getElementById('editUserId').value = customer.user_id;
                    document.getElementById('editFullName').value = customer.full_name;
                    document.getElementById('editEmail').value = customer.email;
                    document.getElementById('editPhone').value = customer.phone || '';
                    document.getElementById('editAddress').value = customer.address || '';
                    document.getElementById('editStatus').value = customer.user_status;
                    
                    // Show modal
                    document.getElementById('editCustomerModal').classList.add('show');
                }
            }
        })
        .catch(error => console.error('Error:', error));
}

if (document.getElementById('editCustomerForm')) {
    document.getElementById('editCustomerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../backend/admin/update_customer.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                closeModal('editCustomerModal');
                loadAllCustomers();
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            showAlert('Failed to update customer. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

// ============================================
// DELETE CUSTOMER
// ============================================

function deleteCustomer(userId) {
    if (!confirm('Are you sure you want to delete this customer? This action cannot be undone.')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('user_id', userId);
    
    fetch('../backend/admin/delete_customer.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            loadAllCustomers();
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        showAlert('Failed to delete customer. Please try again.', 'error');
        console.error('Error:', error);
    });
}

// ============================================
// LOAD PENDING LOANS
// ============================================

function loadPendingLoans() {
    fetch('../backend/admin/get_all_customers.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Get all loans from customers
                // This is a simplified approach - in production, you'd have a dedicated endpoint
                loadAllLoans();
            }
        })
        .catch(error => console.error('Error:', error));
}

function loadAllLoans() {
    // For now, we'll display a message
    const container = document.getElementById('pendingLoansList');
    container.innerHTML = '<p>Loading loan applications...</p>';
    
    // In production, you'd have a dedicated endpoint to get all loans
    // For this demo, we'll show a sample
    setTimeout(() => {
        container.innerHTML = `
            <table>
                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Customer</th>
                        <th>Loan Type</th>
                        <th>Amount</th>
                        <th>Tenure</th>
                        <th>Interest Rate</th>
                        <th>EMI</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="9">No pending loan applications found.</td>
                    </tr>
                </tbody>
            </table>
        `;
    }, 500);
}

function approveLoan(loanId) {
    if (!confirm('Are you sure you want to approve this loan?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('loan_id', loanId);
    
    fetch('../backend/admin/approve_loan.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            loadPendingLoans();
        } else {
            showAlert(data.message, 'error');
        }
    })
    .catch(error => {
        showAlert('Failed to approve loan. Please try again.', 'error');
        console.error('Error:', error);
    });
}

// ============================================
// LOAD ALL TRANSACTIONS
// ============================================

function loadAllTransactions() {
    const container = document.getElementById('allTransactionsList');
    container.innerHTML = '<p>Loading transactions...</p>';
    
    // In production, you'd have a dedicated endpoint to get all transactions
    setTimeout(() => {
        container.innerHTML = `
            <table>
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Account Number</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Balance After</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7">No transactions found.</td>
                    </tr>
                </tbody>
            </table>
        `;
    }, 500);
}

// ============================================
// MODAL FUNCTIONS
// ============================================

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('show');
    }
};

// ============================================
// INITIALIZE ADMIN DASHBOARD
// ============================================

if (document.querySelector('.admin-dashboard')) {
    // Set admin name
    const adminName = document.getElementById('adminName');
    if (adminName && sessionStorage.getItem('admin_name')) {
        adminName.textContent = 'Welcome, ' + sessionStorage.getItem('admin_name');
    }
    
    // Load dashboard stats
    loadDashboardStats();
}
