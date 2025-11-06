<!DOCTYPE html>
<html lang="es">

    <?php
        $route = ".";
        $title = "Venta de Ropa Formal - Vallejos Technology S.A.C.";
        include("pages/template/header.php");
    ?>
    <body>
        <?php
            include("pages/template/menubar.php");
        ?>
        <div class="container mt-3 text-center">
            <header>
                <h1><i class="fab fa-salesforce"></i> <?=$title?></h1>
            </header>

            
            <div id="carouselVentas" class="carousel slide mt-4" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner rounded shadow">

                    <div class="carousel-item active">
                        <img src="<?=$route?>/images/CAMISA (1).jpeg" class="d-block w-100" alt="Camisa elegante">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                            <h5>CAMISA VALLEJOS</h5>
                            <p>Moda y estilo para toda ocasión.</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="<?=$route?>/images/CORBATA_1 (2).png" class="d-block w-100" alt="Corbata elegante">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                            <h5>CORBATAS VALLEJOS</h5>
                            <p>Completa tu look profesional.</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="<?=$route?>/images/MEDIA DE VESTIR.jpg" class="d-block w-100" alt="Medias de vestir">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                            <h5>MEDIAS VALLEJOS</h5>
                            <p>Comodidad y elegancia en cada paso.</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="<?=$route?>/images/MICHI_1 (1).png" class="d-block w-100" alt="Michi simpático">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                            <h5>MICHI VALLEJOS</h5>
                            <p>¡Un toque divertido para tu tienda!</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="<?=$route?>/images/TERNO (1).jpg" class="d-block w-100" alt="Terno elegante">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                            <h5>TERNO VALLEJOS</h5>
                            <p>Impresiona en cada reunión.</p>
                        </div>
                    </div>
                </div>

                
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselVentas" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselVentas" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>

                
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselVentas" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselVentas" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselVentas" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#carouselVentas" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#carouselVentas" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
            </div>
            

            <?php
                include("pages/template/footer.php");
            ?>
        </div>

        
        <style>
            .carousel-item img {
                width: 100%;
                height: 720px;
                max-width: 1280px;
                object-fit: cover;
                object-position: center;
                margin: 0 auto;
                border-radius: 15px;
            }

            
            .carousel-item {
                transition: transform 1s ease, opacity 1s ease;
            }
        </style>
    </body>
</html>
