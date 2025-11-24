<?php

/**
 * Fetch books with optional filters (category, author, search, limit).
 *
 * @param PDO   $con
 * @param array $filters ['category_id'=>int,'author_id'=>int,'book_id'=>int,'search'=>string,'limit'=>int]
 *
 * @return array
 */
function get_books($con, $filters = [])
{
    $sql = "SELECT b.*, 
                   a.name      AS author_name, 
                   c.category  AS category_name
            FROM books b
            LEFT JOIN author a ON b.author_id = a.id
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE 1 = 1";

    $params = [];

    if (!empty($filters['category_id'])) {
        $sql               .= " AND b.category_id = :category_id";
        $params[':category_id'] = (int) $filters['category_id'];
    }

    if (!empty($filters['author_id'])) {
        $sql              .= " AND b.author_id = :author_id";
        $params[':author_id'] = (int) $filters['author_id'];
    }

    if (!empty($filters['book_id'])) {
        $sql              .= " AND b.id = :book_id";
        $params[':book_id'] = (int) $filters['book_id'];
    }

    if (!empty($filters['search'])) {
        $sql               .= " AND (b.title LIKE :search OR b.description LIKE :search)";
        $params[':search'] = "%" . trim($filters['search']) . "%";
    }

    $sql .= " ORDER BY b.id DESC";

    if (!empty($filters['limit']) && (int) $filters['limit'] > 0) {
        $sql .= " LIMIT " . (int) $filters['limit'];
    }

    $stmt = $con->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Backwards compatible helper used across the project.
 *
 * @param PDO $con
 *
 * @return array|int
 */
function get_all_book($con)
{
    $books = get_books($con);
    return !empty($books) ? $books : 0;
}

/**
 * Fetch a single book by id.
 *
 * @param PDO $con
 * @param int $book_id
 *
 * @return array|false
 */
function get_book_by_id($con, $book_id)
{
    $books = get_books($con, ['limit' => 1, 'book_id' => $book_id]);
    return $books ? $books[0] : false;
}

?>