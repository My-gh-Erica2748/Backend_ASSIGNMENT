<?php
    $students = array(

        array(
            "Name"=>"Ama",
            "Age"=>20,
            "programme"=>"BtechIT",
        ),
        array(
            "Name"=>"Kojo",
            "Age"=>22,
            "programme"=>"BtechCs"
        )

    );

    foreach ($students as $student) {
        echo "Name: " . $student["Name"]."<br>";
        echo "Age: "  . $student["Age"] ."<br>";
        echo "programme: "  . $student["programme"]."<br><br>";
    }

?>