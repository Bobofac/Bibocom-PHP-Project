<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-body bg-light mt-5">
                <?php 
                    if(isset($_GET['register']) && $_GET['register'] == 'success'){
                        echo '<div class="alert alert-success">Inscription réussie, vous pouvez maintenant vous connecter</div>';
                    }
                ?>
                <h2>Connexion</h2>
                <p>Veuillez remplir vos identifiants pour vous connecter</p>
                <form action="<?php echo URLROOT; ?>/user/login" method="post">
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
                    <div class="row">
                        <div class="col">
                            <input type="submit" value="Se connecter" class="btn btn-success btn-block">
                        </div>
                        <div class="col">
                            <a href="<?php echo URLROOT; ?>/user/register" class="btn btn-light btn-block">Pas de compte? Inscrivez-vous</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>