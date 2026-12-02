<?php
require_once 'Model/Book.php';
require_once 'repository/BookRepository.php';
require_once 'services/BookServices.php';
require_once 'repository/AuthorRepository.php';

class BookController
{
    private $bookRepository;
    private $bookServices;
    private $authorRepository;

    public function __construct($pdo)
    {
        $this->bookRepository = new BookRepository($pdo);
        $this->bookServices = new BookServices($this->bookRepository);
        $this->authorRepository = new AuthorRepository($pdo);
    }

    public function list() {
        $books = $this->bookRepository->bookList();
        include('./View/bookList.html.php');
    }

    public function add() {
        $authors = $this->authorRepository->authorList();
        include('./View/bookAdd.html.php');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->bookServices->validateAddBook() ?? '') {
                $this->bookRepository->bookAdd();
        }
    }

    public function edit(string $id) {
        $book = $this->bookRepository->bookEdit($id);
        include('./View/bookEdit.html.php');
    }

    public function delete() {
        echo 'Delete';
    }
}
