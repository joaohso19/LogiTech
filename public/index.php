<?php 
declare(strict_types=1);

# Carrega o Autoload PSR-4 gerado pelo Composer
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if(!file_exists($autoloadPath)){
    http_response_code(500);
    exit('Erro: execute o "composer dumo-autload" para gerar o Autoload.');
}

require_once $autoloadPath;

if(isset($_GET['url'])){
    $url = $_GET['url'];
} else{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
    $url = trim($uri, '/');
    if($url === ''){
        $url = 'chamado/index';
    }
}

$segmentos = explode('/', trim($url, '/'));

# Encontra o Nome Controller
$controllerNome = ucfirst($segmentos[0]) . 'Controller';

# Encontra o Método
$metodo = $segmentos[1] ?? 'index';

# Encontra o Parâmetro
$parametros = array_slice($segmentos, 2);

# Encontra o Arquivo
$caminhoArquivo = __DIR__ . "/../app/Controllers/{$controllerNome}.php";

# Valida os Controller, Método e Parâmetro
    if(class_exists($caminhoArquivo)){
        $controller = new $caminhoArquivo();
        if(method_exists($controller, $metodo)){
            call_user_func_array([$controller, $metodo], $parametros);
        } else{
            http_response_code(404);
            echo "<h1>Erro 404.</h1><p>Ação {$metodo} não encontrado no Controller.</p>";
        }
    } else{
        http_response_code(500);
        echo "<h1>Erro 500.</h1><p>Classe {$controllerNome} mal configurado.</p>";
    }
?>