<form method="post">
    <input type="text" name="email">
    <button type="submit">Submit</button>
</form>

<?php

if(filter_has_var(INPUT_POST, 'email')){
    echo "Email submitted";
}

?>
