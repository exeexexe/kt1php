<?php
function generateRandomYear() {
    return rand(1930, 1950);
}

function isShouting($input) {
    $trimmed = trim($input);
    return !empty($trimmed) && substr($trimmed, -1) === '!';
}

function isGoodbye($input) {
    $normalized = strtolower(trim($input));
    return $normalized === 'пока!';
}

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$goodbyeCount = 0;

while (true) {
    echo "> ";
    $input = trim(fgets(STDIN));

    if (empty(trim($input))) {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        continue;
    }
    
    if (isGoodbye($input)) {
        $goodbyeCount++;
        if ($goodbyeCount >= 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        }
        $year = generateRandomYear();
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
        continue;
    } else {
        $goodbyeCount = 0;
    }
    
    if (isShouting($input)) {
        $year = generateRandomYear();
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}
?>