// assets/js/app.js

document.addEventListener('DOMContentLoaded', () => {
    // --- State & DOM Elements ---
    let booksData = [];

    const booksTableBody = document.getElementById('booksTableBody');
    const filterSelect = document.querySelector('.filter-select');
    
    // Stats
    const totalBooksEl = document.getElementById('totalBooks');
    const availableBooksEl = document.getElementById('availableBooks');
    const issuedBooksEl = document.getElementById('issuedBooks');

    // Modals
    const addBookModal = document.getElementById('addBookModal');
    const openAddBookModalBtn = document.getElementById('openAddBookModal');
    const closeAddBookModalBtn = document.getElementById('closeAddBookModal');
    const cancelAddBookBtn = document.getElementById('cancelAddBook');
    const addBookForm = document.getElementById('addBookForm');

    // Search
    const searchInput = document.querySelector('.search-bar input');

    // --- Core Functions ---

    // Fetch initial list of books
    const fetchBooks = async () => {
        try {
            const response = await fetch('api/books.php');
            if (!response.ok) throw new Error('Network response was not ok');
            const data = await response.json();
            
            if (data.error) {
                showToast(data.error, 'error');
                return;
            }

            booksData = data;
            renderBooks();
            updateStats();
        } catch (error) {
            console.error('Fetch error:', error);
            showToast('Failed to load books. Is the server running?', 'error');
            booksTableBody.innerHTML = `<tr><td colspan="6" style="text-align:center; color: var(--danger)">Failed to load data.</td></tr>`;
        }
    };

    // Render Books Table
    const renderBooks = () => {
        const filterVal = filterSelect.value.toLowerCase();
        const searchVal = searchInput.value.toLowerCase().trim();
        
        let filteredBooks = booksData.filter(book => {
            // Apply dropdown filter
            let matchFilter = true;
            if (filterVal === 'available' && book.status.toLowerCase() !== 'available') matchFilter = false;
            if (filterVal === 'issued' && book.status.toLowerCase() !== 'issued') matchFilter = false;
            
            // Apply search
            let matchSearch = true;
            if (searchVal) {
                matchSearch = book.title.toLowerCase().includes(searchVal) ||
                              book.author.toLowerCase().includes(searchVal) ||
                              (book.isbn && book.isbn.toLowerCase().includes(searchVal));
            }
            
            return matchFilter && matchSearch;
        });

        booksTableBody.innerHTML = '';
        
        if (booksData.length === 0) {
            booksTableBody.innerHTML = `<tr><td colspan="6" style="text-align:center; color: var(--text-muted); padding: 2rem;">No books found in the library.</td></tr>`;
            return;
        }

        if (filteredBooks.length === 0) {
            booksTableBody.innerHTML = `<tr><td colspan="6" style="text-align:center; color: var(--text-muted); padding: 2rem;">No books match your criteria.</td></tr>`;
            return;
        }

        filteredBooks.forEach(book => {
            const tr = document.createElement('tr');
            
            // Badge logic
            const isAvailable = book.status === 'Available';
            const badgeClass = isAvailable ? 'badge-available' : 'badge-issued';
            const toggleIcon = isAvailable ? 'ri-share-forward-box-line' : 'ri-arrow-go-back-line';
            const toggleTitle = isAvailable ? 'Issue Book' : 'Return Book';

            // Format date
            const date = new Date(book.created_at).toLocaleDateString('en-US', {
                year: 'numeric', month: 'short', day: 'numeric'
            });

            tr.innerHTML = `
                <td>#${book.id}</td>
                <td>
                    <div class="book-info">
                        <span class="book-title">${escapeHTML(book.title)}</span>
                        <span class="book-author">${escapeHTML(book.author)}</span>
                    </div>
                </td>
                <td>${escapeHTML(book.isbn || 'N/A')}</td>
                <td>${date}</td>
                <td><span class="badge ${badgeClass}">${book.status}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn btn-toggle" data-id="${book.id}" title="${toggleTitle}">
                            <i class="${toggleIcon}"></i>
                        </button>
                        <button class="action-btn btn-delete" data-id="${book.id}" title="Delete Book">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>
                </td>
            `;

            booksTableBody.appendChild(tr);
        });

        attachActionListeners();
    };

    // Update Dashboard Stats
    const updateStats = () => {
        const total = booksData.length;
        const available = booksData.filter(b => b.status === 'Available').length;
        const issued = total - available;

        // Simple counter animation
        animateValue(totalBooksEl, parseInt(totalBooksEl.innerText) || 0, total, 500);
        animateValue(availableBooksEl, parseInt(availableBooksEl.innerText) || 0, available, 500);
        animateValue(issuedBooksEl, parseInt(issuedBooksEl.innerText) || 0, issued, 500);
    };

    // --- Action Handlers --- 

    const attachActionListeners = () => {
        document.querySelectorAll('.btn-toggle').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                const id = e.currentTarget.getAttribute('data-id');
                await toggleBookStatus(id);
            });
        });

        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                const id = e.currentTarget.getAttribute('data-id');
                if (confirm('Are you sure you want to delete this book?')) {
                    await deleteBook(id);
                }
            });
        });
    };

    const toggleBookStatus = async (id) => {
        try {
            const response = await fetch('api/books.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'toggle', id: id })
            });
            const data = await response.json();
            
            if (data.success) {
                // Update local state
                const bookIndex = booksData.findIndex(b => b.id == id);
                if (bookIndex > -1) {
                    booksData[bookIndex].status = data.newStatus;
                }
                renderBooks();
                updateStats();
                showToast(`Book marked as ${data.newStatus}`, 'success');
            } else {
                showToast(data.error || 'Failed to update status', 'error');
            }
        } catch (err) {
            showToast('Network error occurred', 'error');
        }
    };

    const deleteBook = async (id) => {
        try {
            const response = await fetch('api/books.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete', id: id })
            });
            const data = await response.json();
            
            if (data.success) {
                booksData = booksData.filter(b => b.id != id);
                renderBooks();
                updateStats();
                showToast('Book deleted successfully', 'success');
            } else {
                showToast(data.error || 'Failed to delete book', 'error');
            }
        } catch (err) {
            showToast('Network error occurred', 'error');
        }
    };

    // --- Add Book Flow ---

    addBookForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const title = document.getElementById('bookTitle').value;
        const author = document.getElementById('bookAuthor').value;
        const isbn = document.getElementById('bookIsbn').value;

        const saveBtn = document.getElementById('saveBookBtn');
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<div class="spinner" style="width:14px; height:14px; border-width:2px; margin-right:5px;"></div> Saving...';

        try {
            const response = await fetch('api/books.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'add',
                    title,
                    author,
                    isbn
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                showToast('Book added successfully!', 'success');
                closeModal();
                addBookForm.reset();
                // Instead of partial addition, re-fetching ensures clean state & timestamps
                await fetchBooks(); 
            } else {
                showToast(data.error || 'Failed to add book', 'error');
            }
        } catch (err) {
            showToast('Network error occurred', 'error');
        } finally {
            saveBtn.disabled = false;
            saveBtn.innerHTML = 'Save Book';
        }
    });

    // Modal behavior
    const openModal = () => addBookModal.classList.add('active');
    const closeModal = () => addBookModal.classList.remove('active');

    openAddBookModalBtn.addEventListener('click', openModal);
    closeAddBookModalBtn.addEventListener('click', closeModal);
    cancelAddBookBtn.addEventListener('click', closeModal);

    // Close on overlay click
    addBookModal.addEventListener('click', (e) => {
        if (e.target === addBookModal) closeModal();
    });

    // Filters and Search Listeners
    filterSelect.addEventListener('change', renderBooks);
    searchInput.addEventListener('input', renderBooks);

    // --- Helpers ---

    const escapeHTML = (str) => {
        return str.replace(/[&<>'"]/g, 
            tag => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                "'": '&#39;',
                '"': '&quot;'
            }[tag])
        );
    };

    const showToast = (message, type = 'success') => {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icon = type === 'success' ? 'ri-checkbox-circle-fill' : 'ri-error-warning-fill';
        const color = type === 'success' ? 'var(--success)' : 'var(--danger)';
        
        toast.innerHTML = `
            <i class="${icon}" style="color: ${color}; font-size: 1.25rem;"></i>
            <span style="font-size: 0.9rem; font-weight: 500;">${message}</span>
        `;
        
        container.appendChild(toast);
        
        // Trigger reflow for transition
        setTimeout(() => toast.classList.add('show'), 10);
        
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    function animateValue(obj, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.innerHTML = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // Init
    fetchBooks();
});
