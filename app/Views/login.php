<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <title>Login</title>

    <style>
        .password-display-toggle {
            bottom: 0.075rem;
            right: 0.075rem;

            background-color: #ffffff;
            border: none;
        }
    </style>
</head>

<body class="container d-flex justify-content-center align-items-center">
    <?php require __DIR__ . '/partials/header.php' ?>

    <main class="d-flex flex-column justify-content-center align-items-center gap-3">
        <h1>Login</h1>

        <?php
        require __DIR__ . '/utils/displayActionResultAlert.php';

        /* Only called when loginSuccessful is false (hence only specifying $failureMessage), 
            otherwise we redirect to dashboard */
        displayActionResultAlert($loginSuccessful, '', 'No account exists for provided credentials.');
        ?>

        <button class="btn text-primary text-decoration-underline d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#demoAccountCredentialsModal">
            Demo Account Credentials
        </button>

        <form method="post" action="/" class="d-flex flex-column gap-1">
            <label for="username">
                Username
            </label>
            <input type="text" name="username" id="username">

            <label class="d-flex flex-wrap gap-1 position-relative" for="password">
                Password
                <input class="w-100" type="password" name="password" id="password">

                <button type="button" class="d-flex align-items-center justify-content-center position-absolute password-display-toggle">
                    <img src="/assets/icons/visibility.svg" alt="toggle password display icon">
                </button>
            </label>

            <input class="btn btn-primary mt-3" type="submit" class="mt-3">
        </form>

        <div class='modal fade' id='demoAccountCredentialsModal' tabindex='-1' aria-labelledby='demoAccountCredentialsModalLabel' aria-hidden='true'>
            <div class='modal-dialog modal-dialog-centered'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h1 class='modal-title fs-5' id='saleItemsModalLabel-$salesCount'>Demo Account Credentials</h1>
                        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                    </div>
                    <div class='modal-body scroll-if-needed'>
                        <p>Login using below credentials:</p>
                        <ul>
                            <li>admin - adminpass</li>
                            <li>abdullah - pass1234</li>
                            <li>arslan - skater$$$</li>
                        </ul>
                    </div>
                    <div class='modal-footer'>
                        <button class='btn btn-primary text-white' data-bs-dismiss='modal'>Done</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/togglePasswordDisplay.js"></script>
</body>

</html>