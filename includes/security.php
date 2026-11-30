<<<<<<< HEAD

<?php
// Security and authentication utilities.
// Include config.php before this file.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

=======
<?php
// Security and authentication utilities. Include config.php before this file.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
>>>>>>> origin/main
function sanitizeInput($data)
{
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
<<<<<<< HEAD

    return trim((string)$data);
}

=======
    return trim((string)$data);
}
>>>>>>> origin/main
function generateCSRFToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
<<<<<<< HEAD

    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token)
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="'
        . e(generateCSRFToken()) . '">';
}

=======
    return $_SESSION['csrf_token'];
}
function verifyCSRFToken($token)
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}
function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="' . e(generateCSRFToken()) . '">';
}
>>>>>>> origin/main
function requireCSRF()
{
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('CSRF validation failed. Refresh and retry.');
    }
}
<<<<<<< HEAD

=======
>>>>>>> origin/main
function registerUser($pdo, $data)
{
    $name = sanitizeInput($data['name'] ?? '');
    $email = sanitizeInput($data['email'] ?? '');
    $password = $data['password'] ?? '';
<<<<<<< HEAD

    if (
        strlen($name) < 2 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {
        throw new InvalidArgumentException(
            'Invalid registration details.'
        );
    }

    $st = $pdo->prepare(
        'INSERT INTO users(name,email,password_hash) VALUES(?,?,?)'
    );

    $st->execute([
        $name,
        $email,
        password_hash($password, PASSWORD_DEFAULT)
    ]);

    return (int)$pdo->lastInsertId();
}

function loginUser($pdo, $credentials)
{
    $st = $pdo->prepare(
        'SELECT id,name,email,password_hash,role
         FROM users WHERE email=?'
    );

    $st->execute([
        sanitizeInput($credentials['email'] ?? '')
    ]);

    $u = $st->fetch();

    if (
        !$u ||
        !password_verify(
            $credentials['password'] ?? '',
            $u['password_hash']
        )
    ) {
        return false;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = (int)$u['id'];
    $_SESSION['user_name'] = $u['name'];
    $_SESSION['role'] = $u['role'] ?? 'user';

    return $u;
}

function checkAdminRole()
{
    if (
        !logged_in() ||
        ($_SESSION['role'] ?? 'user') !== 'admin'
    ) {
=======
    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) throw new InvalidArgumentException('Invalid registration details.');
    $st = $pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)');
    $st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    return (int)$pdo->lastInsertId();
}
function loginUser($pdo, $credentials)
{
    $st = $pdo->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=?');
    $st->execute([sanitizeInput($credentials['email'] ?? '')]);
    $u = $st->fetch();
    if (!$u || !password_verify($credentials['password'] ?? '', $u['password_hash'])) return false;
    session_regenerate_id(true);
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['user_name'] = $u['name'];
    $_SESSION['role'] = $u['role'];
    return $u;
}
function checkAdminRole()
{
    if (!logged_in() || ($_SESSION['role'] ?? 'user') !== 'admin') {
>>>>>>> origin/main
        http_response_code(403);
        exit('403 Forbidden — admin access required.');
    }
}
<<<<<<< HEAD

// Get JWT secret from environment or config constant.
function getJWTSecret()
{
    $secret = getenv('WANDERLY_JWT_SECRET');

    if (!$secret && defined('WANDERLY_JWT_SECRET')) {
        $secret = WANDERLY_JWT_SECRET;
    }

    if (!$secret || strlen($secret) < 32) {
        throw new RuntimeException(
            'JWT secret is missing or too short.'
        );
    }

    return $secret;
}

function createJWT($userId, $role = 'user', $ttl = 3600)
{
    $secret = getJWTSecret();

    $b64 = function ($v) {
        return rtrim(
            strtr(base64_encode($v), '+/', '-_'),
            '='
        );
    };

    $head = $b64(json_encode([
        'typ' => 'JWT',
        'alg' => 'HS256'
    ]));

    $payload = $b64(json_encode([
        'sub' => (int)$userId,
        'role' => $role,
        'iat' => time(),
        'exp' => time() + $ttl
    ]));

    $sig = $b64(
        hash_hmac(
            'sha256',
            "$head.$payload",
            $secret,
            true
        )
    );

    return "$head.$payload.$sig";
}

function verifyToken($token)
{
    if (!$token) {
        return false;
    }

    try {
        $secret = getJWTSecret();
    } catch (RuntimeException $e) {
        return false;
    }

    $parts = explode('.', $token);

    if (count($parts) !== 3) {
        return false;
    }

    [$h, $p, $s] = $parts;

    $expected = rtrim(
        strtr(
            base64_encode(
                hash_hmac(
                    'sha256',
                    "$h.$p",
                    $secret,
                    true
                )
            ),
            '+/',
            '-_'
        ),
        '='
    );

    if (!hash_equals($expected, $s)) {
        return false;
    }

    $payload = json_decode(
        base64_decode(strtr($p, '-_', '+/')),
        true
    );

    if (
        !$payload ||
        !isset($payload['exp']) ||
        $payload['exp'] < time()
    ) {
        return false;
    }

    return $payload;
}

=======
function createJWT($userId, $role = 'user', $ttl = 3600)
{
    $secret = getenv('WANDERLY_JWT_SECRET');
    if (!$secret || strlen($secret) < 32) throw new RuntimeException('Set WANDERLY_JWT_SECRET to a random secret of at least 32 characters.');
    $b64 = function ($v) {
        return rtrim(strtr(base64_encode($v), '+/', '-_'), '=');
    };
    $head = $b64(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
    $payload = $b64(json_encode(['sub' => (int)$userId, 'role' => $role, 'iat' => time(), 'exp' => time() + $ttl]));
    $sig = $b64(hash_hmac('sha256', "$head.$payload", $secret, true));
    return "$head.$payload.$sig";
}
function verifyToken($token)
{
    $secret = getenv('WANDERLY_JWT_SECRET');
    if (!$secret || !$token) return false;
    $parts = explode('.', $token);
    if (count($parts) !== 3) return false;
    [$h, $p, $s] = $parts;
    $expected = rtrim(strtr(base64_encode(hash_hmac('sha256', "$h.$p", $secret, true)), '+/', '-_'), '=');
    if (!hash_equals($expected, $s)) return false;
    $payload = json_decode(base64_decode(strtr($p, '-_', '+/')), true);
    if (!$payload || ($payload['exp'] ?? 0) < time()) return false;
    return $payload;
}
>>>>>>> origin/main
function tokenUser()
{
    $h = '';

    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $h = $_SERVER['HTTP_AUTHORIZATION'];
    } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $h = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    } elseif (function_exists('getallheaders')) {
        $headers = getallheaders();
<<<<<<< HEAD

        $h = $headers['Authorization']
            ?? $headers['authorization']
            ?? '';
=======
        $h = $headers['Authorization'] ?? $headers['authorization'] ?? '';
>>>>>>> origin/main
    }

    if (preg_match('/Bearer\s+(.+)/i', $h, $m)) {
        return verifyToken(trim($m[1]));
    }

    return false;
}
<<<<<<< HEAD

function requireToken()
{
    $u = tokenUser();

=======
function requireToken()
{
    $u = tokenUser();
>>>>>>> origin/main
    if (!$u) {
        http_response_code(401);
        exit('Unauthorized');
    }
<<<<<<< HEAD

    return $u;
}

function checkAdminToken()
{
    $u = requireToken();

=======
    return $u;
}
function checkAdminToken()
{
    $u = requireToken();
>>>>>>> origin/main
    if (($u['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Forbidden');
    }
<<<<<<< HEAD

=======
>>>>>>> origin/main
    return $u;
}
