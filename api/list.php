<?php
header('Content-Type: application/json');

$tips = [
    "Study for at least 30 minutes every day.",
    "Take short breaks while studying.",
    "Practice coding daily.",
    "Revise your notes every week.",
    "Stay hydrated and sleep well."
];

echo json_encode($tips);
?>