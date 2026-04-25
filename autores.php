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
        <!-- AUTORES MAIN -->
        <div class="col-md-10 main mt-3">
            <div class="row catalogo mb-3">
                <div class="autores-alphabet d-flex justify-content-between align-items-center">
                    <div class="title">Autores</div>
                    <div class="alphabet">
                        <ul class="list-unstyled d-flex flex-row mb-0 gap-2">
                            <li><a href="#">A</a></li>
                            <li><a href="#">B</a></li>
                            <li><a href="#">C</a></li>
                            <li><a href="#">D</a></li>
                            <li><a href="#">E</a></li>
                            <li><a href="#">F</a></li>
                            <li><a href="#">G</a></li>
                            <li><a href="#">H</a></li>
                            <li><a href="#">I</a></li>
                            <li><a href="#">J</a></li>
                            <li><a href="#">K</a></li>
                            <li><a href="#">L</a></li>
                            <li><a href="#">M</a></li>
                            <li><a href="#">N</a></li>
                            <li><a href="#">O</a></li>
                            <li><a href="#">P</a></li>
                            <li><a href="#">Q</a></li>
                            <li><a href="#">R</a></li>
                            <li><a href="#">S</a></li>
                            <li><a href="#">T</a></li>
                            <li><a href="#">U</a></li>
                            <li><a href="#">V</a></li>
                            <li><a href="#">W</a></li>
                            <li><a href="#">X</a></li>
                            <li><a href="#">Y</a></li>
                            <li><a href="#">Z</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="autor-results d-flex flex-wrap mt-5">
                <div class="autor-card">
                    <div class="autor-img"
                        style="background-image: url('https://comunicacion-cientifica.com/wp-content/uploads/2025/08/Addy-Anchongo-Aguilar.jpg')">
                    </div>
                    <div class="autor-name">Addy Anchondo Aguilar</div>
                </div>
                <div class="autor-card">
                    <div class="autor-img"
                        style="background-image: url('https://comunicacion-cientifica.com/wp-content/uploads/2023/03/adolfo-rogelio.jpg')">
                    </div>
                    <div class="autor-name">Adolfo Rogelio Cogco Calderón</div>
                </div>
                <div class="autor-card">
                    <div class="autor-img"
                        style="background-image: url('https://comunicacion-cientifica.com/wp-content/uploads/2024/01/Alberto-Galvan-Corral.jpg')">
                    </div>
                    <div class="autor-name">Alberto Galván Corral</div>
                </div>
                <div class="autor-card">
                    <div class="autor-img"
                        style="background-image: url('https://comunicacion-cientifica.com/wp-content/uploads/2025/08/Addy-Anchongo-Aguilar.jpg')">
                    </div>
                    <div class="autor-name">Dr. Ana García</div>
                </div>
                <div class="autor-card">
                    <div class="autor-img"
                        style="background-image: url('https://comunicacion-cientifica.com/wp-content/uploads/2025/08/Addy-Anchongo-Aguilar.jpg')">
                    </div>
                    <div class="autor-name">Dr. Ana García</div>
                </div>
                <div class="autor-card">
                    <div class="autor-img"
                        style="background-image: url('https://comunicacion-cientifica.com/wp-content/uploads/2025/08/Addy-Anchongo-Aguilar.jpg')">
                    </div>
                    <div class="autor-name">Dr. Ana García</div>
                </div>
                <div class="autor-card">
                    <div class="autor-img"
                        style="background-image: url('https://comunicacion-cientifica.com/wp-content/uploads/2025/08/Addy-Anchongo-Aguilar.jpg')">
                    </div>
                    <div class="autor-name">Dr. Ana García</div>
                </div>
            </div>

        </div>
    </div>
</div>



<?php include('footer.php'); ?>