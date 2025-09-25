<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h2>Liste des Notes</h2>

    <form action="<?php echo URLROOT; ?>/note/index" method="get" class="filter-form">
        <input type="text" name="module" placeholder="Filtrer par module..." value="<?php echo htmlspecialchars($data['filterModule']); ?>">
        <input type="text" name="semestre" placeholder="Filtrer par semestre..." value="<?php echo htmlspecialchars($data['filterSemestre']); ?>">
        <button type="submit">Filtrer</button>
    </form>

    <a href="<?php echo URLROOT; ?>/note/add" class="button">Ajouter une note</a>

    <table>
        <thead>
            <tr>
                <th>Nom de l'étudiant</th>
                <th>Module</th>
                <th>Note</th>
                <th>Semestre</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['notes'])) : ?>
                <tr>
                    <td colspan="5">Aucune note trouvée.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($data['notes'] as $note) : ?>
                    <tr>
                        <td><?php echo $note->user_nom; ?></td>
                        <td><?php echo $note->module; ?></td>
                        <td><?php echo $note->note; ?></td>
                        <td><?php echo $note->semestre; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($note->created_at)); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php if ($data['currentPage'] > 1) : ?>
            <a href="<?php echo URLROOT; ?>/note/index?page=<?php echo $data['currentPage'] - 1; ?>&module=<?php echo htmlspecialchars($data['filterModule']); ?>&semestre=<?php echo htmlspecialchars($data['filterSemestre']); ?>">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $data['totalPages']; $i++) : ?>
            <a href="<?php echo URLROOT; ?>/note/index?page=<?php echo $i; ?>&module=<?php echo htmlspecialchars($data['filterModule']); ?>&semestre=<?php echo htmlspecialchars($data['filterSemestre']); ?>" class="<?php echo ($i == $data['currentPage']) ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>

        <?php if ($data['currentPage'] < $data['totalPages']) : ?>
            <a href="<?php echo URLROOT; ?>/note/index?page=<?php echo $data['currentPage'] + 1; ?>&module=<?php echo htmlspecialchars($data['filterModule']); ?>&semestre=<?php echo htmlspecialchars($data['filterSemestre']); ?>">Suivant</a>
        <?php endif; ?>
    </div>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>