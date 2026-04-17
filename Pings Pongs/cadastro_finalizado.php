<?php
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];
$celular = $_POST['celular'];
$mensagem = $_POST['mensagem'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Finalizado</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- CSS -->
    <link rel="stylesheet" href="styles.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- jQuery Mask -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

    <!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <!-- GLTF Loader -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.128/examples/js/loaders/GLTFLoader.js"></script>

</head>

<body>

    <nav class="navbar navbar-dark navbar-expand-lg py-3 fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="index.php">🏓 ProTableTennis</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto fs-5">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="index.php">
                            <i class="bi bi-house"></i> Início
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="#cadastro_finalizado">
                            <i class="bi bi-journal-text"></i> Cadastro
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="cadastro_finalizado" class="container mt-5">

        <h2 class="text-center fw-bold mb-4">Cadastro realizado com sucesso!</h2>

        <br>

        <div class="row g-4">

            <div class="col-md-5 mx-auto">
                <div class="p-4 rounded comentario-card">

                    <h4 class="text-center mb-4">Seus Dados</h4>

                    <hr>

                    <div class="mb-3">
                        <strong style="width: 120px;">Nome:</strong>
                        <div> <?php echo $nome; ?> </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong style="width: 120px;">CPF:</strong>
                        <div> <?php echo $cpf; ?> </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong style="width: 120px;">Email:</strong>
                        <div> <?php echo $email; ?> </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong style="width: 120px;">Celular:</strong>
                        <div> <?php echo $celular; ?> </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong style="width: 120px;">Mensagem:</strong>
                        <div> <?php echo $mensagem; ?> </div>
                    </div>

                </div>

            </div>

    </section>

    <footer class="text-light py-5 text-center">
        <h3 class="fw-bold mb-3">🏓 ProTableTennis</h3>

        <p>Email: contatoprotabletennis@gmail.com</p>
        <p>Whatsapp: (13) 99708-0216</p>

        <div class="d-flex justify-content-center gap-4 fs-3 my-3">
            <a href="#" class="text-light"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-light"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-light"><i class="bi bi-youtube"></i></a>
        </div>

        <p class="mt-4 mb-0">&copy; 2025 ProTableTennis • Todos os direitos reservados.</p>
    </footer>

</body>

</html>