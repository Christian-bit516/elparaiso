<!DOCTYPE html>
<html class="loading semi-dark-layout" lang="es" data-layout="semi-dark-layout" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
        <meta name="description" content="Vuexy admin is super flexible, powerful, clean & modern responsive bootstrap 4 admin template with unlimited possibilities.">
        <meta name="author" content="PIXINVENT">
        <title>Login - Smart Hotel PRO 306</title>
        <link rel="apple-touch-icon" href="http://localhost/sistema/elparaiso/public/app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="http://localhost/sistema/elparaiso/public/app-assets/images/ico/favicon.ico">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
        
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/vendors/css/vendors.min.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/vendors/css/extensions/toastr.min.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/bootstrap-extended.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/colors.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/components.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/themes/dark-layout.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/themes/semi-dark-layout.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/core/menu/menu-types/vertical-menu.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/app-assets/css/pages/authentication.css">
        <link rel="stylesheet" type="text/css" href="http://localhost/sistema/elparaiso/public/assets/css/style.css">
        
        <style>
            /* Base */
            .login-right-panel {
                background-color: #646b73 !important;
                min-height: 100vh;
                margin: 0;
            }
            .login-title {
                color: #ffffff;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
                line-height: 1.2;
            }
            .login-subtitle {
                color: #ffffff;
                text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
            }
            .login-label {
                color: #ffffff;
                font-size: 1.1rem;
            }
            .login-input {
                color: #333 !important;
                background-color: #f5f5f5 !important;
                padding: 10px 15px;
                font-size: 1.1rem;
            }
            .login-btn {
                padding: 12px 0;
                font-size: 1.3rem;
                border-radius: 8px;
                background-color: #007bff;
                border-color: #007bff;
                color: white;
                font-weight: bold;
                transition: all 0.3s;
            }
            .login-btn:hover { background-color: #0056b3; }

            /* Desktop */
            @media (min-width: 992px) {
                .custom-brand-logo {
                    position: absolute;
                    top: 2rem;
                    left: 2rem;
                    z-index: 10;
                }
                .custom-brand-logo img { max-width: 180px; }
                .login-title { font-size: 2.8rem; }
                .login-subtitle { font-size: 1.4rem; }
            }

            /* Celulares y Tablets */
            @media (max-width: 991.98px) {
                /* REGLA CRÍTICA: Fuerza el color de fondo en TODAS las capas base de la página */
                html, body, body.blank-page, .app-content, .content-wrapper, .content-body, .auth-wrapper, .auth-cover, .auth-inner {
                    background-color: #646b73 !important;
                    height: 100% !important;
                    min-height: 100vh !important;
                }
                
                .custom-brand-logo {
                    position: absolute;
                    top: 3rem;
                    left: 0;
                    right: 0;
                    margin: 0 auto !important;
                    display: flex;
                    justify-content: center;
                    width: 100%;
                    z-index: 10;
                }
                .custom-brand-logo img { max-width: 170px; }
                
                .form-mobile-wrapper {
                    margin-top: 8rem; /* Separa el formulario del logo */
                    padding-bottom: 2rem; /* Da aire al final para que no pegue abajo */
                }
                
                .login-title { font-size: 2.2rem; }
                .login-subtitle { font-size: 1.15rem; }
            }
        </style>
    </head>
    
    <body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="blank-page">
        <div class="app-content content p-0 m-0">
            <div class="content-overlay"></div>
            <div class="header-navbar-shadow"></div>
            <div class="content-wrapper p-0 m-0">
                <div class="content-body p-0 m-0">
                    <div class="auth-wrapper auth-cover">
                        <div class="auth-inner row m-0">
                            
                            <a class="brand-logo custom-brand-logo" href="javascript:void(0);">
                                <img src="./img/logo.png" alt="Logo" class="img-fluid no-border">
                            </a>
                            
                            <div class="d-none d-lg-flex col-lg-8 align-items-center p-0" style="min-height: 100vh;">
                                <div class="w-100 d-lg-flex align-items-center justify-content-center" style="height: 100%;">
                                    <img src="./img/fondo.png" alt="Fondo" style="width: 100%; height: 100%; object-fit: cover;"/>
                                </div>
                            </div>
                            
                            <div class="d-flex col-12 col-lg-4 align-items-center px-2 p-lg-5 login-right-panel">
                                <div class="col-12 col-sm-8 col-md-6 col-lg-12 px-xl-2 mx-auto form-mobile-wrapper">
                                    
                                    <h2 class="card-title fw-bold mb-1 login-title">
                                        ¡ Bienvenido a <br>
                                        Smart Hotel PRO 306 ! 👋
                                    </h2>
                                    
                                    <p class="card-text mb-3 login-subtitle">
                                        Inicie sesión con su cuenta y comience la aventura
                                    </p>
                                    
                                    <div class="auth-login-form mt-2">
                                        <div class="mb-2">
                                            <label class="form-label login-label">Usuario</label>
                                            <input class="form-control login-input" id="login-user" type="text" placeholder="admin@example.com" autofocus tabindex="1"/>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label login-label">Contraseña</label>
                                                <a href="#">
                                                    <small class="text-white" style="font-size: 0.95rem; text-decoration: underline;">¿Olvidó su contraseña?</small>
                                                </a>
                                            </div>
                                            <div class="input-group input-group-merge form-password-toggle">
                                                <input class="form-control form-control-merge login-input" id="login-password" type="password" placeholder="············" tabindex="2"/>
                                                <span class="input-group-text cursor-pointer bg-white">
                                                    <i data-feather="eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-2 mt-2">
                                            <div class="form-check">
                                                <input class="form-check-input" id="remember-me" type="checkbox" tabindex="3" style="width: 1.2rem; height: 1.2rem; margin-top: 0.2rem; cursor: pointer;"/>
                                                <label class="form-check-label login-label ms-50 cursor-pointer" for="remember-me">Recordarme</label>
                                            </div>
                                        </div>
                                        
                                        <button class="btn w-100 mt-2 login-btn" id="login-login" tabindex="4">
                                            Iniciar sesión
                                        </button>
                                    </div>

                                </div>
                            </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        
        <script src="http://localhost/sistema/elparaiso/application/core/Functions.js"></script>
        <script src="http://localhost/sistema/elparaiso/application/config/Config.js"></script>
        <script src="http://localhost/sistema/elparaiso/public/app-assets/vendors/js/vendors.min.js"></script>
        <script src="http://localhost/sistema/elparaiso/public/app-assets/vendors/js/extensions/toastr.min.js"></script>
        <script src="http://localhost/sistema/elparaiso/public/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
        <script src="http://localhost/sistema/elparaiso/public/app-assets/js/core/app-menu.js"></script>
        <script src="http://localhost/sistema/elparaiso/public/app-assets/js/core/app.js"></script>
        <script src="http://localhost/sistema/elparaiso/application/views/login/js/index.js"></script>
        
        <script>
            $(window).on('load', function() {
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            })
        </script>
    </body>
</html>