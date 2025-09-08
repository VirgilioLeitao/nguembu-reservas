<?php

include 'components/connect.php';


if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   setcookie('user_id', create_unique_id(), time() + 60*60*24*30, '/');
   header('location:index.php');
}

if(isset($_POST['check'])){

   $check_in = $_POST['check_in'];
   $check_in = filter_var($check_in, FILTER_SANITIZE_STRING);

   $total_rooms = 0;

   $check_bookings = $conn->prepare("SELECT * FROM `bookings` WHERE check_in = ?");
   $check_bookings->execute([$check_in]);

   while($fetch_bookings = $check_bookings->fetch(PDO::FETCH_ASSOC)){
      $total_rooms += $fetch_bookings['rooms'];
   }

   // if the hotel has total 30 rooms 
   if($total_rooms >= 30){
      $warning_msg[] = 'rooms are not available';
   }else{
      $success_msg[] = 'rooms are available';
   }

}

if(isset($_POST['book'])){

   $booking_id = create_unique_id();
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $rooms = $_POST['rooms'];
   $rooms = filter_var($rooms, FILTER_SANITIZE_STRING);
   $check_in = $_POST['check_in'];
   $check_in = filter_var($check_in, FILTER_SANITIZE_STRING);
   $check_out = $_POST['check_out'];
   $check_out = filter_var($check_out, FILTER_SANITIZE_STRING);
   $adults = $_POST['adults'];
   $adults = filter_var($adults, FILTER_SANITIZE_STRING);
   $childs = $_POST['childs'];
   $childs = filter_var($childs, FILTER_SANITIZE_STRING);

   $total_rooms = 0;

   $check_bookings = $conn->prepare("SELECT * FROM `bookings` WHERE check_in = ?");
   $check_bookings->execute([$check_in]);

   while($fetch_bookings = $check_bookings->fetch(PDO::FETCH_ASSOC)){
      $total_rooms += $fetch_bookings['rooms'];
   }

   if($total_rooms >= 30){
      $warning_msg[] = 'rooms are not available';
   }else{

      $verify_bookings = $conn->prepare("SELECT * FROM `bookings` WHERE user_id = ? AND name = ? AND email = ? AND number = ? AND rooms = ? AND check_in = ? AND check_out = ? AND adults = ? AND childs = ?");
      $verify_bookings->execute([$user_id, $name, $email, $number, $rooms, $check_in, $check_out, $adults, $childs]);

      if($verify_bookings->rowCount() > 0){
         $warning_msg[] = 'room booked alredy!';
      }else{
         $book_room = $conn->prepare("INSERT INTO `bookings`(booking_id, user_id, name, email, number, rooms, check_in, check_out, adults, childs) VALUES(?,?,?,?,?,?,?,?,?,?)");
         $book_room->execute([$booking_id, $user_id, $name, $email, $number, $rooms, $check_in, $check_out, $adults, $childs]);
         $success_msg[] = 'room booked successfully!';
      }

   }

}

if(isset($_POST['send'])){

   $id = create_unique_id();
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $message = $_POST['message'];
   $message = filter_var($message, FILTER_SANITIZE_STRING);

   $verify_message = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
   $verify_message->execute([$name, $email, $number, $message]);

   if($verify_message->rowCount() > 0){
      $warning_msg[] = 'message sent already!';
   }else{
      $insert_message = $conn->prepare("INSERT INTO `messages`(id, name, email, number, message) VALUES(?,?,?,?,?)");
      $insert_message->execute([$id, $name, $email, $number, $message]);
      $success_msg[] = 'message send successfully!';
   }

}


?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="styles.css" />
    <title>Risort Nguembu | Virgilio Leitao</title>
  </head>
  <body>

  
  <!-- home section starts  -->
    <header class="header">
      <nav>
        <div class="nav__bar">
          <div class="logo">
            <a href="#"><img src="assets/logo-nguembu.png" alt="logo" /></a>
          </div>
          <div class="nav__menu__btn" id="menu-btn">
            <i class="ri-menu-line"></i>
          </div>
        </div>
        <ul class="nav__links" id="nav-links">
          <li><a href="#home">Home</a></li>
          <li><a href="#sobre">Sobre</a></li>
          <li><a href="#servico">Serviço</a></li>
          <li><a href="#explorar">Explorar</a></li>
          <li><a href="#contacto">Contacto</a></li>
          <?php include 'components/user_header.php'; ?> <!-- Inclui o conteúdo do user_header.php -->
        </ul>
        <button class="btn nav__btn">Reservar</button>
      </nav>
      <div class="section__container header__container" id="home">
        <p>Simples - Unico - Amigavel</p>
        <h1>Sinta-se Em Casa<br />No Nosso <span>Resort</span>.</h1>
      </div>
    </header>
<!-- home section ends -->

    <!-- availability section starts  -->


    <section class="section__container checkin__container" id="availability">
   <form action="" method="post">
      <div class="form__header">
         <h3>Verificar Disponibilidade</h3>
         <p>Preencha todos os campos obrigatórios <span>*</span></p>
      </div>
      <div class="form__grid">
         <div class="form__group">
            <label for="check_in">Check In <span>*</span></label>
            <input type="date" id="check_in" name="check_in" class="input" required>
         </div>
         <div class="form__group">
            <label for="check_out">Check Out <span>*</span></label>
            <input type="date" id="check_out" name="check_out" class="input" required>
         </div>
         <div class="form__group">
            <label for="adults">Adultos <span>*</span></label>
            <select id="adults" name="adults" class="input" required>
               <option value="1">1 adulto</option>
               <option value="2">2 adultos</option>
               <option value="3">3 adultos</option>
               <option value="4">4 adultos</option>
               <option value="5">5 adultos</option>
               <option value="6">6 adultos</option>
            </select>
         </div>
         <div class="form__group">
            <label for="childs">Crianças <span>*</span></label>
            <select id="childs" name="childs" class="input" required>
               <option value="0">0 criança</option>
               <option value="1">1 criança</option>
               <option value="2">2 crianças</option>
               <option value="3">3 crianças</option>
               <option value="4">4 crianças</option>
               <option value="5">5 crianças</option>
               <option value="6">6 crianças</option>
            </select>
         </div>
         <div class="form__group">
            <label for="rooms">Quartos <span>*</span></label>
            <select id="rooms" name="rooms" class="input" required>
               <option value="1">1 quarto</option>
               <option value="2">2 quartos</option>
               <option value="3">3 quartos</option>
               <option value="4">4 quartos</option>
               <option value="5">5 quartos</option>
               <option value="6">6 quartos</option>
            </select>
         </div>
      </div>
      <div class="form__actions">
         <input type="submit" value="Verificar Disponibilidade" name="check" class="btn">
      </div>
   </form>
</section>

<!-- availability section ends -->

    
<!-- sobre section ends -->    
<section class="section__container sobre__container" id="sobre">
      <div class="sobre__image">
        <img src="assets/img7.jpg" alt="sobre" />
      </div>
      <div class="sobre__content">
        <p class="section__subheader">SOBRE NOS</p>
        <h2 class="section__header">As Melhores Ferias Começam Aqui!</h2>
        <p class="section__description">
            Com um foco em acomodações de qualidade, experiências
            personalizadas e reservas sem complicações,
            a nossa plataforma dedica-se a garantir
            que cada viajante embarque nas suas férias
            de sonho com confiança e entusiasmo.
        </p>
        <div class="sobre__btn">
          <button class="btn">Ler Mais</button>
        </div>
      </div>
    </section>

    <section class="section__container room__container">
      <p class="section__subheader">Nossos Bangalos e Quartos</p>
      <h2 class="section__header">O Tempo De Descanso Mais Memorável Começa Aqui..</h2>
      <div class="room__grid">
        <div class="room__card">
          <div class="room__card__image">
            <img src="assets/img5.jpg" alt="room" />
            <div class="room__card__icons">
              <span><i class="ri-heart-fill"></i></span>
              <span><i class="ri-paint-fill"></i></span>
              <span><i class="ri-shield-star-line"></i></span>
            </div>
          </div>
          <div class="room__card__details">
            <h4>T1 - CAMAS INDIVIDUAIS</h4>
            <p>
                Aproveite o luxo com vistas deslumbrantes do oceano a partir do seu T1 privado para 2. 
            </p>
            <h5>Apartir De <span>€80/noite</span></h5>
            <button class="btn" id="reserve-btn-1">Reservar Agora</button>
          </div>
        </div>
        <div class="room__card">
          <div class="room__card__image">
            <img src="assets/room-2.jpg" alt="room" />
            <div class="room__card__icons">
              <span><i class="ri-heart-fill"></i></span>
              <span><i class="ri-paint-fill"></i></span>
              <span><i class="ri-shield-star-line"></i></span>
            </div>
          </div>
          <div class="room__card__details">
            <h4>Quarto De Luxo Vista Para Mar</h4>
            <p>
                Aproveite o luxo com vistas deslumbrantes do oceano a partir da sua suíte privada.
            </p>
            <h5>Apartir De <span>€80/noite</span></h5>
            <button class="btn" id="reserve-btn-2">Reservar Agora</button>
          </div>
        </div>
        <div class="room__card">
          <div class="room__card__image">
            <img src="assets/img6.jpg" alt="room" />
            <div class="room__card__icons">
              <span><i class="ri-heart-fill"></i></span>
              <span><i class="ri-paint-fill"></i></span>
              <span><i class="ri-shield-star-line"></i></span>
            </div>
          </div>
          <div class="room__card__details">
            <h4>T1 - CAMA CASAL</h4>
            <p>
                Espaçoso e convidativo, perfeito para criar memórias queridas com seus entes queridos.
            </p>
            <h5>Apartir De <span>€80/noite</span></h5>
            <button class="btn" id="reserve-btn-3">Reservar Agora</button>
          </div>
        </div>
      </div>
    </section>

      <!-- sobre section end -->

    <!-- reservation section starts -->

    <section class="section__container checkin__container" id="reservation" style="max-width: 400px; margin: 0 auto;">
   <form action="" method="post">
      <div class="form__header" style="text-align: center;">
         <h3>Faça uma Reserva</h3>
         <p>Preencha todos os campos obrigatórios <span>*</span></p>
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="name">Seu Nome <span>*</span></label>
         <input type="text" id="name" name="name" maxlength="50" required placeholder="Digite seu nome" class="input" style="width: 100%;">
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="email">Seu Email <span>*</span></label>
         <input type="email" id="email" name="email" maxlength="50" required placeholder="Digite seu email" class="input" style="width: 100%;">
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="number">Seu Telefone <span>*</span></label>
         <input type="number" id="number" name="number" maxlength="10" min="0" max="9999999999" required placeholder="Digite seu telefone" class="input" style="width: 100%;">
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="rooms">Quartos <span>*</span></label>
         <select id="rooms" name="rooms" class="input" style="width: 100%;" required>
            <option value="1">1 quarto</option>
            <option value="2">2 quartos</option>
            <option value="3">3 quartos</option>
            <option value="4">4 quartos</option>
            <option value="5">5 quartos</option>
            <option value="6">6 quartos</option>
         </select>
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="check_in">Check In <span>*</span></label>
         <input type="date" id="check_in" name="check_in" class="input" style="width: 100%;" required>
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="check_out">Check Out <span>*</span></label>
         <input type="date" id="check_out" name="check_out" class="input" style="width: 100%;" required>
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="adults">Adultos <span>*</span></label>
         <select id="adults" name="adults" class="input" style="width: 100%;" required>
            <option value="1">1 adulto</option>
            <option value="2">2 adultos</option>
            <option value="3">3 adultos</option>
            <option value="4">4 adultos</option>
            <option value="5">5 adultos</option>
            <option value="6">6 adultos</option>
         </select>
      </div>
      <div class="form__group" style="margin-bottom: 15px;">
         <label for="childs">Crianças <span>*</span></label>
         <select id="childs" name="childs" class="input" style="width: 100%;" required>
            <option value="0">0 criança</option>
            <option value="1">1 criança</option>
            <option value="2">2 crianças</option>
            <option value="3">3 crianças</option>
            <option value="4">4 crianças</option>
            <option value="5">5 crianças</option>
            <option value="6">6 crianças</option>
         </select>
      </div>
      <div class="form__actions" style="text-align: center;">
         <input type="submit" value="Reservar Agora" name="book" class="btn" style="width: 100%;">
      </div>
   </form>
</section>

<!-- reservation section ends -->

<!-- servico section start -->
<section class="servico" id="servico">
        <div class="section__container servico__container">
          <div class="servico__content">
            <p class="section__subheader">SERVIÇO</p>
            <h2 class="section__header">Esforce-se Apenas Para O Melhor.</h2>
            <ul class="servico__list">
              <li>
                <span><i class="ri-shield-star-line"></i></span>
                Segurança de Alta Qualidade
              </li>
              <li>
                <span><i class="ri-24-hours-line"></i></span>
                Serviço de Quarto 24 Horas
              </li>
              <li>
                <span><i class="ri-headphone-line"></i></span>
                Sala de Reuniões
              </li>
              <li>
                <span><i class="ri-map-2-line"></i></span>
                Suporte ao Guia Turístico
              </li>
            </ul>
          </div>
        </div>
      </section>

    <section class="section__container banner__container">
      <div class="banner__content">
        <div class="banner__card">
          <h4>10+</h4>
          <p>Propriedades Disponíveis</p>
        </div>
        <div class="banner__card">
          <h4>350+</h4>
          <p>Reservas Concluídas</p>
        </div>
        <div class="banner__card">
          <h4>600+</h4>
          <p>Clientes Satisfeitos</p>
        </div>
      </div>
    </section>

    <section class="explorar" id="explorar">
      <p class="section__subheader">EXPLORAR</p>
      <h2 class="section__header">O Que Tem De Novo Hoje.</h2>
      <div class="explorar__bg">
        <div class="explorar__content">
          <p class="section__description">10th Fevereiro 2024</p>
          <h4>Um Novo Menu Está Disponível Em Nosso Resort.</h4>
          <button class="btn">Continue</button>
        </div>
      </div>
    </section>

<!-- servico section ends -->

<!-- contact section starts  -->

<section class="contact" id="contacto">

  <div class="row">

    <form id="contactForm" class="booking__form">
      <h3>Entre Em Contacto Connosco!</h3>
      <div class="input__group">
        <span><i class="ri-user-fill"></i></span>
        <div>
          <label for="name">Nome</label>
          <input type="text" id="name" name="name" required maxlength="50" placeholder="Digite seu nome" class="box">
        </div>
      </div>
      <div class="input__group">
        <span><i class="ri-mail-fill"></i></span>
        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required maxlength="50" placeholder="Digite seu email" class="box">
        </div>
      </div>
      <div class="input__group">
        <span><i class="ri-phone-fill"></i></span>
        <div>
          <label for="number">Número</label>
          <input type="number" id="number" name="number" required maxlength="10" min="0" max="9999999999" placeholder="Digite seu número" class="box">
        </div>
      </div>
      <div class="input__group">
        <span><i class="ri-message-fill"></i></span>
        <div>
          <label for="message">Mensagem</label>
          <textarea id="message" name="message" class="box" required maxlength="1000" placeholder="Digite sua mensagem" cols="30" rows="10"></textarea>
        </div>
      </div>
      <input type="submit" value="Enviar" class="btn">
    </form>
</section>

<!-- contact section ends -->



<!-- footer section start -->
<footer class="footer" id="contacto">
      <div class="section__container footer__container">
        <div class="footer__col">
          <div class="logo">
            <a href="#home"><img src="assets/logo-nguembu.png" alt="logo" /></a>
          </div>
          <p class="section__description">
            Descubra um mundo de conforto, luxo e aventura enquanto 
            explora a nossa seleção cuidadosamente escolhida de hotéis,
            tornando cada momento da sua escapadela verdadeiramente extraordinário.
          </p>
          <button class="btn" id="reserve-btn-4">Reservar Agora</button>
        </div>
        <div class="footer__col">
          <h4>LINKS RAPIDOS</h4>
          <ul class="footer__links">
            <li><a href="#">Navegar Pelos Destinos</a></li>
            <li><a href="#">Ofertas E Pacotes Especiais</a></li>
            <li><a href="#">Tipos De Quartos e Comodidades</a></li>
            <li><a href="#">Avaliações e Reviws de Clientes</a></li>
            <li><a href="#">Dicas e Guias de Viagem</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h4>NOSSOS SERVIÇOS</h4>
          <ul class="footer__links">
            <li><a href="#">Assistência</a></li>
            <li><a href="#">Opções Flexiveis de Reserva></li>
            <li><a href="#">De Transporte Do Aeroporto</a></li>
            <li><a href="#">Bem-Estrar e Recreação</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h4>CONTACT-NOS</h4>
          <h4>Via Email ou Redes Sociais</h4>
          <ul class="footer__links">
            <li><a href="#">geral@nguembu.com</a></li>
          </ul>
          <div class="footer__socials">
            <a href="#"><img src="assets/facebook.png" alt="facebook" /></a>
            <a href="#"><img src="assets/instagram.png" alt="instagram" /></a>
            <a href="#"><img src="assets/youtube.png" alt="youtube" /></a>
            <a href="#"><img src="assets/twitter.png" alt="twitter" /></a>
          </div>
        </div>
      </div>

      <div class="footer__bar">
        Copyright © 2024 Web Design Virgilio. All rights reserved.
      </div>
    </footer>

    <!-- footer section ends -->

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="main.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>


    <form action="process_reservation.php" method="post">
      <!-- Mantenha os campos existentes -->
    </form>

    <script>
      // Função para rolar suavemente até a seção de reserva
      function scrollToReservation() {
        document.getElementById('reservation').scrollIntoView({ behavior: 'smooth' });
      }
    
      // Adiciona o evento de clique a cada botão "Reservar Agora"
      document.getElementById('reserve-btn-1').addEventListener('click', scrollToReservation);
      document.getElementById('reserve-btn-2').addEventListener('click', scrollToReservation);
      document.getElementById('reserve-btn-3').addEventListener('click', scrollToReservation);
    
      // Adiciona o evento de clique ao botão na navegação
      document.querySelector('.nav__btn').addEventListener('click', scrollToReservation);
    
      // Adiciona o evento de clique ao botão no footer
      document.querySelector('.footer .btn').addEventListener('click', scrollToReservation);
    </script>



<script>
  document.querySelector('form').addEventListener('submit', function(e) {
      var checkIn = new Date(document.getElementById('check_in').value);
      var checkOut = new Date(document.getElementById('check_out').value);
  
      if (checkOut <= checkIn) {
          e.preventDefault();
          alert('A data de check-out deve ser posterior à data de check-in.');
      }
  });
  </script>



<?php include 'components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<?php include 'components/message.php'; ?>


  </body>
</html>
