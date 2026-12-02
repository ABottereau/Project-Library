<?php
require_once 'Model/Author.php';
require_once 'repository/AuthorRepository.php';
require_once 'services/AuthorServices.php';

class AuthorController 
{
    private $authorRepository;
    private $authorServices;

    public function __construct($pdo)
    {
        $this->authorRepository = new AuthorRepository($pdo);
        $this->authorServices = new AuthorServices($this->authorRepository);
    }

    public function list() {
        $authors = $this->authorRepository->authorList();
        include('./View/AuthorList.html.php');
    }

    public function add() {
        include('./View/authorAdd.html.php');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->authorServices->validateAddAuthor() ?? '') {
                $this->authorRepository->authorAdd();
        }
    }

    public function edit() {
        echo 'Edit';
    }

    public function delete() {
        echo 'Delete';
    }
}