<?php

class BookRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function bookList(): array
    {
        $query = "SELECT b.id, b.title, CONCAT(a.first_name, ' ', a.last_name) AS author, b.publish_date
                  FROM book b
                  LEFT JOIN author a ON b.author_id = a.id";
        $statement = $this->pdo->query($query);

        return $statement->fetchAll(PDO::FETCH_FUNC, function ($id, $title, $author, $publishedDate) {
            return new Book($id, $title, $author, $publishedDate);
        });
    }

    public function bookAdd() 
    {
        $title = trim($_POST['book-title'] ?? '');
        $publishedDate = trim($_POST['publish-date'] ?? '');
        $sql = "INSERT INTO book (title, publish_date) VALUES (:val1, :val2)";
        $statement = $this->pdo->prepare($sql);
        $succes = $statement->execute([
            ':val1' => $title,
            ':val2' => $publishedDate
        ]);
        if ($succes) {
            header('Location: /succes.php');
            exit;
        }
    }
}