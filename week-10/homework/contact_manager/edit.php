<?php
// Load the current row before processing any changes.
require __DIR__.'/config.php';
$contact = requestedContact();
require __DIR__.'/editor.php';