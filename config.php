<?php

// ==========================
//  DATABASE CONFIG
// ==========================
define('DBhost', getenv('DB_HOST') ?: 'mysql.railway.internal');
define('DBname', getenv('DB_NAME') ?: 'db6link');
define('DBuser', getenv('DB_USER') ?: 'db6link_user');
define('DBpassword', getenv('DB_PASS') ?: 'Kosai271990@#$%');
define('DBprefix', '');
define('DBport', getenv('DB_PORT') ?: 3306);

// ==========================
//  BASE PATH
// ==========================
// Railway / domain root → always /
define('BASEPATH', '/');

// ===========================
//  CDN (we disable on railway)
// ===========================
define('USECDN', false);
define('CDNASSETS', null);
define('CDNUPLOADS', null);

// ==========================
//  URL HANDLING
// ==========================
// Railway = multiple domains → FORCEURL MUST BE false
define('FORCEURL', false);

// ==========================
//  LOCAL TIMEZONE
// ==========================
define('TIMEZONE', 'Asia/Yangon');

// ==========================
//  CACHE & DEBUG
// ==========================
// Production → CACHE = true
define('CACHE', false);

// Production → DEBUG must be 0 (hide errors)
define('DEBUG', 0);

// ===================================
//  SECURITY TOKENS — DO NOT CHANGE!
// ===================================
define('AuthToken', 'f7Y9pQv3rLm2Xs0aN4bT8eW6cR9uHp2K');
define('EncryptionToken', 'kA7mN9cB3tV5pY8qR0sF4dG1lJ6hU3oP');
define('PublicToken', 'Z8xS4vQ2tB9lH6mW3rN7kF1gE5cR2uT9'):
