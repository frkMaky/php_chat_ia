<?php
require 'vendor/autoload.php';
use OpenAI;
include 'config.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$preguntas = [];
$respuestas = [];
$chat = [];

function mostrarChat($preguntas,$respuestas) {
    $longitud = sizeof($preguntas);
    $chat=[];
    for ($i=0;$i<$longitud;$i++){
        $chat[] = "<p class='pregunta'>P: ". $preguntas[$i]."</p>";
        $chat[] = "<p class='respuesta'>R: ". $respuestas[$i]."</p>";
    }
    return $chat;
}

try {

    $client = OpenAI::client(API_KEY);
    
} 
catch (Exception $e) {

    $response = "Ha ocurrido un error:\n {$e}";
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $prompt = $_POST['prompt'];
    $preguntas[] = $prompt;

    try {

        $response = $client->responses()->create([
            'model' => 'gpt-4o',
            'input' => $prompt,
            
        ]);
        $respuestas[] = $response->outputText;

    } catch (Exception $e) {
        $respuestas[] = "Ha ocurrido un error.";
    } finally {
        $chat = mostrarChat($preguntas, $respuestas);
    }

}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversa Conmigo</title>
    <link rel="stylesheet" href="./src/css/styles.css">
</head>
<body>

    <h1>Conversemos</h1>
    <form method="POST">
        <input type="text" name="prompt" placeholder="Escribe tu pregunta">
        <input type="submit" value="enviar">
    </form>
    <div class="respuestas">
        <?php
            foreach($chat as $c) {
                echo    $c;
            }
        ?>
    </div>
    
</body>
</html>

