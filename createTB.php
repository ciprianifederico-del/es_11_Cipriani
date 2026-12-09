<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        echo "<form action='messageDB.php' method='post'><label>nameTB <br> <input type='text'name='nomeTB'></label> <br>";
        echo "<label>nameRecord <br> <input type='text'name='nomeR'></label> <br>";
        echo "<label>type <select>";
        echo "<option value='INT'>INT</option>";
        echo "<option value='VARCHAR'>VARCHAR</option>";
        echo "<option value='BIT'>BIT</option>";
        echo "<option value='DATE'>DATE</option>";
        echo "</select></label>";
        echo "<input type='chechbox'name='PK'>";
        echo "<input type='submit'>";
        echo "</form>";
    
    ?>
</body>
</html>