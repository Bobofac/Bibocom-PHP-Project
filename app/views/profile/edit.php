<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h2>Modifier mes informations</h2>
    <p>Veuillez modifier les informations de votre profil ci-dessous.</p>
    <form action="<?php echo URLROOT; ?>/profile/edit" method="post">
        <div class="form-group">
            <label for="nom">Nom: <sup>*</sup></label>
            <input type="text" name="nom" class="form-control form-control-lg <?php echo (!empty($data['nom_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['nom']; ?>">
            <span class="invalid-feedback"><?php echo $data['nom_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="email">Email: <sup>*</sup></label>
            <input type="email" name="email" class="form-control form-control-lg <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>">
            <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="adresse">Adresse: <sup>*</sup></label>
            <textarea name="adresse" class="form-control form-control-lg <?php echo (!empty($data['adresse_err'])) ? 'is-invalid' : ''; ?>"><?php echo $data['adresse']; ?></textarea>
            <span class="invalid-feedback"><?php echo $data['adresse_err']; ?></span>
        </div>
        <div class="row">
            <div class="col">
                <input type="submit" value="Enregistrer les modifications" class="btn btn-success btn-block">
            </div>
            <div class="col">
                <a href="<?php echo URLROOT; ?>/profile/index" class="btn btn-light btn-block">Annuler</a>
            </div>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>