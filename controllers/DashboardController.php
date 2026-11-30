<?php

namespace Controllers;

use Model\Usuario;
use MVC\Router;
use Model\Proyecto;

class DashboardController {
    public static function index(Router $router){
        session_start();
        isAuth();
        $id = $_SESSION['id'];
        $proyectos = Proyecto::belongsTo('propietarioId', $id);

        $router->render('dashboard/index',[
            'titulo' => 'Proyectos',
            'proyectos' => $proyectos,
        ]);
    }

    public static function crear_proyecto(Router $router){
        session_start();
        isAuth();
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $proyecto = new Proyecto($_POST);
            $alertas = $proyecto->validarProyecto();
            if(empty($alertas)){
                //generar una url unica
                $proyecto->url = md5(uniqid());
                $proyecto->propietarioId = $_SESSION['id'];
                $proyecto->guardar();

                header('Location: /proyecto?id=' . $proyecto->url);
            }
        }

        $router->render('dashboard/crear-proyecto',[
            'titulo' => 'Crear proyecto',
            'alertas'=> $alertas,
        ]);
    }

    public static function proyecto(Router $router){
        session_start();
        isAuth();
        $alertas = [];
        
        $token = $_GET['id'];
        if(!$token) header('Location: /dashboard');
        
        /** @var Proyecto $proyecto */
        $proyecto = Proyecto::where('url', $token);
        if($proyecto->propietarioId !== $_SESSION['id']){
            header('Location: /dashboard');
        }
        $router->render('dashboard/proyecto',[
            'titulo' => $proyecto->proyecto,
            'alertas'=> $alertas,
        ]);
    }

    public static function perfil(Router $router){
        session_start();
        isAuth();
        $usuario = Usuario::find($_SESSION['id']);
        if (!$usuario) {
            header('Location: /login');
            exit;
        }
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            /** @var Usuario $usuario */
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validar_perfil();
            if(empty($alertas)){
                $existeUsuario = Usuario::where('email', $usuario->email);
                if($existeUsuario && $usuario->id !== $existeUsuario->id){
                    Usuario::setAlerta('error','El mail ya está registrado');
                }
                else{
                    $usuario->guardar();
                    $_SESSION['nombre'] = $usuario->nombre;
                    Usuario::setAlerta('exito','Guardado correctamente');
                }
                
                $alertas = $usuario->getAlertas();
                //header('Location: /proyecto?id=' . $proyecto->url);
            }
        }

        $router->render('dashboard/perfil',[
            'titulo' => 'Perfil',
            'alertas'=> $alertas,
            'usuario' => $usuario,
        ]);
    }

    public static function cambiar_password(Router $router){
        session_start();
        isAuth();
        $usuario = Usuario::find($_SESSION['id']);
        if (!$usuario) {
            header('Location: /login');
            exit;
        }
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            /** @var Usuario $usuario */
            $usuario = Usuario::find($_SESSION['id']);
            $usuario->sincronizar($_POST);
            $alertas = $usuario->nuevo_password();

            if(empty($alertas)){
                $resultado = $usuario->comprobarPassword();

                if(!$resultado){
                    Usuario::setAlerta('error','El password no coincide');
                }

                else{
                    $usuario->password = $usuario->password_nuevo;
                    unset($usuario->password_nuevo);
                    unset($usuario->password_actual);
                    $usuario->hashPassword();
                    $resultado = $usuario->guardar();

                    if($resultado){
                        Usuario::setAlerta('exito','Password cambiado correctamente');
                    }
                }
                
                $alertas = $usuario->getAlertas();
                //header('Location: /proyecto?id=' . $proyecto->url);
            }
        }

        $router->render('dashboard/cambiar-password',[
            'titulo' => 'Cambiar password',
            'alertas'=> $alertas,
            
        ]);
    }
}