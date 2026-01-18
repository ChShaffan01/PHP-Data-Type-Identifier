<?php
    if(isset($_POST['submit'])){
$Value = $_POST['inp'];
$answer;
if(is_numeric($Value)== true){
    $answer = "Input is  a integer";
}
elseif(is_string($Value)== true){
    $answer = "Input is a string";
}
elseif(is_bool($Value)== "true" || "false"){
    $answer = "Input is a boolean";
}
elseif(is_null($Value)== true){
    $answer = "Input is a null";
}

     ?>
       <div class="div00" style="text-align: center; margin-top: 20px; font-size: 24px; color: #333; background: #f9f9f9; padding: 15px; border-radius: 8px; box-shadow: 4px 4px 8px 0px #ccc;">
    <?php 
    echo "The answer is : " .  $answer;
}
?>    </div><br>