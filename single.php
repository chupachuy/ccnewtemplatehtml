<?php include('header.php'); ?>

<div class="container my-4">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar d-none d-md-block">
            <?php include('includes/sidebar.php'); ?>
        </div>
        <!-- MAIN -->
        <div class="col-md-10">
            <!-- COVER Y METADATOS -->
            <div class="row">
                <div class="col-md-3">
                    <img src="https://placehold.co/400x600/2c3e50/ffffff?text=Portada+de+Libro" alt="Portada del Libro"
                        class="img-fluid">
                    <!-- Share Book -->
                    <ul class="share-book">
                        <li><a href="#" title="Guardar"><i class="fa-regular fa-star"></i></a></li>
                        <li><a href="#" title="Favorito"><i class="fa-regular fa-heart"></i></a></li>
                        <li><a href="#" title="Descargar"><i class="fa-regular fa-download"></i></a></li>
                        <li><a href="#" title="Compartir"><i class="fa-regular fa-share-nodes"></i></a></li>
                        <li><a href="#" title="Enviar"><i class="fa-regular fa-envelope"></i></a></li>
                    </ul>
                    <div class="acceso-abierto">
                        <h3><strong>Acceso Abierto</strong></h3>
                        <ul class="stores-download">
                            <li><a href="#">Amazon</a></li>
                            <li><a href="#">Google Books</a></li>
                            <li><a href="#">iBooks</a></li>
                            <li><a href="#">Ghandi</a></li>
                            <li><a href="#">Kobo</a></li>
                            <li><a href="#">Scribd</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="title-autors">
                        <h1 class="book-title">SOLUCIÓN A PROBLEMAS EMERGENTES DESDE UN ENFOQUE MULTIDISCIPLINARIO</h1>
                        <h2 class="book-authors">Juan Pérez, María Gómez, Carlos Rodríguez</h2>
                    </div>
                    <div class="date-publish">
                        <p class="publication-date">Publicación: 25 Marzo 2025</p>
                    </div>
                    <div class="data-numbers">
                        <ul class="data-numbers">
                            <li class="me-3 pe-3" style="border-right: 1px solid #666;"><strong>356 </strong> accesos
                            </li>
                            <li class="me-3 pe-3" style="border-right: 1px solid #666;"><strong>249 </strong> descargas
                            </li>
                            <li><strong>13 </strong> citaciones</li>
                        </ul>

                    </div>
                    <p class="book-abstract">Solución a problemas emergentes desde un enfoque multidisciplinario es una
                        obra en la
                        que el lector encuentra una perspectiva que integra conocimientos y métodos de diferentes
                        disciplinas para abordar los desafíos y oportunidades que emergen de un entorno complejo,
                        interconectado y dominado por los avances tecnológicos. Este libro reúne trabajos de
                        destacados académicos, investigadores y a que el lector encuentra una perspectiva que
                        integra conocimientos y métodos de diferentes disciplinas para abordar los desafíos y
                        oportunidades que emergen de un entorno complejo, interconectado y dominado por los
                        avances tecnológicos. Este libro reúne trabajos de destacados académicos, investigadores y
                        […]</p>

                    <div class="tabs-data">
                        <ul class="nav nav-tabs mt-4" id="articleTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark active" id="citar-tab" data-bs-toggle="tab"
                                    data-bs-target="#citar" type="button" role="tab">Citar directo</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="datos-tab" data-bs-toggle="tab"
                                    data-bs-target="#datos" type="button" role="tab">Datos técnicos</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="descargar-tab" data-bs-toggle="tab"
                                    data-bs-target="#descargar" type="button" role="tab">Descargar</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="doi-tab" data-bs-toggle="tab"
                                    data-bs-target="#doi" type="button" role="tab">DOI por capítulo</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="orcid-tab" data-bs-toggle="tab"
                                    data-bs-target="#orcid" type="button" role="tab">ORCID</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="dimensions-tab" data-bs-toggle="tab"
                                    data-bs-target="#dimensions" type="button" role="tab">Dimensions</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="dictamenes-tab" data-bs-toggle="tab"
                                    data-bs-target="#dictamenes" type="button" role="tab">Dictámenes</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="verificacion-tab" data-bs-toggle="tab"
                                    data-bs-target="#verificacion" type="button" role="tab">Verificación de
                                    similitud</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="metadatos-tab" data-bs-toggle="tab"
                                    data-bs-target="#metadatos" type="button" role="tab">Metadatos Académicos</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-dark" id="alertas-tab" data-bs-toggle="tab"
                                    data-bs-target="#alertas" type="button" role="tab">Activar alertas</button>
                            </li>
                        </ul>

                        <div class="tab-content mt-3" id="articleTabContent">
                            <div class="tab-pane fade show active" id="citar" role="tabpanel">
                                <p class="text-muted small">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed
                                    do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim
                                    veniam, quis nostrud exercitation ullamco laboris.</p>
                            </div>
                            <div class="tab-pane fade" id="datos" role="tabpanel">
                                <p class="text-muted small">Duis aute irure dolor in reprehenderit in voluptate velit
                                    esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                                    proident.</p>
                            </div>
                            <div class="tab-pane fade" id="descargar" role="tabpanel">
                                <p class="text-muted small">Download options include PDF, EPUB, and MOBI formats. Each
                                    format is optimized for different reading devices and preferences.</p>
                            </div>
                            <div class="tab-pane fade" id="doi" role="tabpanel">
                                <p class="text-muted small">Each chapter has a unique DOI identifier for precise
                                    citation and academic tracking across different publications.</p>
                            </div>
                            <div class="tab-pane fade" id="orcid" role="tabpanel">
                                <p class="text-muted small">Open Researcher and Contributor ID. Connect your ORCID to
                                    track publications, verify authorship, and improve discoverability.</p>
                            </div>
                            <div class="tab-pane fade" id="dimensions" role="tabpanel">
                                <p class="text-muted small">Dimensions is a research analytics platform providing
                                    citation data, grant information, and publication metrics for comprehensive
                                    analysis.</p>
                            </div>
                            <div class="tab-pane fade" id="dictamenes" role="tabpanel">
                                <p class="text-muted small">Peer review reports and expert evaluations ensuring
                                    scientific quality and methodological rigor of the published work.</p>
                            </div>
                            <div class="tab-pane fade" id="verificacion" role="tabpanel">
                                <p class="text-muted small">Similarity detection system to verify originality and
                                    prevent plagiarism through advanced text comparison algorithms.</p>
                            </div>
                            <div class="tab-pane fade" id="metadatos" role="tabpanel">
                                <p class="text-muted small">Academic metadata including keywords, classifications,
                                    abstracts, and subject indexes for improved search and discovery.</p>
                            </div>
                            <div class="tab-pane fade" id="alertas" role="tabpanel">
                                <p class="text-muted small">Set up email alerts for new citations, similar articles, and
                                    updates related to this research work.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- metadados extendidos -->
            <div class="row">
                <div class="col-md-3">
                    <!-- Capitulos -->
                    Aqui van los capuitulos
                </div>
            </div>
        </div>



    </div>
</div>

<?php include('footer.php'); ?>