<?php
// api/books.php

require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

// Helper to return json
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

if ($method === 'GET') {
    // Read all books
    try {
        $stmt = $pdo->query('SELECT * FROM books ORDER BY created_at DESC');
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        jsonResponse($books);
    } catch (PDOException $e) {
        jsonResponse(['error' => 'Failed to fetch books: ' . $e->getMessage()], 500);
    }
} elseif ($method === 'POST') {
    // Standardize getting POST data even if from JSON body
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, TRUE);
    
    // Fallback to $_POST if not JSON
    if (!$input) {
        $input = $_POST;
    }

    $action = $input['action'] ?? '';

    if ($action === 'add') {
        $title = trim($input['title'] ?? '');
        $author = trim($input['author'] ?? '');
        $isbn = trim($input['isbn'] ?? '');

        if (empty($title) || empty($author)) {
            jsonResponse(['error' => 'Title and Author are required'], 400);
        }

        try {
            $stmt = $pdo->prepare('INSERT INTO books (title, author, isbn, status) VALUES (?, ?, ?, ?)');
            $stmt->execute([$title, $author, $isbn, 'Available']);
            jsonResponse(['success' => true, 'id' => $pdo->lastInsertId()]);
        } catch (PDOException $e) {
            jsonResponse(['error' => 'Failed to add book: ' . $e->getMessage()], 500);
        }
    } elseif ($action === 'delete') {
        $id = $input['id'] ?? null;
        if (!$id) {
            jsonResponse(['error' => 'Book ID required'], 400);
        }

        try {
            $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
            $stmt->execute([$id]);
            jsonResponse(['success' => true]);
        } catch (PDOException $e) {
            jsonResponse(['error' => 'Failed to delete book: ' . $e->getMessage()], 500);
        }
    } elseif ($action === 'toggle') {
        $id = $input['id'] ?? null;
        if (!$id) {
            jsonResponse(['error' => 'Book ID required'], 400);
        }

        try {
            // First get the current status
            $stmt = $pdo->prepare('SELECT status FROM books WHERE id = ?');
            $stmt->execute([$id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$book) {
                jsonResponse(['error' => 'Book not found'], 404);
            }

            $newStatus = ($book['status'] === 'Available') ? 'Issued' : 'Available';

            $updateStmt = $pdo->prepare('UPDATE books SET status = ? WHERE id = ?');
            $updateStmt->execute([$newStatus, $id]);

            jsonResponse(['success' => true, 'newStatus' => $newStatus]);
        } catch (PDOException $e) {
            jsonResponse(['error' => 'Failed to toggle status: ' . $e->getMessage()], 500);
        }
    } else {
        jsonResponse(['error' => 'Invalid action'], 400);
    }
} else {
    jsonResponse(['error' => 'Method not allowed'], 405);
}
