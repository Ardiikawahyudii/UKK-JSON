<?php
 include 'template/header.php';
 include 'sidebar.php'; 
?>

<div class="d-flex flex-column h-100">
    <div class="text-center m-t">
        <h2 class="text-white fw-bold">Video Multimedia</h2>
        <video height="550px" class="shadow p-3 mb-5 bg-body-tertiary rounded" loop autoplay>
            <source src="asset/video/hut-oneska.mp4" type="video/mp4">
        </video>
    </div>

    <?php include 'template/footer.php'; ?>
</div>