<?php include('header.php'); ?>

<div class="separador"></div>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar d-none d-md-block">
            <?php include('includes/sidebar.php'); ?>
        </div>
        <!-- MAIN -->
        <div class="col-md-10 main">
            <div class="container catalogo">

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

                <div class="ordenar-catalogo mt-4">
                    <div class="ordenar-text">
                        <h4 class="ordenar-text-item">ordenar por: </h4>
                    </div>
                    <div class="ordenar-butons">
                        <button class="btn btn-secondary">+ últimos</button>
                        <button class="btn btn-secondary">+ vistados</button>
                        <button class="btn btn-secondary">+ descargados</button>
                        <button class="btn btn-secondary">+ referenciados</button>
                    </div>
                </div>

                <div class="categoria-item">
                    <div class="categoria-image">
                        <img src="images/economia.jpg" alt="">
                    </div>
                    <div class="categoria-owl">
                        <div class="owl-carousel owl-theme">
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <div class="item">
                                    <img src="https://placehold.co/220x320/2c3e50/ffffff?text=Item+<?php echo $i; ?>"
                                        alt="Item <?php echo $i; ?>" width="220" height="320">
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div class="categoria-item">
                    <div class="categoria-image">
                        <img src="images/psicologia.jpg" alt="">
                    </div>
                    <div class="categoria-owl">
                        <div class="owl-carousel owl-theme">
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <div class="item">
                                    <img src="https://placehold.co/220x320/2c3e50/ffffff?text=Item+<?php echo $i; ?>"
                                        alt="Item <?php echo $i; ?>" width="220" height="320">
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>

    <script>
        $(document).ready(function() {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                dots: false,
                navText: [
                    '<i class="fa-solid fa-chevron-left"></i>',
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
                        items: 4
                    }
                }
            });
        });
    </script>