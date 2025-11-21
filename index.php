<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP & HTML</title>
    <style>
        h1 {
            text-align:center;
        }

    </style>
</head>
<body>
    <h1>PHP ร่วมกับ HTML</h1>
    <!-- block ของ php     -->
    <?php 
        //แทรก tag html ได้
        echo "Itsaraphon<br>";
        echo "<b>Tongkong</b>";
        echo "<h2>สอน php เบื้องต้น</h2>";

        print "Itsaraphon";
      ?>

      <form action="">
        <label for="">ชื่อ</label>
        <input type="text" value = "<?php echo "Itsaraphon"; ?>">
        <label for="">นามสกุล</label>
        <input type="text" value = "<?php echo "Tongkong" ?>">
      </form>
</body>
</html>
