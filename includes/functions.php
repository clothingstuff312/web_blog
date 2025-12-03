<?php
function pdo(PDO $pdo, string $sql, array $arguments = null)
{
    if (!$arguments) {                   // If no arguments
        return $pdo->query($sql);        // Run SQL and return PDOStatement object
    }
    $statement = $pdo->prepare($sql);    // If arguments prepare statement
    $statement->execute($arguments);     // Execute statement
    return $statement;                   // Return PDOStatement object
}

function html_escape($text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8', false); // Return escaped string
}

function getPosts(PDO $pdo): array
{
    $sql = 'SELECT id, title, content, category 
            FROM posts';   // SQL to get all posts
    $statement = pdo($pdo, $sql);       // Get PDOStatement object
    return $statement->fetchAll();      // Return all posts as array
}

function getPostsByCategory($pdo, $category) {
    $sql = "SELECT * FROM posts WHERE category = :category";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['category' => $category]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
