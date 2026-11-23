<?php

class BookServices
{
    public function __construct(private PDO $pdo)
    {
    }

    public function validateAddBook() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_POST['book-title']) && !empty($_POST['publish-date'])) {

            } else die ('Veuillez remplir les champs obligatoires.');
        } else die ('Methode non valide');
    }




}
