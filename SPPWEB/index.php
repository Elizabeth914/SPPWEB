<?php include('includes/header.php'); ?>

<div class="container">
    <div id="mainCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
        <img src="images/carousel1.jpg" class="d-block w-100" alt="Tecnología e innovación">
        <div class="carousel-caption d-none d-md-block">
            <h5>Innovación Tecnológica</h5>
            <p>Soluciones inteligentes para un mundo digital.</p>
        </div>
        </div>
        <div class="carousel-item">
        <img src="images/carousel2.jpg" class="d-block w-100" alt="Transformación digital">
        <div class="carousel-caption d-none d-md-block">
            <h5>Transformación Digital</h5>
            <p>Impulsamos tu empresa hacia el futuro.</p>
        </div>
        </div>
        <div class="carousel-item">
        <img src="images/carousel3.jpg" class="d-block w-100" alt="Soporte especializado">
        <div class="carousel-caption d-none d-md-block">
            <h5>Soporte Especializado</h5>
            <p>Contamos con un equipo experto a tu servicio.</p>
        </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
    </div>

    <section>
        <p>Somos una empresa dedicada a ofrecer soluciones tecnológicas modernas para tu negocio. 
    Nuestro compromiso es la innovación, calidad y servicio al cliente.</p>
    </section>    
  <div class="row">
    <div class="card col" style="width: 18rem;">
        <img src="images/card1.jpg" class="card-img-top" alt="...">
        <div class="card-body">
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
        </div>
    </div>

    <div class="card col" style="width: 18rem;">
        <img src="images/card2.jpg" class="card-img-top" alt="...">
        <div class="card-body">
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
        </div>
    </div>

    <div class="card col" style="width: 18rem;">
        <img src="images/card3.jpg" class="card-img-top" alt="...">
        <div class="card-body">
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
        </div>
    </div>    
  </div>
</div>

<?php include('includes/footer.php'); ?>
