<?php 
if(isset($_REQUEST['submit'])){
    echo filter_input(INPUT_GET,"term",FILTER_VALIDATE_EMAIL);
}

?>
<form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="get">
    <label for="term"> Search </label>
    <input type="email" name="term" id="term" value="">
    <input type="submit" value="submit">
</form>




