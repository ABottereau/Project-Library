<?php

class AuthorServices
{
    public function __construct(private AuthorRepository $authorRepository)
    {
    }

    public function validateAddAuthor() {
        if (!empty($_POST['author-form-firstName-input']) && !empty($_POST['author-form-lastName-input'])) {
            return true;
        } 
        die ('Veuillez remplir les champs obligatoires.');
    }
}