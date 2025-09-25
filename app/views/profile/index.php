<?php require APPROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h2>Mon Profil</h2>
    <?php 
        if(isset($_GET['update']) && $_GET['update'] == 'success'){
            echo '<div class="alert alert-success">Profil mis à jour avec succès</div>';
        }
        if(isset($_GET['password_change']) && $_GET['password_change'] == 'success'){
            echo '<div class="alert alert-success">Mot de passe mis à jour avec succès</div>';
        }
    ?>
    <div class="profile-info">
        <img src="<?php echo URLROOT; ?>/public/uploads/<?php echo $data['user']->photo; ?>" alt="Photo de profil" class="profile-photo">
        <p><strong>Nom:</strong> <?php echo $data['user']->nom; ?></p>
        <p><strong>Email:</strong> <?php echo $data['user']->email; ?></p>
        <p><strong>Adresse:</strong> <?php echo $data['user']->adresse; ?></p>
        <p><strong>Rôle:</strong> <?php echo ucfirst($data['user']->role); ?></p>
    </div>
    <a href="<?php echo URLROOT; ?>/profile/edit" class="button">Modifier mes infos</a>
    <a href="<?php echo URLROOT; ?>/profile/changePassword" class="button">Changer mot de passe</a>
</div>

<?php require APPROOT . '/views/includes/footer.php'; ?>