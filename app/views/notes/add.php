<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h2>Ajouter une Note</h2>
    <p>Veuillez remplir ce formulaire pour ajouter une note.</p>
    <form action="<?php echo URLROOT; ?>/note/add" method="post">
        <div class="form-group">
            <label for="user_id">Étudiant: <sup>*</sup></label>
            <select name="user_id" id="user_id" class="form-control form-control-lg <?php echo (!empty($data['user_id_err'])) ? 'is-invalid' : ''; ?>">
                <option value="">Sélectionner un étudiant</option>
                <?php foreach ($data['etudiants'] as $etudiant) : ?>
                    <option value="<?php echo $etudiant->id; ?>" <?php echo ($data['user_id'] == $etudiant->id) ? 'selected' : ''; ?>><?php echo $etudiant->nom; ?></option>
                <?php endforeach; ?>
            </select>
            <span class="invalid-feedback"><?php echo $data['user_id_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="module">Module: <sup>*</sup></label>
            <input type="text" name="module" id="module" class="form-control form-control-lg <?php echo (!empty($data['module_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['module']; ?>">
            <span class="invalid-feedback"><?php echo $data['module_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="note">Note (sur 20): <sup>*</sup></label>
            <input type="number" name="note" id="note" step="0.01" min="0" max="20" class="form-control form-control-lg <?php echo (!empty($data['note_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['note']; ?>">
            <span class="invalid-feedback"><?php echo $data['note_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="semestre">Semestre: <sup>*</sup></label>
            <input type="text" name="semestre" id="semestre" class="form-control form-control-lg <?php echo (!empty($data['semestre_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['semestre']; ?>">
            <span class="invalid-feedback"><?php echo $data['semestre_err']; ?></span>
        </div>
        <input type="submit" value="Ajouter la note" class="btn btn-success">
    </form>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>