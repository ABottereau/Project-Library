<?php

class AuthorRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function authorList(): array
    {
        $query = "SELECT id, first_name, last_name FROM author";
        $statement = $this->pdo->query($query);
        return $statement->fetchAll(PDO::FETCH_FUNC, function($id, $firstName, $lastName) {
            return new Author($id, $firstName, $lastName);
        });
    }

    public function authorAdd()
    {
        $firstName = trim($_POST['author-form-firstName-input'] ?? '');
        $lastName = trim($_POST['author-form-lastName-input'] ?? '');
        $sql = "INSERT INTO author (first_name, last_name) VALUES (:val1, :val2)";
        $statement = $this->pdo->prepare($sql);
        $succes = $statement->execute([
            ':val1' => $firstName,
            ':val2' => $lastName
        ]);
        if ($succes) {
            header('Location: /succes.php');
            exit;
        }
    }
}