<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h2>Liste des Professeurs</h2>

    <form action="<?php echo URLROOT; ?>/professeur/index" method="get" class="filter-form">
        <input type="text" name="filter" placeholder="Rechercher par nom, email ou adresse..." value="<?php echo htmlspecialchars($data['filter']); ?>">
        <button type="submit">Rechercher</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['professeurs'])) : ?>
                <tr>
                    <td colspan="4">Aucun professeur trouvé.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($data['professeurs'] as $professeur) : ?>
                    <tr>
                        <td><?php echo $professeur->nom; ?></td>
                        <td><?php echo $professeur->email; ?></td>
                        <td><?php echo $professeur->adresse; ?></td>
                        <td>
                            <a href="<?php echo URLROOT; ?>/profile/index/<?php echo $professeur->id; ?>">Voir profil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php if ($data['currentPage'] > 1) : ?>
            <a href="<?php echo URLROOT; ?>/professeur/index?page=<?php echo $data['currentPage'] - 1; ?>&filter=<?php echo htmlspecialchars($data['filter']); ?>">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $data['totalPages']; $i++) : ?>
            <a href="<?php echo URLROOT; ?>/professeur/index?page=<?php echo $i; ?>&filter=<?php echo htmlspecialchars($data['filter']); ?>" class="<?php echo ($i == $data['currentPage']) ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>

        <?php if ($data['currentPage'] < $data['totalPages']) : ?>
            <a href="<?php echo URLROOT; ?>/professeur/index?page=<?php echo $data['currentPage'] + 1; ?>&filter=<?php echo htmlspecialchars($data['filter']); ?>">Suivant</a>
        <?php endif; ?>
    </div>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>