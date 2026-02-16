<?php
$data = file_get_contents("dataset.json");
$data = json_decode($data);

foreach ($data as $person) {
    if ($person->school == "STI College" || 
        $person->school == "AMA Computer College") {
        
        echo $person->id . " - " .
             $person->first_name . " " .
             $person->last_name .
             " (" . $person->school . ")";
        echo "<\n>";
    }
}