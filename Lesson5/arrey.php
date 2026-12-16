<?php
$emrat = array(array("Ari","Krasniqi",15),
                    array("Endrit","Demir",17),
                    array("Olta","Sadiku",16)
                        
                    );
    echo $emrat[1][1];

    for($row=0; $row<3; $row++){
        echo "<p> <b> Row number $row </b> </p>";

        echo "<ul>";
        for($col=0; $col<3; $col++){
            echo "<li>" . $emrat[$row][$col] ."</li>";
        }

        echo "</ul>";
    }

        
    ?>