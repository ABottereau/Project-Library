<?php

class BookServices
{
    public function __construct(private BookRepository $bookRepository)
    {
    }

    public function validateAddBook() {
        if (!empty($_POST['book-title']) && !empty($_POST['publish-date'])) {
            return true;
        } 
        die ('Veuillez remplir les champs obligatoires.');
    }
}