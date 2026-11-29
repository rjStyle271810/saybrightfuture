<?php

/**
 * Front-controller bridge for WAMP subdirectory hosting (http://localhost/saybrightfuture).
 * Keeps SCRIPT_NAME at /saybrightfuture/index.php so Laravel resolves routes and assets without /public/.
 */
require __DIR__.'/public/index.php';
