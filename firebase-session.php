<?php
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/config/firebase.php';

use Kreait\Firebase\Factory;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);

    exit;
}

try {

    // Recibir token de Firebase
    $datos = json_decode(
        file_get_contents('php://input'),
        true
    );

    $idToken = $datos['idToken'] ?? '';

    if (!is_string($idToken) || empty($idToken)) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'No se recibió el token.'
        ]);

        exit;
    }

    // Conectar con Firebase Authentication
    $credenciales = getenv('FIREBASE_CREDENTIALS_JSON');

    if (!$credenciales) {
        throw new Exception(
            'No se encontraron las credenciales de Firebase.'
        );
    }

    $factory = (new Factory())
        ->withServiceAccount(
            json_decode($credenciales, true)
        );

    $firebaseAuth = $factory->createAuth();

    // Verificar autenticidad del token
    $verifiedToken = $firebaseAuth->verifyIdToken(
        $idToken,
        true
    );

    $uid = $verifiedToken->claims()->get('sub');

    $usuario = $firebaseAuth->getUser($uid);

    if ($usuario->disabled) {
        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'La cuenta está deshabilitada.'
        ]);

        exit;
    }

    // Conectar con Realtime Database
    $database = obtenerFirebaseDatabase();

    $referenciaUsuario = $database->getReference(
        'users/' . $uid
    );

    $perfil = $referenciaUsuario->getValue();

    // Crear únicamente los campos faltantes del perfil
    // sin modificar roles ni información existente
    $camposIniciales = [
        'nombre' => $usuario->displayName ?? 'Usuario',
        'correo' => $usuario->email ?? '',
        'avatar' => $usuario->photoUrl ?? 'logo2.png',
        'rol' => 'user'
    ];

    foreach ($camposIniciales as $campo => $valor) {

        $referenciaCampo = $referenciaUsuario
            ->getChild($campo);

        $database->runTransaction(
            function ($transaction) use (
                $referenciaCampo,
                $valor
            ) {
                $snapshot = $transaction->snapshot(
                    $referenciaCampo
                );

                if (!$snapshot->exists()) {
                    $transaction->set(
                        $referenciaCampo,
                        $valor
                    );
                }
            }
        );
    }

    // Recuperar el perfil actualizado
    $perfil = $referenciaUsuario->getValue();

    // Regenerar sesión por seguridad
    session_regenerate_id(true);

    // Crear sesión PHP
    $_SESSION['user_id'] = $uid;

    $_SESSION['user_name'] =
        $perfil['nombre']
        ?? $usuario->displayName
        ?? 'Usuario';

    $_SESSION['user_email'] =
        $usuario->email ?? '';

    $_SESSION['user_avatar'] =
        $perfil['avatar']
        ?? $usuario->photoUrl
        ?? 'logo2.png';

    // Respetar el rol existente en Firebase
    $_SESSION['user_rol'] =
        ($perfil['rol'] ?? '') === 'admin'
            ? 'admin'
            : 'user';

    echo json_encode([
        'success' => true,
        'message' => 'Sesión iniciada correctamente'
    ]);

} catch (FailedToVerifyToken $e) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Token de autenticación inválido.'
    ]);

} catch (Throwable $e) {

    error_log(
        'Error de sesión Firebase: ' . $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'No se pudo iniciar la sesión.'
    ]);
}