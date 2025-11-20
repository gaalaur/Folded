<?php

//Lauren A. Garin WD-201

$title = "Folded";
$artist = "Kehlani";
$mood = "Tensed";

// Arrays for nouns, verbs, and adjectives
$nouns = [
    "heart", "space", "memory", "clothes", "door",
    "cold", "body", "love", "garden", "story"
];

$verbs = [
    "need", "think", "walk", "ask", "fall",
    "pick", "fold", "meet", "decide", "choose",
    "switch", "give", "wait"
];

$adjectives = [
    "silly", "crazy", "open", "frozen", "cold",
    "empty", "last", "damn", "good"
];

// Verse 1
$verse1 = [
    "It's so $adjectives[0] of me to act like I don't $verbs[0] you bad",
    "When all I can $verbs[1] about is us since I seen you $adjectives[6]",
    "I know I didn't have to $verbs[2] away",
    "All I had to do was $verbs[3] for $nouns[1]",
    "I'm telling you, 'be on your way'",
    "When I told you to $verbs[4] back"
];

// Chorus
$chorus = [
    "So can you $verbs[5] up your $nouns[3]?",
    "I have them $verbs[6]ed",
    "$verbs[7] me at the $nouns[4] while it's still $adjectives[2]",
    "I know it's getting $adjectives[4] out, but it's not $adjectives[3]",
    "So come $verbs[5] up your $nouns[3]",
    "I have them $verbs[6]ed"
];

// Post-Chorus
$postChorus = [
    "I'll let your $nouns[6] $verbs[8] if this is $adjectives[8] enough for you",
    "Already $verbs[6]ing it for you",
    "Already $verbs[6]ing up for you"
];

// Verse 2
$verse2 = [
    "No matter what you do to $verbs[10] the $nouns[9] up, I know I made my mark",
    "And I would still $verbs[9] you through it all, that's the $adjectives[1] part",
    "I don't need no more $adjectives[5] promises, promise me that you got it",
    "I don't need roses, just need some flowers from my $nouns[8]",
    "Can't you go back to how you loved on me when you started?",
    "I'll be here begging for ya, you should be $verbs[11] me love",
    "All $adjectives[7] day, 'til the day is done",
    "So if you wanna go that way, I'll be $verbs[12]ing on"
];

$repeatChorus = 2;
$repeatPostChorus = 2;
?>

<!DOCTYPE html>
<html>
<head>
<title>Lyrics</title>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #d2d2c8;
    padding: 20px;
    text-align: center;
}

h1, h3 {
    color: #7c3e2e;
}

.categories {
    font-weight: bold;
    margin-top: 20px;
    color: #7c3e2e;
}

.space-before {
    margin-top: 40px;
}

.lyrics {
    color: #69532c;
    font-size: 1.2em;
}

</style>
</head>

<body>

<h1><?php echo $title; ?></h1>
<h3>Artist: <?php echo $artist; ?></h3>
<h3>Mood: <?php echo $mood; ?></h3>

<!-- VERSE 1 -->
<p class="categories space-before">Verse 1</p>
<?php
foreach ($verse1 as $line) {
    echo "<p class='lyrics'>$line</p>";
}
?>

<!-- CHORUS -->
<p class="categories">Chorus</p>
<?php
for ($i = 0; $i < $repeatChorus; $i++) {
    foreach ($chorus as $line) {
        echo "<p class='lyrics'>$line</p>";
    }
}
?>

<!-- POST-CHORUS -->
<p class="categories">Post-Chorus</p>
<?php
for ($i = 0; $i < $repeatPostChorus; $i++) {
    foreach ($postChorus as $line) {
        echo "<p class='lyrics'>$line</p>";
    }
}
?>

<!-- VERSE 2 -->
<p class="categories">Verse 2</p>
<?php
foreach ($verse2 as $line) {
    echo "<p class='lyrics'>$line</p>";
}
?>

<!-- CHORUS AGAIN -->
<p class="categories">Chorus</p>
<?php
for ($i = 0; $i < $repeatChorus; $i++) {
    foreach ($chorus as $line) {
        echo "<p class='lyrics'>$line</p>";
    }
}
?>

<!-- POST-CHORUS AGAIN -->
<p class="categories">Post-Chorus</p>
<?php
for ($i = 0; $i < $repeatPostChorus; $i++) {
    foreach ($postChorus as $line) {
        echo "<p class='lyrics'>$line</p>";
    }
}
?>

<br><br>
<h3>Number of Verses: 2</h3>
<h3>The chorus repeats: 2</h3>
<h3>The post-chorus repeats: 2</h3>

</body>
</html>
