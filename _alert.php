<?php if (isset($_SESSION['errors'])) :?>
    <div class="alert alert-danger">
        <?= $_SESSION['errors'] ?>
        <?php unset($_SESSION['errors']) ?>
    </div>
<?php endif ?>
<?php if (isset($_SESSION['success'])) :?>
    <div class="alert alert-success">
        <?= $_SESSION['success'] ?>
        <?php unset($_SESSION['success']) ?>
    </div>
<?php endif ?>