<?php
require_once 'Model/Book.php';
require_once 'repository/BookRepository.php';
require_once 'services/BookServices.php';

class BookController
{
    private $bookRepository;
    private $bookServices;

    public function __construct($pdo)
    {
        $this->bookRepository = new BookRepository($pdo);
        $this->bookServices = new BookServices($pdo);
    }

    public function list() {
        $this->bookServices->validateAddBook();
        $this->bookRepository->bookList();
        include('./View/bookList.html.php');
        foreach($books as $book) {
            echo '<tr>';
            echo '<td><img class="book-img" src="../data/book_cover/' . $book->getId() . '.jpg" alt="image livre"></td>';
            echo '<td>' . $book->getTitle() . '</td>';
            echo '<td>' . $book->getAuthor() . '</td>';
            echo '<td>' . $book->getPublishedDate() . '</td>';
            echo '<td>' . '</td>';
            echo '<td>' . '</td>';
            echo '<td><a href="edit-book.html"><img class="img-30px" src="../data/image/edit.png"
                                alt="image of a pen"></a><img class="img-30px" src="../data/image/trash.png"
                            alt="image of a trash"></td>
                </tr>';
        }
    }

    public function add() {
        include('./View/bookAdd.html.php');
            //function vérifier que les required champs sont bien remplis
    }


//créer des classes qui regroupent les functions basique (des services) BookRepository.php = actions SQL
//BookServices.php  avec par exemple Validate(vérifier que les info require sont bien  présente)

}
