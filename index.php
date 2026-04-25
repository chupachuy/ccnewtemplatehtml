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
        <div class="col-md-2 sidebar d-none d-md-block">
            <?php include('includes/sidebar.php'); ?>
        </div>
        <div class="col-md-10 main">
            <!-- Carroceul para catalogo OA -->
            <?php include('includes/catalogo-oa.php'); ?>

            <div class="banner-revista">
                <h3>Revista CC</h3>
            </div>

            <div class="banner-revista">
                <h3>Educación Continua</h3>
            </div>

            <!-- Novedades con Owl Carousel -->
            <section class="novedades mt-4">
                <h3 class="mb-3">Novedades</h3>
                <div class="owl-carousel owl-theme">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <div class="item">
                            <img src="https://placehold.co/220x320/2c3e50/ffffff?text=Novedad+<?php echo $i; ?>"
                                alt="Novedades <?php echo $i; ?>" width="220" height="320">
                        </div>
                    <?php endfor; ?>
                </div>
            </section>

            <!-- buscador index -->
            <div class="search-principalmenu">
                <!-- Buscador Minimalista Centrado -->
                <div class="search-box mx-auto w-100 mb-2">
                    <form action="" class="search-form">
                        <div class="input-group input-group-lg search-container-clean shadow-sm">
                            <input class="form-control search-input bg-transparent border-0" type="text"
                                placeholder="BUSCAR (título, disciplina, autor)" aria-label="Buscar">
                            <button class="btn btn-search px-4 bg-transparent border-0" type="submit">
                                <i class="fa-regular fa-magnifying-glass fs-5 text-muted"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Educación continua -->

            <div class="container">
                <div class="educacion-contina">
                    <div class="educacion-continua-item">
                        <h3>Educación continua</h3>
                    </div>
                    <div class="educacion-continua-item">
                        <h3>Educación continua</h3>
                    </div>
                    <div class="educacion-continua-item" style="background-color: #c1b06d;">
                        <h3>Revista</h3>
                    </div>
                    <div class="educacion-continua-item" style="background-color: #c1b06d;">
                        <h3>Revista</h3>
                    </div>
                </div>
            </div>

            <div class="catalogo-acceso-abierto-btn">
                <a href="#">Cátalogo de acceso abierto</a>
            </div>


        </div>
    </div>
</div>







<?php include('footer.php'); ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        const sidebarMobile = document.querySelector('.sidebar-mobile');

        if (sidebarToggleBtn && sidebarOverlay) {
            sidebarToggleBtn.addEventListener('click', function() {
                sidebarOverlay.classList.add('active');
                sidebarMobile.classList.add('active');
            });

            sidebarCloseBtn.addEventListener('click', function() {
                sidebarOverlay.classList.remove('active');
                sidebarMobile.classList.remove('active');
            });

            sidebarOverlay.addEventListener('click', function() {
                sidebarOverlay.classList.remove('active');
                sidebarMobile.classList.remove('active');
            });
        }

        // Owl Carousel para Novedades
        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            dots: false,
            navText: [
                '<i class=" fa-solid fa-chevron-left"></i>',
                '<i class="fa-solid fa-chevron-right"></i>'
            ],
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 5
                }
            }
        });
    });
</script>