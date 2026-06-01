<?php

header('Access-Control-Allow-Headers: GET');

if (!isset($_GET['submit']))
{
  exit(1);
}

$keyInput = $_GET['key'] ?? null;
$operation = $_GET['operation'] ?? null;

if (is_null($keyInput) || is_null($operation))
{
  echo "Invalid key or operation provided";
  exit(1);
}

if ($keyInput !== ($key = file_get_contents(__DIR__.'/KEY.txt')))
{
  echo "Key does not correspond to any available files";
  exit(1);
}

if ($key === 'NULL')
{
  echo "File was pulled";
  exit(1);
}

$path = __DIR__.'/content/video.mp4';

if (!is_file($path))
{
  echo "File no longer available";
  exit(1);
}

header('Content-Type: video/mp4');
header('Content-Disposition: attachment; filename=video.mp4');

echo file_get_contents($path);

if ($operation === 'Pull')
{
  file_put_contents(__DIR__.'/KEY.txt', 'NULL');
}
?>

<html>
  <head>
    <style>
      :root {
        font-family: arial;
      }
    </style>
  </head>
  <body>
    <div id="container">
      <a href="./index.php">try again</a>
    </div>
  </body>
</html>