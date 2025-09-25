<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h2>Changer mon mot de passe</h2>
    <p>Veuillez remplir ce formulaire pour changer votre mot de passe.</p>
    <form action="<?php echo URLROOT; ?>/profile/changePassword" method="post">
        <div class="form-group">
            <label for="old_password">Ancien mot de passe: <sup>*</sup></label>
            <input type="password" name="old_password" class="form-control form-control-lg <?php echo (!empty($data['old_password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['old_password']; ?>">
            <span class="invalid-feedback"><?php echo $data['old_password_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="new_password">Nouveau mot de passe: <sup>*</sup></label>
            <input type="password" name="new_password" class="form-control form-control-lg <?php echo (!empty($data['new_password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['new_password']; ?>">
            <span class="invalid-feedback"><?php echo $data['new_password_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="confirm_new_password">Confirmer le nouveau mot de passe: <sup>*</sup></label>
            <input type="password" name="confirm_new_password" class="form-control form-control-lg <?php echo (!empty($data['confirm_new_password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['confirm_new_password']; ?>">
            <span class="invalid-feedback"><?php echo $data['confirm_new_password_err']; ?></span>
        </div>
        <div class="row">
            <div class="col">
                <input type="submit" value="Changer le mot de passe" class="btn btn-success btn-block">
            </div>
            <div class="col">
                <a href="<?php echo URLROOT; ?>/profile/index" class="btn btn-light btn-block">Annuler</a>
            </div>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>