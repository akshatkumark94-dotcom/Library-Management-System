<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurora | Library Management System</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Remi Icons for Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar / Navigation -->
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">
                    <i class="ri-book-open-fill"></i>
                </div>
                <h2>Aurora</h2>
            </div>
            
            <nav class="nav-menu">
                <a href="#" class="nav-item active">
                    <i class="ri-dashboard-line"></i> Dashboard
                </a>
                <a href="#" class="nav-item">
                    <i class="ri-book-mark-line"></i> Books
                </a>
                <a href="#" class="nav-item">
                    <i class="ri-user-line"></i> Members
                </a>
                <a href="#" class="nav-item">
                    <i class="ri-settings-4-line"></i> Settings
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="avatar">Admin</div>
                    <div class="user-info">
                        <span class="user-name">Librarian</span>
                        <span class="user-role">System Admin</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <div class="search-bar">
                    <i class="ri-search-line"></i>
                    <input type="text" placeholder="Search books, authors, ISBN...">
                </div>
                <div class="topbar-actions">
                    <button class="icon-btn"><i class="ri-notification-3-line"></i></button>
                    <button class="btn btn-primary" id="openAddBookModal">
                        <i class="ri-add-line"></i> Add Book
                    </button>
                </div>
            </header>

            <div class="dashboard-content">
                <!-- Stats Row -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon b-blue">
                            <i class="ri-book-2-line"></i>
                        </div>
                        <div class="stat-details">
                            <span class="stat-title">Total Books</span>
                            <h3 class="stat-value" id="totalBooks">0</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon b-green">
                            <i class="ri-check-double-line"></i>
                        </div>
                        <div class="stat-details">
                            <span class="stat-title">Available</span>
                            <h3 class="stat-value" id="availableBooks">0</h3>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon b-purple">
                            <i class="ri-share-forward-box-line"></i>
                        </div>
                        <div class="stat-details">
                            <span class="stat-title">Issued</span>
                            <h3 class="stat-value" id="issuedBooks">0</h3>
                        </div>
                    </div>
                </div>

                <!-- Books Table -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Library Collection</h3>
                        <div class="header-actions">
                            <select class="filter-select">
                                <option value="all">All Books</option>
                                <option value="available">Available</option>
                                <option value="issued">Issued</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="books-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Book Details</th>
                                    <th>ISBN</th>
                                    <th>Added On</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="booksTableBody">
                                <!-- Books will be dynamically injected here -->
                                <tr>
                                    <td colspan="6" class="loading-cell">
                                        <div class="spinner"></div> Loading books...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Book Modal Overlay -->
    <div class="modal-overlay" id="addBookModal">
        <div class="modal">
            <div class="modal-header">
                <h3>Add New Book</h3>
                <button class="close-btn" id="closeAddBookModal"><i class="ri-close-line"></i></button>
            </div>
            <div class="modal-body">
                <form id="addBookForm">
                    <div class="form-group">
                        <label for="bookTitle">Book Title</label>
                        <input type="text" id="bookTitle" required placeholder="Enter book title">
                    </div>
                    <div class="form-group">
                        <label for="bookAuthor">Author Name</label>
                        <input type="text" id="bookAuthor" required placeholder="Enter author name">
                    </div>
                    <div class="form-group">
                        <label for="bookIsbn">ISBN (Optional)</label>
                        <input type="text" id="bookIsbn" placeholder="Enter ISBN number">
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="cancelAddBook">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveBookBtn">Save Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Custom App JS -->
    <script src="assets/js/app.js"></script>
</body>
</html>
