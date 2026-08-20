<?php
session_start();
// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NUSS</title>
    <link rel="stylesheet" href="../darkmode/theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            overflow-x: hidden;
        }

        body.dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }

        .admin-container {
            display: flex;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            height: 100vh;
            position: fixed;
            padding: 20px 0;
            box-shadow: 3px 0 10px rgba(0,0,0,0.1);
            z-index: 100;
        }

        body.dark-mode .sidebar {
            background: #1e2a38;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid #34495e;
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s;
            gap: 10px;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #34495e;
            color: white;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        body.dark-mode .top-bar {
            border-bottom: 1px solid #333;
        }

        .top-bar h1 {
            font-size: 1.8em;
            color: #2c3e50;
        }

        body.dark-mode .top-bar h1 {
            color: #e0e0e0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        body.dark-mode .stat-card {
            background: #1e1e1e;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-users { background: #3498db; color: white; }
        .stat-services { background: #2ecc71; color: white; }
        .stat-applications { background: #f39c12; color: white; }
        .stat-revenue { background: #9b59b6; color: white; }

        .stat-info h3 {
            font-size: 1.5em;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #7f8c8d;
        }

        body.dark-mode .stat-info p {
            color: #aaa;
        }

        .section-title {
            margin: 30px 0 20px;
            color: #2c3e50;
            font-size: 1.4em;
        }

        body.dark-mode .section-title {
            color: #e0e0e0;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        body.dark-mode .tabs {
            border-bottom: 1px solid #333;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px 5px 0 0;
            background: #ecf0f1;
        }

        body.dark-mode .tab {
            background: #2d2d2d;
        }

        .tab.active {
            background: #3498db;
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        body.dark-mode th, body.dark-mode td {
            border-bottom: 1px solid #333;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        body.dark-mode th {
            background-color: #2d2d2d;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        body.dark-mode tr:hover {
            background-color: #2d2d2d;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit { background: #3498db; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-view { background: #2ecc71; color: white; }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 5px;
        }

        .pagination a {
            padding: 8px 12px;
            text-decoration: none;
            border: 1px solid #ddd;
            color: #3498db;
        }

        body.dark-mode .pagination a {
            border: 1px solid #444;
            color: #3498db;
        }

        .pagination a.active {
            background: #3498db;
            color: white;
        }

        .search-box {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        body.dark-mode .search-box input {
            background: #2d2d2d;
            border: 1px solid #444;
            color: #e0e0e0;
        }

        .search-box button {
            padding: 10px 15px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        body.dark-mode .modal-content {
            background-color: #1e1e1e;
            color: #e0e0e0;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        body.dark-mode .form-group input, body.dark-mode .form-group textarea, body.dark-mode .form-group select {
            background: #2d2d2d;
            border: 1px solid #444;
            color: #e0e0e0;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-lock"></i> Admin Panel</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="#" class="active" onclick="showSection('dashboard')"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#" onclick="showSection('users')"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="#" onclick="showSection('services')"><i class="fas fa-list"></i> Manage Services</a></li>
                <li><a href="#" onclick="showSection('applications')"><i class="fas fa-file-alt"></i> Applications</a></li>
                <li><a href="#" onclick="showSection('offices')"><i class="fas fa-building"></i> Offices</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Admin</span>
                    <button class="logout-btn" onclick="logout()">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon stat-users">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="user-count">0</h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-services">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="service-count">0</h3>
                        <p>Services</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-applications">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="application-count">0</h3>
                        <p>Applications</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-revenue">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="office-count">0</h3>
                        <p>Offices</p>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div id="dashboard-content">
                <h2 class="section-title">Recent Activity</h2>
                <div id="recent-activity">
                    <p>Loading recent activity...</p>
                </div>
            </div>

            <!-- Users Management -->
            <div id="users-content" style="display:none;">
                <h2 class="section-title">Manage Users</h2>
                <div class="search-box">
                    <input type="text" id="user-search" placeholder="Search users...">
                    <button onclick="searchUsers()"><i class="fas fa-search"></i> Search</button>
                </div>
                <div class="table-responsive">
                    <table id="users-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Users will be loaded here -->
                        </tbody>
                    </table>
                </div>
                <div class="pagination" id="users-pagination">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>

            <!-- Services Management -->
            <div id="services-content" style="display:none;">
                <h2 class="section-title">Manage Services</h2>
                <div class="search-box">
                    <input type="text" id="service-search" placeholder="Search services...">
                    <button onclick="searchServices()"><i class="fas fa-search"></i> Search</button>
                </div>
                <button class="btn btn-edit" onclick="openAddServiceModal()" style="margin-bottom: 20px;">
                    <i class="fas fa-plus"></i> Add Service
                </button>
                <div class="table-responsive">
                    <table id="services-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Services will be loaded here -->
                        </tbody>
                    </table>
                </div>
                <div class="pagination" id="services-pagination">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>

            <!-- Applications Management -->
            <div id="applications-content" style="display:none;">
                <h2 class="section-title">Service Applications</h2>
                <div class="search-box">
                    <input type="text" id="application-search" placeholder="Search applications...">
                    <button onclick="searchApplications()"><i class="fas fa-search"></i> Search</button>
                </div>
                <div class="table-responsive">
                    <table id="applications-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Applications will be loaded here -->
                        </tbody>
                    </table>
                </div>
                <div class="pagination" id="applications-pagination">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>

            <!-- Offices Management -->
            <div id="offices-content" style="display:none;">
                <h2 class="section-title">Government Offices</h2>
                <div class="search-box">
                    <input type="text" id="office-search" placeholder="Search offices...">
                    <button onclick="searchOffices()"><i class="fas fa-search"></i> Search</button>
                </div>
                <button class="btn btn-edit" onclick="openAddOfficeModal()" style="margin-bottom: 20px;">
                    <i class="fas fa-plus"></i> Add Office
                </button>
                <div class="table-responsive">
                    <table id="offices-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Offices will be loaded here -->
                        </tbody>
                    </table>
                </div>
                <div class="pagination" id="offices-pagination">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editUserModal')">&times;</span>
            <h2>Edit User</h2>
            <form id="editUserForm">
                <input type="hidden" id="edit-user-id">
                <div class="form-group">
                    <label for="edit-username">Name</label>
                    <input type="text" id="edit-username" required>
                </div>
                <div class="form-group">
                    <label for="edit-email">Email</label>
                    <input type="email" id="edit-email" required>
                </div>
                <div class="form-group">
                    <label for="edit-phone">Phone</label>
                    <input type="tel" id="edit-phone" required>
                </div>
                <div class="form-group">
                    <label for="edit-is-admin">
                        <input type="checkbox" id="edit-is-admin"> Admin User
                    </label>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-delete" onclick="closeModal('editUserModal')">Cancel</button>
                    <button type="submit" class="btn btn-edit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add/Edit Service Modal -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('serviceModal')">&times;</span>
            <h2 id="serviceModalTitle">Add Service</h2>
            <form id="serviceForm">
                <input type="hidden" id="edit-service-id">
                <div class="form-group">
                    <label for="service-name">Service Name</label>
                    <input type="text" id="service-name" required>
                </div>
                <div class="form-group">
                    <label for="service-description">Description</label>
                    <textarea id="service-description" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="service-category">Category</label>
                    <select id="service-category" required>
                        <option value="">Select Category</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="service-requirements">Requirements</label>
                    <textarea id="service-requirements" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="service-process">Process</label>
                    <textarea id="service-process" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="service-documents">Documents Needed</label>
                    <textarea id="service-documents" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="service-fees">Fees</label>
                    <input type="text" id="service-fees">
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-delete" onclick="closeModal('serviceModal')">Cancel</button>
                    <button type="submit" class="btn btn-edit">Save Service</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add/Edit Office Modal -->
    <div id="officeModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('officeModal')">&times;</span>
            <h2 id="officeModalTitle">Add Office</h2>
            <form id="officeForm">
                <input type="hidden" id="edit-office-id">
                <div class="form-group">
                    <label for="office-name">Office Name</label>
                    <input type="text" id="office-name" required>
                </div>
                <div class="form-group">
                    <label for="office-category">Category</label>
                    <select id="office-category" required>
                        <option value="">Select Category</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="office-address">Address</label>
                    <textarea id="office-address" rows="2" required></textarea>
                </div>
                <div class="form-group">
                    <label for="office-phone">Phone</label>
                    <input type="tel" id="office-phone">
                </div>
                <div class="form-group">
                    <label for="office-email">Email</label>
                    <input type="email" id="office-email">
                </div>
                <div class="form-group">
                    <label for="office-hours">Working Hours</label>
                    <input type="text" id="office-hours">
                </div>
                <div class="form-group">
                    <label for="office-services">Services Offered</label>
                    <textarea id="office-services" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="office-lat">Latitude</label>
                    <input type="text" id="office-lat">
                </div>
                <div class="form-group">
                    <label for="office-lng">Longitude</label>
                    <input type="text" id="office-lng">
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-delete" onclick="closeModal('officeModal')">Cancel</button>
                    <button type="submit" class="btn btn-edit">Save Office</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Initialize the dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            loadRecentActivity();
            loadCategories();
            loadUsers();
        });

        // Show selected section
        function showSection(section) {
            // Hide all sections
            document.querySelectorAll('[id$="-content"]').forEach(el => {
                el.style.display = 'none';
            });
            
            // Remove active class from all menu items
            document.querySelectorAll('.sidebar-menu a').forEach(el => {
                el.classList.remove('active');
            });
            
            // Show selected section and highlight menu item
            document.getElementById(section + '-content').style.display = 'block';
            event.target.classList.add('active');
            
            // Load data based on section
            switch(section) {
                case 'users':
                    loadUsers();
                    break;
                case 'services':
                    loadServices();
                    break;
                case 'applications':
                    loadApplications();
                    break;
                case 'offices':
                    loadOffices();
                    break;
            }
        }

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                fetch('../api/admin_logout.php', {
                    method: 'POST'
                }).then(response => {
                    window.location.href = 'login.php';
                });
            }
        }

        // Load stats
        function loadStats() {
            fetch('../api/stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('user-count').textContent = data.stats.users;
                    document.getElementById('service-count').textContent = data.stats.services;
                    document.getElementById('application-count').textContent = data.stats.applications;
                    document.getElementById('office-count').textContent = data.stats.offices;
                }
            })
            .catch(error => console.error('Error loading stats:', error));
        }

        // Load recent activity
        function loadRecentActivity() {
            // For now, just show a placeholder
            document.getElementById('recent-activity').innerHTML = `
                <p>Welcome to the admin dashboard! Use the sidebar to navigate between different management sections.</p>
                <p>From here you can manage users, services, applications, and government offices.</p>
            `;
        }

        // Load categories for dropdowns
        function loadCategories() {
            fetch('../api/categories.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const serviceCategorySelect = document.getElementById('service-category');
                    const officeCategorySelect = document.getElementById('office-category');
                    
                    // Clear existing options except the first one
                    serviceCategorySelect.innerHTML = '<option value="">Select Category</option>';
                    officeCategorySelect.innerHTML = '<option value="">Select Category</option>';
                    
                    data.categories.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = category.name;
                        
                        serviceCategorySelect.appendChild(option.cloneNode(true));
                        officeCategorySelect.appendChild(option);
                    });
                }
            })
            .catch(error => console.error('Error loading categories:', error));
        }

        // Load users
        function loadUsers(page = 1) {
            const searchTerm = document.getElementById('user-search').value;
            let url = `../api/users.php?page=${page}`;
            if (searchTerm) {
                url += `&search=${encodeURIComponent(searchTerm)}`;
            }
            
            fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const tbody = document.querySelector('#users-table tbody');
                    tbody.innerHTML = '';
                    
                    data.data.forEach(user => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${user.id}</td>
                            <td>${user.username}</td>
                            <td>${user.email}</td>
                            <td>${user.phone}</td>
                            <td>${new Date(user.created_at).toLocaleDateString()}</td>
                            <td class="actions">
                                <button class="btn btn-edit" onclick="editUser(${user.id})"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-delete" onclick="deleteUser(${user.id})"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                    
                    // Update pagination
                    updatePagination(data.pagination, 'users');
                }
            })
            .catch(error => console.error('Error loading users:', error));
        }

        // Search users
        function searchUsers() {
            const searchTerm = document.getElementById('user-search').value;
            // In a real implementation, you would send this to the API
            // For now, just reload users
            loadUsers();
        }

        // Edit user
        function editUser(userId) {
            fetch(`../api/users.php/${userId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const user = data.data;
                    document.getElementById('edit-user-id').value = user.id;
                    document.getElementById('edit-username').value = user.username;
                    document.getElementById('edit-email').value = user.email;
                    document.getElementById('edit-phone').value = user.phone;
                    document.getElementById('edit-is-admin').checked = user.is_admin == 1;
                    
                    document.getElementById('editUserModal').style.display = 'block';
                }
            })
            .catch(error => console.error('Error fetching user:', error));
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Submit edit user form
        document.getElementById('editUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userId = document.getElementById('edit-user-id').value;
            const userData = {
                username: document.getElementById('edit-username').value,
                email: document.getElementById('edit-email').value,
                phone: document.getElementById('edit-phone').value,
                is_admin: document.getElementById('edit-is-admin').checked ? 1 : 0
            };
            
            fetch(`../api/users.php/${userId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(userData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('editUserModal');
                    loadUsers();
                    alert('User updated successfully!');
                } else {
                    alert('Error updating user: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error updating user:', error);
                alert('Error updating user');
            });
        });

        // Delete user
        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                fetch(`../api/users.php/${userId}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadUsers();
                        alert('User deleted successfully!');
                    } else {
                        alert('Error deleting user: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error deleting user:', error);
                    alert('Error deleting user');
                });
            }
        }

        // Load services
        function loadServices(page = 1) {
            const searchTerm = document.getElementById('service-search').value;
            let url = `../api/services.php?page=${page}`;
            if (searchTerm) {
                url += `&search=${encodeURIComponent(searchTerm)}`;
            }
            
            fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const tbody = document.querySelector('#services-table tbody');
                    tbody.innerHTML = '';
                    
                    data.data.forEach(service => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${service.id}</td>
                            <td>${service.name}</td>
                            <td>${service.category_name || 'N/A'}</td>
                            <td>${new Date(service.created_at).toLocaleDateString()}</td>
                            <td class="actions">
                                <button class="btn btn-edit" onclick="editService(${service.id})"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-delete" onclick="deleteService(${service.id})"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                    
                    // Update pagination
                    updatePagination(data.pagination, 'services');
                }
            })
            .catch(error => console.error('Error loading services:', error));
        }

        // Search services
        function searchServices() {
            const searchTerm = document.getElementById('service-search').value;
            // In a real implementation, you would send this to the API
            // For now, just reload services
            loadServices();
        }

        // Open add service modal
        function openAddServiceModal() {
            document.getElementById('serviceModalTitle').textContent = 'Add Service';
            document.getElementById('edit-service-id').value = '';
            document.getElementById('service-name').value = '';
            document.getElementById('service-description').value = '';
            document.getElementById('service-requirements').value = '';
            document.getElementById('service-process').value = '';
            document.getElementById('service-documents').value = '';
            document.getElementById('service-fees').value = '';
            document.getElementById('serviceModal').style.display = 'block';
        }

        // Edit service
        function editService(serviceId) {
            fetch(`../api/services.php/${serviceId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const service = data.data;
                    document.getElementById('serviceModalTitle').textContent = 'Edit Service';
                    document.getElementById('edit-service-id').value = service.id;
                    document.getElementById('service-name').value = service.name;
                    document.getElementById('service-description').value = service.description;
                    document.getElementById('service-category').value = service.category_id;
                    document.getElementById('service-requirements').value = service.requirements || '';
                    document.getElementById('service-process').value = service.process || '';
                    document.getElementById('service-documents').value = service.documents_needed || '';
                    document.getElementById('service-fees').value = service.fees || '';
                    
                    document.getElementById('serviceModal').style.display = 'block';
                }
            })
            .catch(error => console.error('Error fetching service:', error));
        }

        // Submit service form
        document.getElementById('serviceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const serviceId = document.getElementById('edit-service-id').value;
            const serviceData = {
                name: document.getElementById('service-name').value,
                description: document.getElementById('service-description').value,
                category_id: document.getElementById('service-category').value,
                requirements: document.getElementById('service-requirements').value,
                process: document.getElementById('service-process').value,
                documents_needed: document.getElementById('service-documents').value,
                fees: document.getElementById('service-fees').value
            };
            
            const method = serviceId ? 'PUT' : 'POST';
            const url = serviceId ? `../api/services.php/${serviceId}` : '../api/services.php';
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(serviceData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal('serviceModal');
                    loadServices();
                    alert('Service saved successfully!');
                } else {
                    alert('Error saving service: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error saving service:', error);
                alert('Error saving service');
            });
        });

        // Delete service
        function deleteService(serviceId) {
            if (confirm('Are you sure you want to delete this service?')) {
                fetch(`../api/services.php/${serviceId}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadServices();
                        alert('Service deleted successfully!');
                    } else {
                        alert('Error deleting service: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error deleting service:', error);
                    alert('Error deleting service');
                });
            }
        }

        // Load applications
        function loadApplications(page = 1) {
            const searchTerm = document.getElementById('application-search').value;
            let url = `../api/applications.php?page=${page}`;
            if (searchTerm) {
                url += `&search=${encodeURIComponent(searchTerm)}`;
            }
            
            fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const tbody = document.querySelector('#applications-table tbody');
                    tbody.innerHTML = '';
                    
                    data.data.forEach(app => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${app.id}</td>
                            <td>${app.user_name || app.user_id}</td>
                            <td>${app.service_name || app.service_id}</td>
                            <td><span class="status-badge ${app.status}">${app.status}</span></td>
                            <td>${new Date(app.submitted_at).toLocaleDateString()}</td>
                            <td class="actions">
                                <button class="btn btn-view" onclick="viewApplication(${app.id})"><i class="fas fa-eye"></i> View</button>
                                <button class="btn btn-edit" onclick="updateApplicationStatus(${app.id})"><i class="fas fa-edit"></i> Update</button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                    
                    // Update pagination
                    updatePagination(data.pagination, 'applications');
                }
            })
            .catch(error => console.error('Error loading applications:', error));
        }

        // Load offices
        function loadOffices(page = 1) {
            const searchTerm = document.getElementById('office-search').value;
            let url = `../api/offices.php?page=${page}`;
            if (searchTerm) {
                url += `&search=${encodeURIComponent(searchTerm)}`;
            }
            
            fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const tbody = document.querySelector('#offices-table tbody');
                    tbody.innerHTML = '';
                    
                    data.data.forEach(office => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${office.id}</td>
                            <td>${office.name}</td>
                            <td>${office.category_name || 'N/A'}</td>
                            <td>${office.address.substring(0, 30)}...</td>
                            <td class="actions">
                                <button class="btn btn-edit" onclick="editOffice(${office.id})"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-delete" onclick="deleteOffice(${office.id})"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                    
                    // Update pagination
                    updatePagination(data.pagination, 'offices');
                }
            })
            .catch(error => console.error('Error loading offices:', error));
        }

        // Open add office modal
        function openAddOfficeModal() {
            document.getElementById('officeModalTitle').textContent = 'Add Office';
            document.getElementById('edit-office-id').value = '';
            document.getElementById('office-name').value = '';
            document.getElementById('office-address').value = '';
            document.getElementById('office-phone').value = '';
            document.getElementById('office-email').value = '';
            document.getElementById('office-hours').value = '';
            document.getElementById('office-services').value = '';
            document.getElementById('office-lat').value = '';
            document.getElementById('office-lng').value = '';
            document.getElementById('officeModal').style.display = 'block';
        }

        // Edit office
        function editOffice(officeId) {
            fetch(`../api/offices.php/${officeId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const office = data.data;
                    document.getElementById('officeModalTitle').textContent = 'Edit Office';
                    document.getElementById('edit-office-id').value = office.id;
                    document.getElementById('office-name').value = office.name;
                    document.getElementById('office-category').value = office.category_id;
                    document.getElementById('office-address').value = office.address || '';
                    document.getElementById('office-phone').value = office.phone || '';
                    document.getElementById('office-email').value = office.email || '';
                    document.getElementById('office-hours').value = office.working_hours || '';
                    document.getElementById('office-services').value = office.services_offered || '';
                    document.getElementById('office-lat').value = office.location_lat || '';
                    document.getElementById('office-lng').value = office.location_lng || '';
                    
                    document.getElementById('officeModal').style.display = 'block';
                }
            })
            .catch(error => console.error('Error fetching office:', error));
        }

        // Update application status
        function updateApplicationStatus(appId) {
            const newStatus = prompt('Enter new status (pending/approved/rejected/completed):');
            if (newStatus) {
                fetch(`../api/applications.php/${appId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadApplications();
                        alert('Application status updated successfully!');
                    } else {
                        alert('Error updating application: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error updating application:', error);
                    alert('Error updating application');
                });
            }
        }

        // View application
        function viewApplication(appId) {
            alert('View application details would be shown here. Application ID: ' + appId);
        }

        // Update pagination controls
        function updatePagination(pagination, section) {
            const paginationContainer = document.getElementById(`${section}-pagination`);
            
            if (!paginationContainer || !pagination) return;
            
            paginationContainer.innerHTML = '';
            
            // Previous button
            if (pagination.current_page > 1) {
                const prevBtn = document.createElement('a');
                prevBtn.href = '#';
                prevBtn.textContent = 'Previous';
                prevBtn.onclick = (e) => {
                    e.preventDefault();
                    switch(section) {
                        case 'users': loadUsers(pagination.current_page - 1); break;
                        case 'services': loadServices(pagination.current_page - 1); break;
                        case 'applications': loadApplications(pagination.current_page - 1); break;
                        case 'offices': loadOffices(pagination.current_page - 1); break;
                    }
                };
                paginationContainer.appendChild(prevBtn);
            }
            
            // Page numbers
            for (let i = 1; i <= pagination.total_pages; i++) {
                const pageBtn = document.createElement('a');
                pageBtn.href = '#';
                pageBtn.textContent = i;
                pageBtn.className = i === pagination.current_page ? 'active' : '';
                pageBtn.onclick = (e) => {
                    e.preventDefault();
                    switch(section) {
                        case 'users': loadUsers(i); break;
                        case 'services': loadServices(i); break;
                        case 'applications': loadApplications(i); break;
                        case 'offices': loadOffices(i); break;
                    }
                };
                paginationContainer.appendChild(pageBtn);
            }
            
            // Next button
            if (pagination.current_page < pagination.total_pages) {
                const nextBtn = document.createElement('a');
                nextBtn.href = '#';
                nextBtn.textContent = 'Next';
                nextBtn.onclick = (e) => {
                    e.preventDefault();
                    switch(section) {
                        case 'users': loadUsers(pagination.current_page + 1); break;
                        case 'services': loadServices(pagination.current_page + 1); break;
                        case 'applications': loadApplications(pagination.current_page + 1); break;
                        case 'offices': loadOffices(pagination.current_page + 1); break;
                    }
                };
                paginationContainer.appendChild(nextBtn);
            }
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>