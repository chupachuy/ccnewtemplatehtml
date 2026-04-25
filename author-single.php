<?php include('header.php'); ?>

<!-- Botón Fixed para abrir Sidebar en Mobile -->
<button class="sidebar-toggle-btn d-md-none" id="sidebarToggleBtn">
    <i class="fa-solid fa-bars"></i>
</button>

<!-- Sidebar Overlay para Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay">
    <div class="sidebar-mobile">
        <button class="sidebar-close-btn" id="sidebarCloseBtn">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <?php include('includes/sidebar.php'); ?>
    </div>
</div>


<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar d-none d-md-block">
            <?php include('includes/sidebar.php'); ?>
        </div>
        <!-- MAIN -->
        <div class="col-md-10 main">
            <div class="container catalogo">
                <div class="row">
                    <div class="col-md-4">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>