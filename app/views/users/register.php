<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h2>Inscription</h2>
    <p>Veuillez remplir ce formulaire pour vous inscrire.</p>
    <form action="<?php echo URLROOT; ?>/user/register" method="post" enctype="multipart/form-data">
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
            <label for="mot_de_passe">Mot de passe: <sup>*</sup></label>
            <input type="password" name="mot_de_passe" class="form-control form-control-lg <?php echo (!empty($data['mot_de_passe_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['mot_de_passe']; ?>">
            <span class="invalid-feedback"><?php echo $data['mot_de_passe_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="confirm_mot_de_passe">Confirmer le mot de passe: <sup>*</sup></label>
            <input type="password" name="confirm_mot_de_passe" class="form-control form-control-lg <?php echo (!empty($data['confirm_mot_de_passe_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['confirm_mot_de_passe']; ?>">
            <span class="invalid-feedback"><?php echo $data['confirm_mot_de_passe_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="adresse">Adresse: <sup>*</sup></label>
            <textarea name="adresse" class="form-control form-control-lg <?php echo (!empty($data['adresse_err'])) ? 'is-invalid' : ''; ?>"><?php echo $data['adresse']; ?></textarea>
            <span class="invalid-feedback"><?php echo $data['adresse_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="photo">Photo de profil:</label>
            <input type="file" name="photo" class="form-control-file">
            <span class="invalid-feedback"><?php echo $data['photo_err']; ?></span>
        </div>
        <div class="form-group">
            <label for="role">Rôle:</label>
            <select name="role" class="form-control">
                <option value="etudiant">Étudiant</option>
                <option value="professeur">Professeur</option>
            </select>
        </div>
        <div class="row">
            <div class="col">
                <input type="submit" value="S'inscrire" class="btn btn-success btn-block">
            </div>
            <div class="col">
                <a href="<?php echo URLROOT; ?>/user/login" class="btn btn-light btn-block">Vous avez un compte? Connectez-vous</a>
            </div>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>