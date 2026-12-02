    <main>
        <div class="button-and-search-container">
            <div class="add-button-container">
                <a class="add-button" href="/book/add">Ajouter un livre</a>
            </div>
            <form class="search-form">
                <input type="text" placeholder="Rechercher..." />
                <button type="submit" class="search-button"><img class="search-button-img"
                        src="../data/image/magnifying-glass-solid-full.svg" alt="loupe de recherche"></button>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th scope="col" class="table-column-image"></th>
                    <th scope="col" class="table-column-title">Titre&nbsp;<img class="sorting-arrows"
                            src="../data/image/up-down-solid-full.svg" alt="icone fleches tri"></th>
                    <th scope="col" class="table-column-author">Auteur&nbsp;<img class="sorting-arrows"
                            src="../data/image/up-down-solid-full.svg" alt="icone fleches tri"></th>
                    <th scope="col" class="table-column-date">Date de Parution&nbsp;<img class="sorting-arrows"
                            src="../data/image/up-down-solid-full.svg" alt="icone fleches tri"></th>
                    <th scope="col" class="table-column-date">Date d'ajout&nbsp;<img class="sorting-arrows"
                            src="../data/image/up-down-solid-full.svg" alt="icone fleches tri"></th>
                    <th scope="col" class="table-column-state">Etat&nbsp;<img class="sorting-arrows"
                            src="../data/image/up-down-solid-full.svg" alt="icone fleches tri"></th>
                    <th scope="col" class="table-column-edit-delete"></th>
                </tr>
            </thead>
            <tbody>
<?php
    foreach($books as $book) {
            echo '<tr>';
            echo '<td><img class="book-img" src="../data/book_cover/' . $book->getId() . '.jpg" alt="image livre"></td>';
            echo '<td>' . $book->getTitle() . '</td>';
            echo '<td>' . $book->getAuthor() . '</td>';
            echo '<td>' . $book->getPublishedDate()->format('Y-m-d') . '</td>';
            echo '<td>' . $book->getAddedDate()->format('Y-m-d') . '</td>';
            echo '<td>' . $book->getReadingStatus() . '</td>';
            echo '<td><a href="book/edit/' . $book->getId() . '"><img class="img-30px" src="../data/image/edit.png"
                                alt="image of a pen"></a><a href="book/delete/' . $book->getID() . '"><img class="img-30px" src="../data/image/trash.png"
                            alt="image of a trash"></a></td>
                </tr>';
        }