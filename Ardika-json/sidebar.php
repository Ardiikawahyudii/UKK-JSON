<div class="sidebar">
    <div class="pb-3 text-center">
        <img src="asset/img/oneska.png" alt="" width="180px">
        <h2>ONESKA</h2>
    </div>
    <ul class="nav flex-column h-100 px-4">
        <li class="nav-item">
            <a href="home.php" class="nav-link bi bi-house">  Home</a>
        </li>
        <li class="nav-item">
            <a href="master.php" class="nav-link bi bi-book">  Master Buku</a>
        </li>
        <li class="nav-item">
            <a class="nav-link bi bi-list" data-bs-toggle="collapse" href="#multimedia">
                Menu
                <i class="bi bi-chevron-down"></i>
            </a>
            <div class="multimedia collapse ps-3" id="multimedia">
                <a href="video.php" class="navigation-link">Video Multimedia</a>
                <a href="array.php" class="navigation-link">Array</a>
            </div>
        </li>
        <a href="logout.php" class="btn btn-danger logout-btn w-100 fw-bold mt-5" onclick="return confirm('Apakah Anda yakin ingin Logout?')">Logout</a>
    </ul>
</div>
  