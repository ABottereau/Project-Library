<?php

class BookRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function bookList(): array
    {
        $query = "SELECT b.id, b.title, CONCAT(a.first_name, ' ', a.last_name) AS author, b.publish_date, b.status, b.add_date
                  FROM book b
                  LEFT JOIN author a ON b.author_id = a.id";
        $statement = $this->pdo->query($query);

        return $statement->fetchAll(PDO::FETCH_FUNC, function ($id, $title, $author, $publishedDate, $readingStatus, $addedDate) {
            return new Book($id, $title, $author, $publishedDate, $readingStatus, $addedDate);
        });
    }

    public function bookAdd() 
    {
        $title = trim($_POST['book-title'] ?? '');
        $rawPublishedDate = trim($_POST['publish-date'] ?? '');
        $status = trim($_POST['state'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $publishedDate = new DateTimeImmutable($rawPublishedDate, new DateTimeZone('Europe/Paris'));
        $date = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
        $addDate = $date->format('Y/m/d');
        $sql = "INSERT INTO book (title, publish_date, status, author_id, add_date) VALUES (:val1, :val2, :val3, :val4, :val5)";
        $statement = $this->pdo->prepare($sql);
        $succes = $statement->execute([
            ':val1' => $title,
            ':val2' => $publishedDate ? $publishedDate->format('Y-m-d') : null,
            ':val3' => $status,
            ':val4' => $author,
            ':val5' => $addDate
        ]);
        if ($succes) {
            header('Location: ../book');
            exit;
        }
    }

    public function bookEdit(string $id)
    {
        $query = "SELECT b.id, b.title, CONCAT(a.first_name, ' ', a.last_name) AS author, b.publish_date, b.status, b.add_date
                  FROM book b
                  LEFT JOIN author a ON b.author_id = a.id
                  WHERE b.id = :id";

        $statement = $this->pdo->prepare($query);
        $statement->execute([':id' => $id]);

        $book = $statement->fetchAll(PDO::FETCH_FUNC, function ($id, $title, $author, $publishedDate, $readingStatus, $addedDate) {
            return new Book($id, $title, $author, $publishedDate, $readingStatus, $addedDate);
        });

        return $book[0] ?? null;
    }
}