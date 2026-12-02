<main>
        <div class="button-and-search-container">
            <div class="add-button-container">
                <a class="add-button" href="/author/add">Ajouter un auteur</a>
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
                    <th scope="col">Prénom&nbsp;<img class="sorting-arrows" src="../data/image/up-down-solid-full.svg"
                            alt="icone fleches tri"></th>
                    <th scope="col">Nom&nbsp;<img class="sorting-arrows" src="../data/image/up-down-solid-full.svg"
                            alt="icone fleches tri"></th>
                    <th scope="col">Nombre d\'ouvrages&nbsp;<img class="sorting-arrows"
                            src="../data/image/up-down-solid-full.svg" alt="icone fleches tri"></th>
                    <th scope="col" class="table-column-edit-delete"></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($authors as $author) {
            echo '<tr>';
            echo '<td>' . $author->getFirstName() . '</td>';
            echo '<td>' . $author->getLastName() . '</td>';
            echo '<td></td>';
            echo '<td><a href="author/edit/' . $author->getID() . '"><img class="img-30px" src="../data/image/edit.png" alt="image of a pen"></a>
                        <a href="author/delete/' . $author->getId() . '"><img class="img-30px" src="../data/image/trash.png" alt="image of a trash"></td>';
            echo '</tr>';
            
        }