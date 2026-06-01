<html>
  <head>
    <title>Vault</title>
    <style>
      body {
        background-image: linear-gradient(to left, cyan, yellow);
        font-family: arial;
        font-size:20px;
      }

      #container {
        display: flex;
        flex-direction: column;
        justify-content:center;
      }

      #container > * {
        align-self: center;
      }

      .big {
        font-size: 5em;
        font-style:italic;
      }
    </style>
  </head>
  <body>
    <div id="container">
      <h1>hi welcome to the thing</h1>
      <h3>now featuring <span class="big">WACKY</span> styling & insecure php because fuck this tbh</h3>
      <form action="download.php" method="GET">
        <input type="text" name="key" id="key">
        <select name="operation" id="operation">
          <option>Pull</option>
          <option>Download</option>
        </select>
        <input type="submit" name="submit" value="GO">
      </form>

      <?php
        if (isset($_GET['msg']))
        {
          echo '<h3>Download initiated</h3>';
        }
      ?>
    </div>
  </body>
</html>