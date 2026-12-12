<?php
$movies = [
    'Back to the Future' => [
        'duration' => 116,
        'leadingActor' => 'Michael J. Fox',
    ],
    'The Fifth Element' => [
        'duration' => 126,
        'leadingActor' => 'Bruce Willis',
    ],
    'Alien' => [
        'duration' => 117,
        'leadingActor' => 'Sigourney Weaver',
    ],
];

foreach ($movies as $title => $movie) {
    $duration = $movie['duration'];
    $leadingActor = $movie['leadingActor'];

    print "$title\n";
    print "    duration      $duration\n";
    print "    leadingActor  $leadingActor\n";
}
